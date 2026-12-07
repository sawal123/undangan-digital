<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $updates = [
            'tema.wedding-25d' => 'tema/wedding-25d/images/thumbnail.webp',
            'tema.kastil-3d' => 'tema/kastil-3d/images/thumbnail.webp',
            'tema.glasshouse-3d' => 'tema/glasshouse-3d/images/thumbnail.webp',
        ];

        foreach ($updates as $path => $thumbnail) {
            DB::table('themes')
                ->where('path', $path)
                ->update([
                    'thumbnail' => $thumbnail,
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        $rollbacks = [
            'tema.wedding-25d' => 'tema/wedding-25d/images/couple-hero.webp',
            'tema.kastil-3d' => 'tema/kastil-3d/images/couple-hero.webp',
            'tema.glasshouse-3d' => 'tema/glasshouse-3d/images/couple-hero.jpg',
        ];

        foreach ($rollbacks as $path => $thumbnail) {
            DB::table('themes')
                ->where('path', $path)
                ->update([
                    'thumbnail' => $thumbnail,
                    'updated_at' => now(),
                ]);
        }
    }
};
