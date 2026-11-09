<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table): void {
            $table->id();
            $table->string('title', 255);
            $table->text('caption');
            $table->string('place', 255);
            $table->string('activity_date', 100);
            $table->string('image_path', 255);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order', 'id']);
        });

        // Seed initial 8 curated activities if available in landing translation
        $curatedItems = (array) config('landing.gallery_page.items', []);
        if (empty($curatedItems)) {
            $langItems = __('landing.gallery_page.items');
            if (is_array($langItems)) {
                $curatedItems = $langItems;
            }
        }

        if (! empty($curatedItems)) {
            $now = now();
            $rows = [];
            $count = count($curatedItems);

            foreach (array_values($curatedItems) as $index => $item) {
                if (! is_array($item)) {
                    continue;
                }

                $rows[] = [
                    'title' => (string) ($item['title'] ?? 'Kegiatan Pendampingan Halal'),
                    'caption' => (string) ($item['caption'] ?? ''),
                    'place' => (string) ($item['place'] ?? 'Sukabumi, Jawa Barat'),
                    'activity_date' => (string) ($item['date'] ?? '2026'),
                    'image_path' => (string) ($item['image'] ?? 'images/activity-1.webp'),
                    'sort_order' => $count - $index,
                    'is_active' => true,
                    'created_at' => $now->copy()->subMinutes($index),
                    'updated_at' => $now->copy()->subMinutes($index),
                ];
            }

            if (! empty($rows)) {
                DB::table('activities')->insert($rows);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
