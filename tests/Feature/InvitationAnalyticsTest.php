<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Data;
use App\Models\EventType;
use App\Models\InvitationVisit;
use App\Models\KelolaUndangan\Tamu;
use App\Models\KelolaUndangan\Ucapan;
use App\Models\Theme;
use App\Models\Transaction;
use App\Models\User;
use App\Services\InvitationAnalyticsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class InvitationAnalyticsTest extends TestCase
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
            'invoice' => 'INV-AN-' . uniqid(),
            'user_id' => $user->id,
            'data_id' => $data->id,
            'payment_status' => 'SUCCESS',
            'payment_type' => '1',
            'price' => 100000,
            'gross_amount' => 100000,
        ]);

        $tamu = Tamu::create([
            'data_id' => $data->id,
            'nama' => 'Budi',
            'kode' => 'budi12345678',
            'slug' => 'budi',
        ]);

        return [$user, $data, $tamu];
    }

    public function test_kunjungan_tercatat_dengan_sumber_trafik_dan_perangkat(): void
    {
        [$user, $data, $tamu] = $this->makeInvitation();

        $this->withHeader('Referer', 'https://wa.me/628123456789')
            ->withHeader('User-Agent', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) Mobile/15E148')
            ->get(route('visit', ['slug' => $data->slug]))
            ->assertOk();

        $visit = InvitationVisit::where('data_id', $data->id)->firstOrFail();
        $this->assertSame(1, $visit->views);
        $this->assertSame('whatsapp', $visit->referrer_source);
        $this->assertSame('mobile', $visit->device);
        $this->assertNull($visit->tamu_id);

        // Buka lewat link pribadi tamu dengan perangkat berbeda
        $this->withHeader('Referer', 'https://www.instagram.com/')
            ->withHeader('User-Agent', 'Mozilla/5.0 (Linux; Android 14) Mobile')
            ->get(route('visit', ['slug' => $data->slug, 'tamu' => $tamu->kode]))
            ->assertOk();

        $tamuVisit = InvitationVisit::where('data_id', $data->id)->whereNotNull('tamu_id')->firstOrFail();
        $this->assertSame($tamu->id, $tamuVisit->tamu_id);
        $this->assertSame($tamu->kode, $tamuVisit->kode);
        $this->assertSame('instagram', $tamuVisit->referrer_source);
    }

    public function test_deduplikasi_pengunjung_per_hari_dan_debounce(): void
    {
        [$user, $data] = $this->makeInvitation();

        $this->withHeader('User-Agent', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120')
            ->get(route('visit', ['slug' => $data->slug]))
            ->assertOk();

        // Request kedua dalam 30 detik → diabaikan
        $this->get(route('visit', ['slug' => $data->slug]))->assertOk();

        $this->assertSame(1, InvitationVisit::where('data_id', $data->id)->count());
        $this->assertSame(1, (int) InvitationVisit::where('data_id', $data->id)->sum('views'));

        // Setelah debounce berakhir (hari yang sama) → views bertambah, baris tetap 1
        Cache::flush();

        $this->get(route('visit', ['slug' => $data->slug]))->assertOk();

        $this->assertSame(1, InvitationVisit::where('data_id', $data->id)->count());
        $this->assertSame(2, (int) InvitationVisit::where('data_id', $data->id)->sum('views'));
    }

    public function test_kunjungan_pemilik_tidak_dicatat(): void
    {
        [$user, $data] = $this->makeInvitation();

        $this->actingAs($user)
            ->withHeader('User-Agent', 'Chrome')
            ->get(route('visit', ['slug' => $data->slug]))
            ->assertOk();

        $this->assertDatabaseCount('invitation_visits', 0);
    }

    public function test_halaman_analytics_menampilkan_statistik_dan_hanya_pemilik(): void
    {
        [$user, $data, $tamu] = $this->makeInvitation();
        $tamu2 = Tamu::create([
            'data_id' => $data->id,
            'nama' => 'Siti',
            'kode' => 'siti12345678',
            'slug' => 'siti',
        ]);

        InvitationVisit::create([
            'data_id' => $data->id,
            'tamu_id' => $tamu->id,
            'kode' => $tamu->kode,
            'visitor_hash' => str_repeat('a', 40),
            'visit_date' => now()->toDateString(),
            'views' => 5,
            'referrer' => 'https://wa.me/1',
            'referrer_source' => 'whatsapp',
            'device' => 'mobile',
        ]);
        InvitationVisit::create([
            'data_id' => $data->id,
            'visitor_hash' => str_repeat('b', 40),
            'visit_date' => now()->subDays(2)->toDateString(),
            'views' => 3,
            'referrer_source' => 'direct',
            'device' => 'desktop',
        ]);

        Ucapan::create([
            'data_id' => $data->id,
            'tamu_id' => $tamu->id,
            'ucapan' => 'Selamat',
            'status' => 'hadir',
        ]);

        $this->actingAs($user)
            ->get(route('dashboard.undangan.analytics', ['id' => $data->uid]))
            ->assertOk()
            ->assertSee('Analytics Undangan')
            ->assertSee('Budi')
            ->assertSee('Sumber Trafik')
            ->assertSee('Kontributor Teratas');

        $service = app(InvitationAnalyticsService::class);
        $summary = $service->summary($data, 30);

        $this->assertSame(8, $summary['total_views']);
        $this->assertSame(2, $summary['unique_visitors']);
        $this->assertSame(1, $summary['guests_opened']);
        $this->assertSame(2, $summary['total_tamu']);
        $this->assertSame(1, $summary['rsvp_responded']);
        $this->assertSame(50.0, $summary['conversion']);

        $series = $service->dailySeries($data, 30);
        $this->assertCount(30, $series);
        $this->assertSame(5, collect($series)->firstWhere('date', now()->toDateString())['views']);

        $contributors = $service->topContributors($data, 10);
        $this->assertCount(1, $contributors);
        $this->assertSame('Budi', $contributors[0]['nama']);
        $this->assertSame('Hadir', $contributors[0]['rsvp']);

        $referrers = $service->referrerBreakdown($data, 30);
        $this->assertSame('whatsapp', $referrers[0]['source']);

        $devices = $service->deviceBreakdown($data, 30);
        $this->assertSame('mobile', $devices[0]['device']);

        // User lain tidak boleh mengakses analytics undangan ini
        $other = User::factory()->create();
        $other->assignRole('User');
        Data::create([
            'user_id' => $other->id,
            'event_type_id' => $data->event_type_id,
            'title' => 'Undangan Lain',
            'slug' => 'undangan-lain',
            'isActive' => true,
        ]);
        $this->actingAs($other)
            ->get(route('dashboard.undangan.analytics', ['id' => $data->uid]))
            ->assertNotFound();
    }
}
