<?php

namespace Tests\Feature;

use App\Livewire\AdminDemo\ThemeDemo;
use App\Models\Category;
use App\Models\Data;
use App\Models\DataFonts;
use App\Models\Fonts;
use App\Models\GiftPay;
use App\Models\KelolaUndangan\Acara;
use App\Models\KelolaUndangan\BirthdayProfile;
use App\Models\KelolaUndangan\EventDetail;
use App\Models\KelolaUndangan\FiturKado;
use App\Models\KelolaUndangan\FiturUcapan;
use App\Models\KelolaUndangan\Galery;
use App\Models\KelolaUndangan\ImgKisahCinta;
use App\Models\KelolaUndangan\Kado;
use App\Models\KelolaUndangan\KisahCinta;
use App\Models\KelolaUndangan\Pria;
use App\Models\KelolaUndangan\Qoute;
use App\Models\KelolaUndangan\Sound;
use App\Models\KelolaUndangan\Streaming;
use App\Models\KelolaUndangan\ThumbnailWa;
use App\Models\KelolaUndangan\Wanita;
use App\Models\Setting;
use App\Models\teksPenutup;
use App\Models\TeksUndangan;
use App\Models\Theme;
use App\Models\coverUndangan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class ThemeRenderingSafetyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Path Blade untuk seluruh 12 theme yang wajib tetap render.
     */
    protected function themePaths(): array
    {
        return [
            'darksweet' => 'tema.darksweet.darksweet',
            'darkpre' => 'tema.darkpre.darkpre',
            'whitepre' => 'tema.whitepre.whitepre',
            'flowerone' => 'tema.flowerone.flowerone',
            'standtheme' => 'tema.standtheme.standtheme',
            'deepone' => 'tema.deepone',
            'deepone-pink' => 'tema.deepone-pink',
            'logangold' => 'tema.logangold',
            'mahligai' => 'tema.mahligai',
            'spiderman' => 'tema.spiderman.ultah-induk',
            'quinceanera' => 'tema.quinceanera',
            'wedding_blue' => 'tema.wedding_blue',
            'wedding-25d' => 'tema.wedding-25d',
            'kastil-3d' => 'tema.kastil-3d',
            'glasshouse-3d' => 'tema.glasshouse-3d',
        ];
    }

    protected function weddingThemePaths(): array
    {
        return [
            'darksweet' => 'tema.darksweet.darksweet',
            'darkpre' => 'tema.darkpre.darkpre',
            'whitepre' => 'tema.whitepre.whitepre',
            'flowerone' => 'tema.flowerone.flowerone',
            'standtheme' => 'tema.standtheme.standtheme',
            'deepone' => 'tema.deepone',
            'deepone-pink' => 'tema.deepone-pink',
            'logangold' => 'tema.logangold',
            'mahligai' => 'tema.mahligai',
            'wedding_blue' => 'tema.wedding_blue',
            'wedding-25d' => 'tema.wedding-25d',
            'kastil-3d' => 'tema.kastil-3d',
            'glasshouse-3d' => 'tema.glasshouse-3d',
        ];
    }

    protected function createTheme(string $path, string $eventTypeKey = 'wedding'): Theme
    {
        $category = Category::factory()->create();
        $eventTypeId = \App\Models\EventType::query()->where('key', $eventTypeKey)->value('id');

        return Theme::create([
            'nama' => 'Tema ' . Str::afterLast($path, '.'),
            'category_id' => $category->id,
            'event_type_id' => $eventTypeId,
            'path' => $path,
            'demo' => $path,
            'thumbnail' => null,
        ]);
    }

    protected function createData(string $themePath, bool $active = true, string $eventTypeKey = 'wedding'): Data
    {
        $theme = $this->createTheme($themePath, $eventTypeKey);

        $factory = Data::factory();
        if ($active) {
            $factory = $factory->active();
        }

        return $factory->create([
            'theme_id' => $theme->id,
            'event_type_id' => \App\Models\EventType::query()->where('key', $eventTypeKey)->value('id'),
            'title' => 'Undangan ' . Str::afterLast($themePath, '.'),
            'slug' => 'undangan-' . Str::lower(Str::random(8)),
        ]);
    }

    protected function createCompleteRelations(Data $data): void
    {
        Model::unguard();

        Pria::create([
            'data_id' => $data->id,
            'nama_lengkap' => 'Teddy Prakarsa',
            'nama_panggilan' => 'Teddy',
            'deskripsi' => 'Putra pertama',
            'image' => 'pengantin/pria.jpg',
        ]);

        Wanita::create([
            'data_id' => $data->id,
            'nama_lengkap' => 'Ajeng Febian',
            'nama_panggilan' => 'Ajeng',
            'deskripsi' => 'Putri pertama',
            'image' => 'pengantin/wanita.jpg',
        ]);

        Acara::create([
            'data_id' => $data->id,
            'nama_acara' => 'Akad Nikah',
            'vanue' => 'Gedung Mawar',
            'alamat' => 'Jl. Mawar No. 1',
            'date' => '2026-08-14',
            'jam_start' => '09:00',
            'jam_end' => '11:00',
            'zona_waktu' => 'WIB',
            'maps' => 'https://maps.google.com/?q=jakarta',
        ]);

        Acara::create([
            'data_id' => $data->id,
            'nama_acara' => 'Resepsi',
            'vanue' => 'Gedung Melati',
            'alamat' => 'Jl. Melati No. 2',
            'date' => '2026-08-15',
            'jam_start' => '13:00',
            'jam_end' => 'Selesai',
            'zona_waktu' => 'WIB',
            'maps' => null,
        ]);

        Galery::create(['data_id' => $data->id, 'poto' => 'gallery/a.jpg', 'video' => null]);
        Galery::create(['data_id' => $data->id, 'poto' => 'gallery/b.jpg', 'video' => null]);
        Galery::create(['data_id' => $data->id, 'poto' => null, 'video' => 'https://www.youtube.com/embed/abc123']);

        Sound::create(['data_id' => $data->id, 'sound' => 'https://youtu.be/sound', 'start' => 0, 'isActive' => true]);

        FiturUcapan::create([
            'data_id' => $data->id,
            'isActive' => true,
            'publicIsActive' => true,
            'viewIsActive' => true,
        ]);

        Streaming::create(['data_id' => $data->id, 'link' => 'https://youtube.com/live/stream', 'isActive' => true]);

        FiturKado::create(['data_id' => $data->id, 'isActive' => true]);

        $giftPay = GiftPay::create(['nama_pay' => 'BCA', 'icon' => 'kado/bca.png']);
        Kado::create([
            'data_id' => $data->id,
            'gift_id' => $giftPay->id,
            'namaPay' => 'Teddy',
            'nomorPay' => '1234567890',
            'qris' => 'kado/qris.png',
        ]);

        $kisah = KisahCinta::create([
            'data_id' => $data->id,
            'title' => 'Pertama Bertemu',
            'deskripsi' => 'Kisah pertama kami.',
        ]);
        ImgKisahCinta::create(['data_id' => $data->id, 'kisah_id' => $kisah->id, 'image' => 'kisah/kisah.jpg']);

        $titleFont = Fonts::create(['nama' => 'Dancing Script', 'link' => 'https://fonts.googleapis.com/css2?family=Dancing+Script', 'is_active' => true]);
        $subFont = Fonts::create(['nama' => 'Capriola', 'link' => 'https://fonts.googleapis.com/css2?family=Capriola', 'is_active' => true]);
        DataFonts::create([
            'data_id' => $data->id,
            'f_title' => $titleFont->id,
            'f_sub' => $subFont->id,
            's_title' => 40,
            's_sub' => 16,
        ]);

        ThumbnailWa::create(['data_id' => $data->id, 'thumbnail' => 'thumbnail/wa.jpg']);
        TeksUndangan::create([
            'data_id' => $data->id,
            'pembuka' => 'Assalamualaikum warahmatullahi wabarakatuh.',
            'acara' => 'Kami mengundang anda ke acara kami.',
            'penutup' => 'Terima kasih.',
        ]);
        coverUndangan::create(['data_id' => $data->id, 'cover_satu' => 'cover/satu.jpg', 'cover_dua' => 'cover/dua.jpg']);
        Setting::create(['data_id' => $data->id, 'acara' => 'The Wedding', 'subacara' => 'Akad & Resepsi']);
        Qoute::create([
            'data_id' => $data->id,
            'title' => 'بِسْمِ اللهِ الرَّحْمٰنِ الرَّحِيْمِ',
            'qoute' => 'Dan di antara tanda-tanda kebesaran-Nya...',
            'subtitle' => 'QS. Ar-Rum: 21',
        ]);
        teksPenutup::create(['data_id' => $data->id, 'hormat_kami' => 'Keluarga Besar', 'mengundang' => 'Keluarga besar kedua mempelai']);
        BirthdayProfile::create([
            'data_id' => $data->id,
            'name' => 'Teddy',
            'nickname' => 'Teddy',
            'age' => 1,
            'parent_name' => 'Orang Tua',
            'description' => null,
            'photo' => 'birthday/photo.jpg',
        ]);
        EventDetail::create([
            'data_id' => $data->id,
            'headline' => 'Happy Birthday',
            'host_name' => 'Keluarga',
            'speaker_name' => null,
            'dress_code' => null,
            'description' => null,
            'image' => null,
        ]);

        Model::reguard();
    }

    protected function visitSlug(Data $data): string
    {
        return route('visit', ['slug' => $data->slug]);
    }

    public function test_all_twelve_themes_render_with_minimal_data(): void
    {
        foreach ($this->themePaths() as $name => $path) {
            $data = $this->createData($path);

            $response = $this->get($this->visitSlug($data));

            $this->assertSame(200, $response->getStatusCode(), "Theme {$name} gagal render dengan data minimal: {$response->getContent()}");
        }
    }

    public function test_all_twelve_themes_render_with_partial_data(): void
    {
        foreach ($this->themePaths() as $name => $path) {
            $data = $this->createData($path);

            Model::unguard();
            Pria::create([
                'data_id' => $data->id,
                'nama_lengkap' => 'Teddy Prakarsa',
                'nama_panggilan' => 'Teddy',
                'deskripsi' => 'Putra pertama',
                'image' => 'pengantin/pria.jpg',
            ]);
            Wanita::create([
                'data_id' => $data->id,
                'nama_lengkap' => 'Ajeng Febian',
                'nama_panggilan' => 'Ajeng',
                'deskripsi' => 'Putri pertama',
                'image' => 'pengantin/wanita.jpg',
            ]);
            Acara::create([
                'data_id' => $data->id,
                'nama_acara' => 'Akad Nikah',
                'vanue' => 'Gedung Mawar',
                'alamat' => 'Jl. Mawar No. 1',
                'date' => '2026-08-14',
                'jam_start' => '09:00',
                'jam_end' => '11:00',
                'zona_waktu' => 'WIB',
                'maps' => null,
            ]);
            Model::reguard();

            $response = $this->get($this->visitSlug($data));

            $this->assertSame(200, $response->getStatusCode(), "Theme {$name} gagal render dengan data partial: {$response->getContent()}");
        }
    }

    public function test_all_twelve_themes_render_with_complete_data(): void
    {
        foreach ($this->themePaths() as $name => $path) {
            $data = $this->createData($path);
            $this->createCompleteRelations($data);

            $response = $this->get($this->visitSlug($data));

            $this->assertSame(200, $response->getStatusCode(), "Theme {$name} gagal render dengan data lengkap: {$response->getContent()}");
        }
    }

    public function test_darksweet_renders_with_gallery_of_zero_to_three_photos(): void
    {
        foreach ([0, 1, 2, 3] as $count) {
            $data = $this->createData('tema.darksweet.darksweet');

            Model::unguard();
            for ($i = 1; $i <= $count; $i++) {
                Galery::create(['data_id' => $data->id, 'poto' => "gallery/p{$i}.jpg", 'video' => null]);
            }
            Model::reguard();

            $response = $this->get($this->visitSlug($data));

            $this->assertSame(200, $response->getStatusCode(), "darksweet gagal render dengan {$count} foto: {$response->getContent()}");
            $this->assertStringNotContainsString('Undefined array key', (string) $response->getContent());
            $this->assertStringNotContainsString('Attempt to read property', (string) $response->getContent());
        }
    }

    public function test_sparse_gallery_indexes_are_normalized(): void
    {
        $data = $this->createData('tema.darksweet.darksweet');

        // Baris kosong, baris khusus video, lalu dua foto => sebelum values(),
        // index $poto dimulai dari 2 sehingga $poto[0] tidak terdefinisi.
        Model::unguard();
        Galery::create(['data_id' => $data->id, 'poto' => null, 'video' => null]);
        Galery::create(['data_id' => $data->id, 'poto' => null, 'video' => 'https://www.youtube.com/embed/sparse1']);
        Galery::create(['data_id' => $data->id, 'poto' => 'gallery/p1.jpg', 'video' => null]);
        Galery::create(['data_id' => $data->id, 'poto' => 'gallery/p2.jpg', 'video' => null]);
        Model::reguard();

        $response = $this->get($this->visitSlug($data));

        $this->assertSame(200, $response->getStatusCode(), 'darksweet gagal render dengan galeri sparse: ' . $response->getContent());
        $this->assertStringContainsString('storage/gallery/p1.jpg', $response->getContent());
        $this->assertStringContainsString('storage/gallery/p2.jpg', $response->getContent());
        $this->assertStringContainsString('https://www.youtube.com/embed/sparse1', $response->getContent());
    }

    /**
     * Theme yang merupakan tema ulang tahun (birthday).
     */
    protected function birthdayThemePaths(): array
    {
        return [
            'spiderman' => 'tema.spiderman.ultah-induk',
            'quinceanera' => 'tema.quinceanera',
        ];
    }

    public function test_all_twelve_themes_render_all_gallery_photos(): void
    {
        $birthday = $this->birthdayThemePaths();

        $cases = [
            '0 foto' => [],
            '1 foto' => ['gallery/a.jpg'],
            '2 foto' => ['gallery/a.jpg', 'gallery/b.jpg'],
            '4 foto' => ['gallery/a.jpg', 'gallery/b.jpg', 'gallery/c.jpg', 'gallery/d.jpg'],
        ];

        foreach ($cases as $label => $photos) {
            foreach ($this->themePaths() as $name => $path) {
                $eventType = isset($birthday[$name]) ? 'birthday' : 'wedding';
                $data = $this->createData($path, true, $eventType);
                $this->createCompleteRelations($data);

                // Kendalikan jumlah foto gallery yang tepat.
                Model::unguard();
                Galery::where('data_id', $data->id)->delete();
                foreach ($photos as $photo) {
                    Galery::create(['data_id' => $data->id, 'poto' => $photo, 'video' => null]);
                }
                Model::reguard();

                $response = $this->get($this->visitSlug($data));
                $content = (string) $response->getContent();

                $this->assertSame(200, $response->getStatusCode(), "Theme {$name} gagal render dengan {$label}: {$content}");
                $this->assertStringNotContainsString('Undefined array key', $content, "Theme {$name} memunculkan undefined index dengan {$label}.");
                $this->assertStringNotContainsString('Attempt to read property', $content, "Theme {$name} memunculkan property error dengan {$label}.");

                foreach ($photos as $photo) {
                    $this->assertStringContainsString('storage/' . $photo, $content, "Theme {$name} tidak merender {$photo} pada {$label}.");
                }
            }
        }
    }

    public function test_theme_store_and_update_reject_invalid_view_paths(): void
    {
        $category = Category::factory()->create();
        $eventTypeId = \App\Models\EventType::query()->where('key', 'wedding')->value('id');

        Livewire::test(ThemeDemo::class)
            ->set('nama', 'Tema Baru')
            ->set('category_id', $category->id)
            ->set('event_type_id', (string) $eventTypeId)
            ->set('path', 'tema.tidak.ada')
            ->set('demo', 'temademo.darksweet')
            ->call('store')
            ->assertHasErrors(['path']);

        $this->assertDatabaseMissing('themes', ['nama' => 'Tema Baru']);

        // Demo dynamic theme (tema.*) ditolak walau view-nya ada.
        Livewire::test(ThemeDemo::class)
            ->set('nama', 'Tema Baru')
            ->set('category_id', $category->id)
            ->set('event_type_id', (string) $eventTypeId)
            ->set('path', 'tema.darksweet.darksweet')
            ->set('demo', 'tema.darkpre.darkpre')
            ->call('store')
            ->assertHasErrors(['demo']);

        $this->assertDatabaseMissing('themes', ['nama' => 'Tema Baru']);

        // Demo temademo.* yang tidak ada tetap ditolak.
        Livewire::test(ThemeDemo::class)
            ->set('nama', 'Tema Baru')
            ->set('category_id', $category->id)
            ->set('event_type_id', (string) $eventTypeId)
            ->set('path', 'tema.darksweet.darksweet')
            ->set('demo', 'temademo.tidak.ada')
            ->call('store')
            ->assertHasErrors(['demo']);

        $this->assertDatabaseMissing('themes', ['nama' => 'Tema Baru']);

        $theme = $this->createTheme('tema.darksweet.darksweet');

        Livewire::test(ThemeDemo::class)
            ->set('theme_id', $theme->id)
            ->set('nama', 'Tema Diubah')
            ->set('category_id', $category->id)
            ->set('event_type_id', (string) $eventTypeId)
            ->set('path', 'tema.tidak.ada.lagi')
            ->set('demo', '')
            ->call('update')
            ->assertHasErrors(['path']);

        $this->assertDatabaseHas('themes', ['id' => $theme->id, 'path' => 'tema.darksweet.darksweet']);
    }

    public function test_theme_store_accepts_valid_view_paths(): void
    {
        $category = Category::factory()->create();
        $eventTypeId = \App\Models\EventType::query()->where('key', 'wedding')->value('id');

        $this->assertDatabaseMissing('themes', ['nama' => 'Tema Valid']);

        Livewire::test(ThemeDemo::class)
            ->set('nama', 'Tema Valid')
            ->set('category_id', $category->id)
            ->set('event_type_id', (string) $eventTypeId)
            ->set('path', 'tema.darksweet.darksweet')
            ->set('demo', 'temademo.darksweet')
            ->call('store')
            ->assertHasNoErrors(['path', 'demo']);

        $this->assertDatabaseHas('themes', [
            'nama' => 'Tema Valid',
            'path' => 'tema.darksweet.darksweet',
            'demo' => 'temademo.darksweet',
        ]);
    }

    /**
     * Theme yang wajib mendukung player musik bersama.
     */
    protected function musicThemePaths(): array
    {
        return [
            'darksweet' => 'tema.darksweet.darksweet',
            'darkpre' => 'tema.darkpre.darkpre',
            'whitepre' => 'tema.whitepre.whitepre',
            'flowerone' => 'tema.flowerone.flowerone',
            'standtheme' => 'tema.standtheme.standtheme',
            'spiderman' => 'tema.spiderman.ultah-induk',
            'deepone' => 'tema.deepone',
            'deepone-pink' => 'tema.deepone-pink',
            'logangold' => 'tema.logangold',
            'mahligai' => 'tema.mahligai',
            'wedding-25d' => 'tema.wedding-25d',
            'kastil-3d' => 'tema.kastil-3d',
            'glasshouse-3d' => 'tema.glasshouse-3d',
        ];
    }

    protected function createSound(Data $data, ?string $sound, int $start = 0, bool $isActive = true): void
    {
        Sound::create([
            'data_id' => $data->id,
            'sound' => $sound,
            'start' => $start,
            'isActive' => $isActive,
        ]);
    }

    public function test_music_themes_render_when_sound_missing_or_inactive(): void
    {
        foreach ($this->musicThemePaths() as $name => $path) {
            $data = $this->createData($path, true, $name === 'spiderman' ? 'birthday' : 'wedding');
            $response = $this->get($this->visitSlug($data));
            $this->assertSame(200, $response->getStatusCode(), "{$name} gagal render tanpa sound: " . $response->getContent());
            $this->assertMusicPlayerIsInactive($name, (string) $response->getContent());

            $this->createSound($data, 'musik/lagu.mp3', 0, false);
            $response = $this->get($this->visitSlug($data));
            $this->assertSame(200, $response->getStatusCode(), "{$name} gagal render dengan sound nonaktif: " . $response->getContent());
            $this->assertMusicPlayerIsInactive($name, (string) $response->getContent());

            foreach (['null', ''] as $source) {
                $data->sound()->update(['sound' => $source, 'isActive' => true]);
                $response = $this->get($this->visitSlug($data));
                $response->assertOk();
                $this->assertMusicPlayerIsInactive($name, (string) $response->getContent());
            }
        }
    }

    protected function assertMusicPlayerIsInactive(string $name, string $content): void
    {
        $this->assertStringNotContainsString('id="bgMusic"', $content);
        $this->assertStringNotContainsString('id="bgMusicFrame"', $content);
        $this->assertStringNotContainsString('id="videoFrame"', $content);

        if (in_array($name, ['darksweet', 'darkpre', 'whitepre', 'flowerone', 'standtheme', 'spiderman'], true)) {
            $this->assertStringContainsString('id="musicToggle"', $content);

            return;
        }

        $this->assertStringNotContainsString('id="musicToggle"', $content);
    }

    public function test_darksweet_uses_core_music_player_after_opening_cover(): void
    {
        $data = $this->createData('tema.darksweet.darksweet');
        $this->createSound($data, 'https://www.youtube.com/embed/dQw4w9WgXcQ?start=10', 30);

        $response = $this->get($this->visitSlug($data));
        $content = (string) $response->getContent();

        $response->assertOk();
        $this->assertStringContainsString('id="musicToggle"', $content);
        $this->assertStringContainsString('id="bgMusicFrame"', $content);
        $this->assertStringContainsString('data-embed="https://www.youtube.com/embed/dQw4w9WgXcQ?start=30"', $content);
        $this->assertStringNotContainsString('id="videoFrame"', $content);
        $this->assertStringNotContainsString('start: 0', $content);
    }

    public function test_darkpre_and_whitepre_use_core_music_player(): void
    {
        foreach (['darkpre' => 'tema.darkpre.darkpre', 'whitepre' => 'tema.whitepre.whitepre'] as $name => $path) {
            $data = $this->createData($path);
            $this->createSound($data, 'https://www.youtube.com/embed/dQw4w9WgXcQ?start=10', 60);

            $response = $this->get($this->visitSlug($data));
            $content = (string) $response->getContent();

            $response->assertOk();
            $this->assertStringContainsString('id="musicToggle"', $content, "{$name} tidak merender tombol musik.");
            $this->assertStringContainsString('id="bgMusicFrame"', $content, "{$name} tidak memakai core player.");
            $this->assertStringContainsString('data-embed="https://www.youtube.com/embed/dQw4w9WgXcQ?start=60"', $content, "{$name} tidak memakai start database.");
            $this->assertStringNotContainsString('id="videoFrame"', $content, "{$name} masih merender player legacy.");
            $this->assertStringNotContainsString('data-sound=', $content, "{$name} masih merender URL construction legacy.");
        }
    }

    public function test_music_themes_render_direct_audio_url_without_storage_prefix(): void
    {
        foreach ([0, 10, 30, 60] as $start) {
            foreach ($this->musicThemePaths() as $name => $path) {
                $data = $this->createData($path, true, $name === 'spiderman' ? 'birthday' : 'wedding');
                $this->createSound($data, 'https://cdn.example.com/lagu.mp3', $start);

                $response = $this->get($this->visitSlug($data));
                $content = (string) $response->getContent();

                $this->assertSame(200, $response->getStatusCode(), "{$name} gagal render direct audio start {$start}: " . $content);
                $this->assertStringContainsString('id="bgMusic"', $content);
                $this->assertStringContainsString('src="https://cdn.example.com/lagu.mp3"', $content);
                $this->assertStringContainsString("data-start=\"{$start}\"", $content);
                $this->assertStringNotContainsString('storage/https://cdn.example.com', $content);
            }
        }
    }

    public function test_music_themes_use_storage_url_for_local_audio_path(): void
    {
        foreach ($this->musicThemePaths() as $name => $path) {
            $data = $this->createData($path, true, $name === 'spiderman' ? 'birthday' : 'wedding');
            $this->createSound($data, 'musik/lagu.mp3', 30);

            $response = $this->get($this->visitSlug($data));
            $content = (string) $response->getContent();

            $this->assertSame(200, $response->getStatusCode(), "{$name} gagal render dengan local audio path: " . $content);
            $this->assertStringContainsString('id="bgMusic"', $content);
            $this->assertStringContainsString('/storage/musik/lagu.mp3', $content);
            $this->assertStringContainsString('data-start="30"', $content);
        }
    }

    public function test_music_themes_do_not_put_youtube_embed_url_into_audio_tag(): void
    {
        foreach ($this->musicThemePaths() as $name => $path) {
            $data = $this->createData($path, true, $name === 'spiderman' ? 'birthday' : 'wedding');
            $this->createSound($data, 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0);

            $response = $this->get($this->visitSlug($data));
            $content = (string) $response->getContent();

            $this->assertSame(200, $response->getStatusCode(), "{$name} gagal render dengan URL embed YouTube: " . $content);
            $this->assertStringNotContainsString('<audio', $content);
            $this->assertStringContainsString('id="bgMusicFrame"', $content);
            $this->assertStringContainsString('youtube.com/embed/dQw4w9WgXcQ', $content);
        }
    }

    public function test_music_themes_normalize_youtube_start_from_database(): void
    {
        $sources = [
            'youtu.be' => ['https://youtu.be/dQw4w9WgXcQ', 0],
            'embed-with-start-reset-to-zero' => ['https://www.youtube.com/embed/dQw4w9WgXcQ?start=60', 0],
            'watch' => ['https://www.youtube.com/watch?v=dQw4w9WgXcQ', 10],
            'embed-with-start' => ['https://www.youtube.com/embed/dQw4w9WgXcQ?start=10', 30],
            'watch-with-start' => ['https://www.youtube.com/watch?v=dQw4w9WgXcQ&start=10', 60],
        ];

        foreach ($sources as $sourceName => [$source, $start]) {
            foreach ($this->musicThemePaths() as $name => $path) {
                $data = $this->createData($path, true, $name === 'spiderman' ? 'birthday' : 'wedding');
                $this->createSound($data, $source, $start);

                $response = $this->get($this->visitSlug($data));
                $content = (string) $response->getContent();
                $expectedEmbed = 'https://www.youtube.com/embed/dQw4w9WgXcQ';
                $expectedQuery = $start > 0 ? "?start={$start}" : '';

                $this->assertSame(200, $response->getStatusCode(), "{$name} gagal render {$sourceName}: " . $content);
                $this->assertStringNotContainsString('<audio', $content);
                $this->assertStringContainsString('id="bgMusicFrame"', $content);
                $this->assertStringContainsString("data-embed=\"{$expectedEmbed}{$expectedQuery}\"", $content);
                $this->assertStringContainsString("src=\"{$expectedEmbed}{$expectedQuery}" . ($start > 0 ? '&amp;' : '?') . 'enablejsapi=1"', $content);
                $this->assertStringNotContainsString('?start=' . $start . '?start=', $content);
                $this->assertStringNotContainsString('&start=' . $start . '&start=', $content);
                if ($sourceName === 'embed-with-start' || $sourceName === 'watch-with-start') {
                    $this->assertStringNotContainsString('start=10&start=', $content);
                }
            }
        }
    }

    public static function remainingMusicThemes(): array
    {
        return [
            'flowerone' => ['tema.flowerone.flowerone', 'tema/flowerone/js/openCover.js', 'wedding'],
            'standtheme' => ['tema.standtheme.standtheme', 'tema/standtheme/js/modal.js', 'wedding'],
            'spiderman' => ['tema.spiderman.ultah-induk', 'tema/spiderman/src/js/audio.js', 'birthday'],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('remainingMusicThemes')]
    public function test_remaining_themes_connect_cover_and_controls_to_core_music(string $path, string $script, string $eventType): void
    {
        $data = $this->createData($path, true, $eventType);
        $this->createSound($data, 'https://www.youtube.com/embed/dQw4w9WgXcQ?start=10', 30);

        $response = $this->get($this->visitSlug($data));
        $response->assertOk();
        $content = (string) $response->getContent();
        $javascript = file_get_contents(public_path($script));

        // Core binds immediately: the existing control must precede its only engine.
        $this->assertSame(1, substr_count($content, 'id="musicToggle"'));
        $this->assertSame(1, substr_count($content, 'id="bgMusicFrame"'));
        $this->assertSame(1, substr_count($content, 'window.musicPlayer ='));
        $this->assertLessThan(strpos($content, 'window.musicPlayer ='), strpos($content, 'id="musicToggle"'));
        $this->assertStringContainsString(asset($script), $content);
        $this->assertStringContainsString('window.musicPlayer?.play()', $javascript);

        foreach (['id="videoFrame"', 'data-video-url=', 'data-video-start=', 'c2rgrqEFVKc'] as $legacy) {
            $this->assertStringNotContainsString($legacy, $content);
        }
        foreach (['videoFrame', 'youtube.com', 'youtu.be', 'isPlaying', '.src ='] as $legacy) {
            $this->assertStringNotContainsString($legacy, $javascript);
        }

        if ($path !== 'tema.standtheme.standtheme') {
            $this->assertStringContainsString("#musicToggle .fa-music::before { content: '\\f04b'; }", $content);
            $this->assertDoesNotMatchRegularExpression('/class="[^"]*fa-play[^"]*fa-pause|class="[^"]*fa-pause[^"]*fa-play/', $content);
        }

        if ($path === 'tema.flowerone.flowerone') {
            $this->assertStringNotContainsString(asset('tema/flowerone/js/cover.js'), $content);
        }
    }

    public function test_flowerone_demo_keeps_its_standalone_music_controls(): void
    {
        $content = view('temademo.flowerone')->render();
        $javascript = file_get_contents(public_path('tema/flowerone/js/cover.js'));

        $this->assertStringContainsString(asset('tema/flowerone/js/cover.js'), $content);
        $this->assertStringNotContainsString(asset('tema/flowerone/js/openCover.js'), $content);
        foreach (['openCover', 'videoFrame', 'toggleButton'] as $id) {
            $this->assertStringContainsString('id="' . $id . '"', $content);
            $this->assertStringContainsString("document.getElementById('{$id}')", $javascript);
        }
        $this->assertStringNotContainsString('window.musicPlayer', $javascript);
        $this->assertStringContainsString("openCover.addEventListener('click'", $javascript);
        $this->assertStringContainsString("toggleButton.addEventListener('click'", $javascript);
        $this->assertStringContainsString('videoFrame.src = "https://www.youtube.com/embed/VDbVXpJWA-k', $javascript);
        $this->assertStringContainsString('autoplay=1', $javascript);
        $this->assertStringContainsString('fa-pause', $javascript);
        $this->assertStringContainsString('fa-play', $javascript);
    }

    public function test_quinceanera_theme_is_registered_for_birthday_event_type(): void
    {
        $data = $this->createData('tema.quinceanera', true, 'birthday');

        $this->assertSame('birthday', $data->eventType?->key);
        $this->assertSame('tema.quinceanera', $data->theme->path);
        $this->assertSame('birthday', $data->theme->eventType?->key);

        $response = $this->get($this->visitSlug($data));

        $this->assertSame(200, $response->getStatusCode(), 'Quinceanera gagal render untuk undangan birthday: ' . $response->getContent());
        $this->assertStringContainsString('id="openInvitation"', (string) $response->getContent());
    }

    public function test_wedding_blue_theme_is_registered_for_wedding_event_type(): void
    {
        $data = $this->createData('tema.wedding_blue', true, 'wedding');

        $this->assertSame('wedding', $data->eventType?->key);
        $this->assertSame('tema.wedding_blue', $data->theme->path);
        $this->assertSame('wedding', $data->theme->eventType?->key);

        $response = $this->get($this->visitSlug($data));

        $this->assertSame(200, $response->getStatusCode(), 'Wedding Blue gagal render untuk undangan wedding: ' . $response->getContent());
        $this->assertStringContainsString('id="openInvitation"', (string) $response->getContent());
    }

    public function test_wedding_themes_render_both_profile_images(): void
    {
        foreach ($this->weddingThemePaths() as $name => $path) {
            $data = $this->createData($path);
            $this->createCompleteRelations($data);

            $response = $this->get($this->visitSlug($data));
            $content = (string) $response->getContent();

            $response->assertOk("Theme {$name} gagal render profile pasangan.");
            $this->assertStringContainsString('storage/pengantin/pria.jpg', $content, "Theme {$name} tidak merender foto pria.");
            $this->assertStringContainsString('storage/pengantin/wanita.jpg', $content, "Theme {$name} tidak merender foto wanita.");
        }
    }
// ──────────────────────────────────────────────
    // SOCIAL PREVIEW / OG METADATA TESTS
    // ──────────────────────────────────────────────

    public function test_all_twelve_themes_have_social_preview_meta(): void
    {
        foreach ($this->themePaths() as $name => $path) {
            $data = $this->createData($path);
            $this->createCompleteRelations($data);

            $response = $this->get($this->visitSlug($data));
            $content = (string) $response->getContent();

            $response->assertOk("Theme {$name} gagal render untuk social preview test.");

            // og:image must be present and must NOT be empty /storage/
            $this->assertStringContainsString('og:image', $content, "Theme {$name} tidak punya og:image.");
            $this->assertStringNotContainsString('og:image" content="' . url('storage/') . '"', $content, "Theme {$name} og:image kosong /storage/.");
            $this->assertStringNotContainsString('og:image" content="' . secure_url('storage/') . '"', $content, "Theme {$name} og:image kosong /storage/ (secure).");

            // og:image URL must be non-empty, absolute, scheme https
            preg_match('/<meta property="og:image" content="([^"]+)"/', $content, $m);
            $this->assertNotEmpty($m[1] ?? '', "Theme {$name} og:image URL kosong.");
            $this->assertStringStartsWith('https://', $m[1], "Theme {$name} og:image URL tidak absolute HTTPS.");

            // og:image:secure_url
            $this->assertStringContainsString('og:image:secure_url', $content, "Theme {$name} tidak punya og:image:secure_url.");

            // og:image:type — thumbnail is 'thumbnail/wa.jpg' → image/jpeg
            $this->assertStringContainsString('og:image:type', $content, "Theme {$name} tidak punya og:image:type.");
            $this->assertStringContainsString('image/jpeg', $content, "Theme {$name} og:image:type bukan image/jpeg.");

            // twitter:image
            $this->assertStringContainsString('twitter:image', $content, "Theme {$name} tidak punya twitter:image.");
            $this->assertStringContainsString('summary_large_image', $content, "Theme {$name} tidak punya twitter:card.");
        }
    }

    public function test_thumbnail_available_og_image_is_absolute_https(): void
    {
        foreach ($this->themePaths() as $name => $path) {
            $data = $this->createData($path);
            $this->createCompleteRelations($data);

            $response = $this->get($this->visitSlug($data));
            $content = (string) $response->getContent();

            $response->assertOk();

            $this->assertStringContainsString('/storage/thumbnail/wa.jpg', $content, "Theme {$name} tidak menyertakan thumbnail path.");

            // Parse og:image URL and assert absolute HTTPS
            preg_match('/<meta property="og:image" content="([^"]+)"/', $content, $m);
            $this->assertNotEmpty($m[1] ?? '', "Theme {$name} og:image URL kosong.");
            $this->assertStringStartsWith('https://', $m[1], "Theme {$name} og:image URL tidak absolute HTTPS.");
            $this->assertStringContainsString('/storage/thumbnail/wa.jpg', $m[1], "Theme {$name} og:image URL tidak mengandung path thumbnail.");
        }
    }

    public function test_og_image_secure_url_matches_image_url(): void
    {
        $data = $this->createData('tema.darksweet.darksweet');
        $this->createCompleteRelations($data);

        $response = $this->get($this->visitSlug($data));
        $content = (string) $response->getContent();

        $response->assertOk();

        preg_match('/<meta property="og:image" content="([^"]+)"/', $content, $imageMatch);
        preg_match('/<meta property="og:image:secure_url" content="([^"]+)"/', $content, $secureMatch);

        $this->assertNotEmpty($imageMatch, 'og:image tidak ditemukan.');
        $this->assertNotEmpty($secureMatch, 'og:image:secure_url tidak ditemukan.');
        $this->assertSame($imageMatch[1], $secureMatch[1], 'og:image:secure_url harus sama dengan og:image.');
    }

    public function test_thumbnail_null_does_not_produce_broken_storage_url(): void
    {
        foreach ($this->themePaths() as $name => $path) {
            $data = $this->createData($path);
            $this->createCompleteRelations($data);

            if ($data->thumbnailWas) {
                $data->thumbnailWas->delete();
                $data->unsetRelation('thumbnailWas');
            }

            $response = $this->get($this->visitSlug($data));
            $content = (string) $response->getContent();

            $response->assertOk();

            $this->assertStringNotContainsString('og:image" content="' . url('storage/') . '"', $content, "Theme {$name} broken /storage/ saat thumbnail null.");
            $this->assertStringNotContainsString('og:image" content="' . secure_url('storage/') . '"', $content, "Theme {$name} broken /storage/ (secure) saat thumbnail null.");
            // Fallback uses default-invitation.png
            $this->assertStringContainsString('default-invitation.png', $content, "Theme {$name} tidak fallback ke default-invitation.png saat thumbnail null.");

            // When thumbnail null, type should be image/png (fallback PNG)
            $this->assertStringContainsString('og:image:type" content="image/png"', $content, "Theme {$name} fallback type bukan image/png.");

            // When thumbnail null, width/height should still be present (fallback known dimensions)
            $this->assertStringContainsString('og:image:width" content="1024"', $content, "Theme {$name} tidak punya og:image:width saat fallback.");
            $this->assertStringContainsString('og:image:height" content="1024"', $content, "Theme {$name} tidak punya og:image:height saat fallback.");
        }
    }

    public function test_og_image_type_derived_from_thumbnail_extension(): void
    {
        // Test JPG extension
        $data = $this->createData('tema.darksweet.darksweet');
        $this->createCompleteRelations($data);
        $response = $this->get($this->visitSlug($data));
        $content = (string) $response->getContent();
        $response->assertOk();
        $this->assertStringContainsString('og:image:type" content="image/jpeg"', $content, 'Thumbnail .jpg harus menghasilkan image/jpeg.');

        // Test PNG extension
        $data2 = $this->createData('tema.standtheme.standtheme');
        $this->createCompleteRelations($data2);
        $data2->thumbnailWas->update(['thumbnail' => 'thumbnail/wa.png']);
        $response2 = $this->get($this->visitSlug($data2));
        $content2 = (string) $response2->getContent();
        $response2->assertOk();
        $this->assertStringContainsString('og:image:type" content="image/png"', $content2, 'Thumbnail .png harus menghasilkan image/png.');

        // Test WEBP extension
        $data3 = $this->createData('tema.flowerone.flowerone');
        $this->createCompleteRelations($data3);
        $data3->thumbnailWas->update(['thumbnail' => 'thumbnail/wa.webp']);
        $response3 = $this->get($this->visitSlug($data3));
        $content3 = (string) $response3->getContent();
        $response3->assertOk();
        $this->assertStringContainsString('og:image:type" content="image/webp"', $content3, 'Thumbnail .webp harus menghasilkan image/webp.');
    }

    public function test_guest_route_does_not_require_authentication(): void
    {
        $data = $this->createData('tema.darksweet.darksweet');
        $this->createCompleteRelations($data);

        $response = $this->get($this->visitSlug($data));

        $response->assertOk();
        $this->assertGuest(null, 'Guest route membutuhkan autentikasi.');
    }

    public function test_fallback_image_exists_with_correct_format(): void
    {
        $path = public_path('images/default-invitation.png');
        $this->assertFileExists($path, 'Fallback image default-invitation.png tidak ditemukan.');

        // Verify MIME metadata matches PNG
        $info = getimagesize($path);
        $this->assertNotFalse($info, 'Fallback image bukan file gambar yang valid.');
        $this->assertSame('image/png', $info['mime'], 'Fallback image harus berformat PNG.');
        $this->assertSame(1024, $info[0], 'Fallback image width harus 1024.');
        $this->assertSame(1024, $info[1], 'Fallback image height harus 1024.');

        // Verify PNG signature (binary format matches extension)
        $fh = fopen($path, 'rb');
        $sig = fread($fh, 8);
        fclose($fh);
        $this->assertSame("\x89PNG\r\n\x1a\n", $sig, 'Fallback image harus memiliki PNG signature.');
    }
}
