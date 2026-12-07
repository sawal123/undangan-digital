<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $themes = [
            [
                'nama' => 'Wedding 2.5D',
                'category' => 'Nikah',
                'event_type_key' => 'wedding',
                'path' => 'tema.wedding-25d',
                'demo' => 'temademo.wedding-25d',
                'thumbnail' => 'tema/wedding-25d/images/couple-hero.webp',
            ],
            [
                'nama' => 'Kastil 3D',
                'category' => 'Nikah',
                'event_type_key' => 'wedding',
                'path' => 'tema.kastil-3d',
                'demo' => 'temademo.kastil-3d',
                'thumbnail' => 'tema/kastil-3d/images/couple-hero.webp',
            ],
        ];

        foreach ($themes as $theme) {
            $existing = DB::table('themes')
                ->where('path', $theme['path'])
                ->whereNull('deleted_at')
                ->first();

            if ($existing) {
                continue;
            }

            $softDeleted = DB::table('themes')
                ->where('path', $theme['path'])
                ->whereNotNull('deleted_at')
                ->first();

            if ($softDeleted) {
                DB::table('themes')
                    ->where('id', $softDeleted->id)
                    ->update([
                        'deleted_at' => null,
                        'updated_at' => now(),
                    ]);

                continue;
            }

            $eventTypeId = DB::table('event_types')
                ->where('key', $theme['event_type_key'])
                ->value('id') ?? 1;

            $categoryId = DB::table('categories')
                ->where('category', $theme['category'])
                ->value('id') ?? 1;

            DB::table('themes')->insert([
                'nama' => $theme['nama'],
                'category_id' => $categoryId,
                'event_type_id' => $eventTypeId,
                'path' => $theme['path'],
                'demo' => $theme['demo'],
                'thumbnail' => $theme['thumbnail'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('themes')
            ->whereIn('path', ['tema.wedding-25d', 'tema.kastil-3d'])
            ->delete();
    }
};
