<?php

namespace Tests\Feature;

use App\Livewire\DashboardDemo\Kelola\Tamu as TamuComponent;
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
use App\Services\SimplePdfWriter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RsvpEnhancementTest extends TestCase
{
    use RefreshDatabase;

    private function makeInvitation(): array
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

        $data = Data::create([
            'user_id' => $user->id,
            'theme_id' => $theme->id,
            'event_type_id' => $ev->id,
            'title' => 'Romeo & Juliet',
            'slug' => 'romeo-juliet',
            'isActive' => true,
        ]);

        Transaction::create([
            'invoice' => 'INV-TEST-' . uniqid(),
            'user_id' => $user->id,
            'data_id' => $data->id,
            'payment_status' => 'SUCCESS',
            'payment_type' => '1',
            'price' => 100000,
            'gross_amount' => 100000,
        ]);

        FiturUcapan::updateOrCreate(
            ['data_id' => $data->id],
            ['isActive' => true, 'publicIsActive' => true, 'viewIsActive' => true]
        );

        $akad = Acara::create([
            'data_id' => $data->id,
            'nama_acara' => 'Akad',
            'vanue' => 'Masjid',
            'alamat' => 'Jl. 1',
            'date' => '2027-01-16',
            'jam_start' => '09:00',
            'jam_end' => '11:00',
            'zona_waktu' => 'WIB',
        ]);

        $resepsi = Acara::create([
            'data_id' => $data->id,
            'nama_acara' => 'Resepsi',
            'vanue' => 'Gedung',
            'alamat' => 'Jl. 2',
            'date' => '2027-01-16',
            'jam_start' => '11:00',
            'jam_end' => 'Selesai',
            'zona_waktu' => 'WIB',
        ]);

        $tamu = Tamu::create([
            'data_id' => $data->id,
            'nama' => 'Budi',
            'kode' => 'budi12345678',
            'slug' => 'budi',
        ]);

        return [$user, $data, $akad, $resepsi, $tamu];
    }

    public function test_rsvp_per_acara_tersimpan_dan_divalidasi(): void
    {
        [$user, $data, $akad, $resepsi, $tamu] = $this->makeInvitation();

        $otherData = Data::create([
            'user_id' => $user->id,
            'event_type_id' => $data->event_type_id,
            'title' => 'Lain',
            'slug' => 'lain',
            'isActive' => true,
        ]);
        $otherAcara = Acara::create([
            'data_id' => $otherData->id,
            'nama_acara' => 'Acara Orang Lain',
            'vanue' => 'X',
            'alamat' => 'X',
            'date' => '2027-01-16',
            'jam_start' => '09:00',
            'jam_end' => '10:00',
            'zona_waktu' => 'WIB',
        ]);

        $this->post(route('savedoa'), [
            'dataId' => $data->id,
            'kode' => $tamu->kode,
            'nama' => 'Budi',
            'status' => 'hadir',
            'acara_id' => $akad->id,
            'ucapan' => 'Selamat menempuh hidup baru',
        ])->assertRedirect();

        $this->assertDatabaseHas('ucapans', [
            'data_id' => $data->id,
            'acara_id' => $akad->id,
            'is_approved' => true,
        ]);

        // Acara milik undangan lain harus ditolak
        $this->post(route('savedoa'), [
            'dataId' => $data->id,
            'kode' => $tamu->kode,
            'nama' => 'Budi',
            'status' => 'hadir',
            'acara_id' => $otherAcara->id,
            'ucapan' => 'Ucapan kedua',
        ])->assertSessionHasErrors('acara_id');
    }

    public function test_spam_filter_menolak_ucapan_berisi_tautan(): void
    {
        [$user, $data, $akad, $resepsi, $tamu] = $this->makeInvitation();

        $this->postJson(route('savedoa'), [
            'dataId' => $data->id,
            'kode' => $tamu->kode,
            'nama' => 'Budi',
            'status' => 'hadir',
            'ucapan' => 'Promo kunjungi https://contoh.com',
        ])->assertStatus(422);

        $this->assertDatabaseCount('ucapans', 0);
    }

    public function test_rate_limit_per_tamu(): void
    {
        [$user, $data, $akad, $resepsi, $tamu] = $this->makeInvitation();

        for ($i = 1; $i <= 5; $i++) {
            $this->postJson(route('savedoa'), [
                'dataId' => $data->id,
                'kode' => $tamu->kode,
                'nama' => 'Budi',
                'status' => 'hadir',
                'ucapan' => 'Ucapan nomor ' . $i,
            ])->assertOk();
        }

        $this->postJson(route('savedoa'), [
            'dataId' => $data->id,
            'kode' => $tamu->kode,
            'nama' => 'Budi',
            'status' => 'hadir',
            'ucapan' => 'Ucapan nomor 6',
        ])->assertStatus(429);
    }

    public function test_checkin_mandiri_tamu_via_link_qr(): void
    {
        [$user, $data, $akad, $resepsi, $tamu] = $this->makeInvitation();

        $url = route('guest.checkin', ['slug' => $data->slug, 'kode' => $tamu->kode]);
        $this->get($url)->assertOk()->assertSee('Check-in Kehadiran');

        $this->post(route('guest.checkin.confirm', ['slug' => $data->slug, 'kode' => $tamu->kode]))
            ->assertRedirect($url);

        $tamu->refresh();
        $this->assertNotNull($tamu->waktu_kehadiran);
        $this->assertSame('Check-in Mandiri', $tamu->check_in_by);
    }

    public function test_moderasi_ucapan_approve_hide_pin(): void
    {
        [$user, $data, $akad, $resepsi, $tamu] = $this->makeInvitation();

        $ucapan = Ucapan::create([
            'data_id' => $data->id,
            'tamu_id' => $tamu->id,
            'acara_id' => $akad->id,
            'ucapan' => 'Doa terbaik',
            'status' => 'hadir',
            'jumlah_hadir' => 1,
        ]);

        $this->actingAs($user);

        Livewire::test(TamuComponent::class, ['id' => $data->uid])
            ->call('hideUcapan', $ucapan->id);
        $this->assertFalse($ucapan->fresh()->is_approved);

        Livewire::test(TamuComponent::class, ['id' => $data->uid])
            ->call('approveUcapan', $ucapan->id);
        $this->assertTrue($ucapan->fresh()->is_approved);

        Livewire::test(TamuComponent::class, ['id' => $data->uid])
            ->call('togglePinUcapan', $ucapan->id);
        $this->assertTrue($ucapan->fresh()->is_pinned);
    }

    public function test_ucapan_tersembunyi_tidak_tampil_di_undangan(): void
    {
        [$user, $data, $akad, $resepsi, $tamu] = $this->makeInvitation();

        Ucapan::create([
            'data_id' => $data->id,
            'tamu_id' => $tamu->id,
            'ucapan' => 'Ucapan tersembunyi',
            'status' => 'hadir',
            'is_approved' => false,
        ]);
        Ucapan::create([
            'data_id' => $data->id,
            'tamu_id' => $tamu->id,
            'ucapan' => 'Ucapan tampil',
            'status' => 'hadir',
            'is_approved' => true,
        ]);

        $response = $this->get(route('visit', ['slug' => $data->slug]));
        $response->assertOk();
        $response->assertSee('Ucapan tampil');
        $response->assertDontSee('Ucapan tersembunyi');
    }

    public function test_export_rekap_rsvp_excel_dan_pdf(): void
    {
        [$user, $data, $akad, $resepsi, $tamu] = $this->makeInvitation();

        Ucapan::create([
            'data_id' => $data->id,
            'tamu_id' => $tamu->id,
            'acara_id' => $akad->id,
            'ucapan' => 'Selamat ya',
            'status' => 'hadir',
            'jumlah_hadir' => 2,
        ]);

        $this->actingAs($user);
        $component = Livewire::test(TamuComponent::class, ['id' => $data->uid])->instance();

        $excel = $component->exportRsvpExcel();
        $this->assertStringContainsString('ms-excel', $excel->headers->get('content-type'));

        $pdf = $component->exportRsvpPdf();
        $this->assertStringContainsString('application/pdf', $pdf->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF-', $pdf->getContent());
    }

    public function test_pdf_writer_menghasilkan_pdf_valid(): void
    {
        $writer = new SimplePdfWriter();
        $writer->text(40, 40, 'Halo (test)');
        $writer->line(40, 50, 500, 50);
        $writer->addPage();
        $writer->text(40, 40, 'Halaman dua');

        $output = $writer->output();
        $this->assertStringStartsWith('%PDF-1.4', $output);
        $this->assertStringContainsString('/Count 2', $output);
        $this->assertStringContainsString('%%EOF', $output);
    }
}
