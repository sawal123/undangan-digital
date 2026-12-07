<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Data;
use App\Models\EventType;
use App\Models\KelolaUndangan\Acara;
use App\Models\KelolaUndangan\FiturUcapan;
use App\Models\KelolaUndangan\Tamu;
use App\Models\KelolaUndangan\Ucapan;
use App\Models\Theme;
use App\Models\Transaction;
use App\Models\User;
use App\Services\CalendarService;
use App\Services\ImageOptimizer;
use App\Services\InvitationMessageRenderer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class NewFeaturesPriorityTest extends TestCase
{
    use RefreshDatabase;

    private function createDummyInvitation(): array
    {
        Role::findOrCreate('User');
        $user = User::factory()->create();
        $user->assignRole('User');

        $cat = Category::firstOrCreate(['category' => 'Wedding']);
        $eventType = EventType::firstOrCreate(['key' => 'wedding'], [
            'name' => 'Pernikahan',
            'category_id' => $cat->id,
            'is_active' => true,
        ]);

        $theme = Theme::firstOrCreate(['path' => 'tema.celebrate'], [
            'nama' => 'Celebrate',
            'category_id' => $cat->id,
            'demo' => 'celebrate',
        ]);

        $data = Data::create([
            'user_id' => $user->id,
            'theme_id' => $theme->id,
            'event_type_id' => $eventType->id,
            'slug' => 'budi-siti-test',
            'title' => 'The Wedding of Budi & Siti',
            'isActive' => true,
            'status' => 'Aktif',
        ]);

        Acara::create([
            'data_id' => $data->id,
            'nama_acara' => 'Akad Nikah',
            'vanue' => 'Masjid Raya',
            'alamat' => 'Jl. Kenangan No. 1',
            'date' => now()->addDays(7)->toDateString(),
            'jam_start' => '09:00',
            'jam_end' => '11:00',
            'zona_waktu' => 'WIB',
        ]);

        FiturUcapan::create([
            'data_id' => $data->id,
            'isActive' => true,
            'publicIsActive' => true,
            'viewIsActive' => true,
        ]);

        Transaction::create([
            'data_id' => $data->id,
            'user_id' => $user->id,
            'invoice' => 'INV-TEST-' . uniqid(),
            'gross_amount' => 100000,
            'payment_status' => 'SUCCESS',
        ]);

        return [$user, $data];
    }

    public function test_rsvp_saves_jumlah_hadir_pax(): void
    {
        [$user, $data] = $this->createDummyInvitation();

        $response = $this->post(route('savedoa'), [
            'dataId' => $data->id,
            'nama' => 'Andi Wijaya',
            'status' => 'hadir',
            'jumlah_hadir' => 3,
            'ucapan' => 'Selamat menempuh hidup baru!',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('ucapans', [
            'data_id' => $data->id,
            'ucapan' => 'Selamat menempuh hidup baru!',
            'status' => 'hadir',
            'jumlah_hadir' => 3,
        ]);
    }

    public function test_download_ics_calendar(): void
    {
        [$user, $data] = $this->createDummyInvitation();

        $response = $this->get(route('download.ics', $data->slug));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/calendar; charset=utf-8');
        $this->assertStringContainsString('BEGIN:VCALENDAR', $response->getContent());
        $this->assertStringContainsString('The Wedding of', $response->getContent());
    }

    public function test_invitation_message_renderer_with_sesi(): void
    {
        [$user, $data] = $this->createDummyInvitation();

        $tamu = Tamu::create([
            'data_id' => $data->id,
            'nama' => 'Hendra Setiawan',
            'kode' => 'hendra99',
            'nomor' => '081234567890',
            'sesi' => 'Sesi 1 (10:00 - 12:00)',
            'slug' => 'hendra-setiawan',
        ]);

        $renderer = app(InvitationMessageRenderer::class);
        $message = $renderer->render($data, $tamu, 'Halo {nama}, Anda diundang pada {sesi}. Link: {link}');

        $this->assertStringContainsString('Halo Hendra Setiawan', $message);
        $this->assertStringContainsString('Sesi 1 (10:00 - 12:00)', $message);
        $this->assertStringContainsString('/u/budi-siti-test/hendra99', $message);
    }

    public function test_image_optimizer_converts_to_webp(): void
    {
        Storage::fake('public');

        $optimizer = app(ImageOptimizer::class);
        $file = UploadedFile::fake()->image('photo.jpg', 800, 600);

        $savedPath = $optimizer->optimizeAndStore($file, 'galery');

        $this->assertStringEndsWith('.webp', $savedPath);
        Storage::disk('public')->assertExists($savedPath);
    }
}
