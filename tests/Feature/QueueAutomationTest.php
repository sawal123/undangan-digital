<?php

namespace Tests\Feature;

use App\Jobs\OptimizeGaleryImage;
use App\Livewire\AdminDemo\JobsMonitoringDemo;
use App\Livewire\DashboardDemo\Kelola\Galery as GaleryComponent;
use App\Models\Category;
use App\Models\Data;
use App\Models\EventType;
use App\Models\KelolaUndangan\Acara;
use App\Models\KelolaUndangan\FiturUcapan;
use App\Models\KelolaUndangan\Galery;
use App\Models\KelolaUndangan\Tamu;
use App\Models\Theme;
use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use App\Notifications\RsvpReminderNotification;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class QueueAutomationTest extends TestCase
{
    use RefreshDatabase;

    private function makeInvitation(array $acaraOverrides = [], array $dataOverrides = []): array
    {
        Role::findOrCreate('User');
        $user = User::factory()->create();
        $user->assignRole('User');

        $cat = Category::firstOrCreate(['category' => 'Wedding']);
        $ev = EventType::where('key', 'wedding')->first() ?? EventType::create(['name' => 'Pernikahan', 'key' => 'wedding']);

        $theme = Theme::create([
            'nama' => 'Test Theme',
            'category_id' => $cat->id,
            'event_type_id' => $ev->id,
            'path' => 'tema.wedding_blue',
            'demo' => 'theme-test',
        ]);

        $data = Data::create(array_merge([
            'user_id' => $user->id,
            'theme_id' => $theme->id,
            'event_type_id' => $ev->id,
            'title' => 'Romeo & Juliet',
            'slug' => 'romeo-juliet',
            'isActive' => true,
        ], $dataOverrides));

        FiturUcapan::updateOrCreate(
            ['data_id' => $data->id],
            ['isActive' => true, 'publicIsActive' => true, 'viewIsActive' => true]
        );

        $acara = Acara::create(array_merge([
            'data_id' => $data->id,
            'nama_acara' => 'Akad',
            'vanue' => 'Masjid',
            'alamat' => 'Jl. 1',
            'date' => now()->addDay()->toDateString(),
            'jam_start' => '09:00',
            'jam_end' => '11:00',
            'zona_waktu' => 'WIB',
        ], $acaraOverrides));

        return [$user, $data, $acara];
    }

    public function test_notifikasi_email_sudah_menggunakan_queue(): void
    {
        $this->assertTrue(is_subclass_of(VerifyEmailNotification::class, ShouldQueue::class));
        $this->assertTrue(is_subclass_of(ResetPasswordNotification::class, ShouldQueue::class));
        $this->assertTrue(is_subclass_of(RsvpReminderNotification::class, ShouldQueue::class));

        $user = User::factory()->create();

        Notification::fake();
        $user->sendEmailVerificationNotification();
        Notification::assertSentTo($user, VerifyEmailNotification::class);

        $user->sendPasswordResetNotification('test-token');
        Notification::assertSentTo($user, ResetPasswordNotification::class);
    }

    public function test_gallery_upload_menjadwalkan_job_optimasi_dan_job_menghasilkan_webp(): void
    {
        Storage::fake('public');
        [$user, $data] = $this->makeInvitation();
        $this->actingAs($user);

        Queue::fake();

        $photo = \Illuminate\Http\UploadedFile::fake()->image('poto1.jpg', 600, 600);

        Livewire::test(GaleryComponent::class, ['id' => $data->uid])
            ->set('poto', [$photo])
            ->call('savePhoto')
            ->assertHasNoErrors();

        Queue::assertPushed(OptimizeGaleryImage::class);

        $galery = Galery::where('data_id', $data->id)->firstOrFail();
        $originalPath = $galery->poto;
        Storage::disk('public')->assertExists($originalPath);

        // Jalankan job secara langsung (simulasi worker)
        (new OptimizeGaleryImage($galery->id, $originalPath))->handle();

        $galery->refresh();
        $this->assertStringEndsWith('.webp', $galery->poto);
        $this->assertNotSame($originalPath, $galery->poto);
        Storage::disk('public')->assertExists($galery->poto);
        Storage::disk('public')->assertMissing($originalPath);
    }

    public function test_command_reminder_rsvp_mengirim_notifikasi_ke_pemilik(): void
    {
        Notification::fake();
        [$user, $data] = $this->makeInvitation();

        Tamu::create([
            'data_id' => $data->id,
            'nama' => 'Budi',
            'kode' => 'budi12345678',
            'slug' => 'budi',
        ]);

        Artisan::call('rsvp:send-reminders');

        Notification::assertSentTo($user, RsvpReminderNotification::class);

        // Menjalankan lagi di hari yang sama tidak mengirim duplikat
        Artisan::call('rsvp:send-reminders');
        Notification::assertSentTimes(RsvpReminderNotification::class, 1);
    }

    public function test_command_cleanup_temp_files_menghapus_file_lama(): void
    {
        $dir = storage_path('app/livewire-tmp');
        File::ensureDirectoryExists($dir);

        $oldFile = $dir . '/old-upload.tmp';
        $newFile = $dir . '/new-upload.tmp';
        File::put($oldFile, 'old');
        File::put($newFile, 'new');
        touch($oldFile, now()->subDays(2)->getTimestamp());

        Artisan::call('storage:cleanup-temp');

        $this->assertFileDoesNotExist($oldFile);
        $this->assertFileExists($newFile);

        @unlink($newFile);
    }

    public function test_command_deaktivasi_premium_kedaluwarsa(): void
    {
        [$user, $expired] = $this->makeInvitation([], [
            'slug' => 'expired-inv',
            'isActive' => true,
            'expired_at' => now()->subDay(),
        ]);

        $active = Data::create([
            'user_id' => $user->id,
            'event_type_id' => $expired->event_type_id,
            'title' => 'Masih Aktif',
            'slug' => 'masih-aktif',
            'isActive' => true,
            'expired_at' => now()->addDays(10),
        ]);

        Artisan::call('premium:deactivate-expired');

        $this->assertFalse((bool) $expired->fresh()->isActive);
        $this->assertTrue((bool) $active->fresh()->isActive);
    }

    public function test_halaman_monitoring_failed_jobs_dan_hapus_job(): void
    {
        Role::findOrCreate('Owner');
        $owner = User::factory()->create();
        $owner->assignRole('Owner');
        $this->actingAs($owner);

        $uuid = (string) Str::uuid();
        DB::table('failed_jobs')->insert([
            'uuid' => $uuid,
            'connection' => 'database',
            'queue' => 'default',
            'payload' => json_encode(['displayName' => OptimizeGaleryImage::class]),
            'exception' => "RuntimeException: contoh error\n#0 stack trace",
            'failed_at' => now(),
        ]);

        Livewire::test(JobsMonitoringDemo::class)
            ->assertSee('OptimizeGaleryImage')
            ->assertSee('contoh error')
            ->call('forgetJob', $uuid)
            ->assertSee('berhasil dihapus');

        $this->assertDatabaseMissing('failed_jobs', ['uuid' => $uuid]);
    }
}
