<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gallery_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('slug', 140)->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'display_order']);
        });

        Schema::create('gallery_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gallery_category_id')
                ->nullable()
                ->constrained('gallery_categories')
                ->nullOnDelete();
            $table->string('title', 160)->nullable();
            $table->string('caption', 500)->nullable();
            $table->string('alt_text', 255);
            $table->string('image_path', 255);
            $table->string('thumbnail_path', 255)->nullable();
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->string('status', 20)->default('draft');
            $table->unsignedInteger('display_order')->default(0);
            $table->foreignId('uploaded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'display_order', 'id']);
            $table->index(['gallery_category_id', 'status']);
            $table->index('is_featured');
        });

        // Seed dedicated manage_gallery permission idempotently
        if (Schema::hasTable('permissions')) {
            if (!DB::table('permissions')->where('slug', 'manage_gallery')->exists()) {
                DB::table('permissions')->insert([
                    'name' => 'Gallery Management',
                    'slug' => 'manage_gallery',
                    'description' => 'Upload, organize, publish, and manage Sri Lanka travel gallery photos and categories.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Seed starter gallery categories idempotently (no fake photos)
        $categories = [
            ['name' => 'Nature & Landscapes', 'slug' => 'nature-landscapes', 'description' => 'Misty highlands, tea estates, waterfalls, and scenic vistas across Sri Lanka.', 'display_order' => 1],
            ['name' => 'Beaches', 'slug' => 'beaches', 'description' => 'Golden shores, palm-fringed coves, and turquoise waters along Sri Lanka\'s coastline.', 'display_order' => 2],
            ['name' => 'Wildlife & Safari', 'slug' => 'wildlife-safari', 'description' => 'Elephants, leopards, exotic birds, and national park safaris.', 'display_order' => 3],
            ['name' => 'Culture & Heritage', 'slug' => 'culture-heritage', 'description' => 'Ancient temples, historic forts, and vibrant Sri Lankan traditions.', 'display_order' => 4],
            ['name' => 'Adventures', 'slug' => 'adventures', 'description' => 'Mountain hikes, scenic train rides, and outdoor explorations.', 'display_order' => 5],
            ['name' => 'Travel Experiences', 'slug' => 'travel-experiences', 'description' => 'Authentic local moments, cuisine, and memorable journeys across the island.', 'display_order' => 6],
        ];

        $now = now();
        foreach ($categories as $cat) {
            if (!DB::table('gallery_categories')->where('slug', $cat['slug'])->exists()) {
                DB::table('gallery_categories')->insert([
                    'name' => $cat['name'],
                    'slug' => $cat['slug'],
                    'description' => $cat['description'],
                    'display_order' => $cat['display_order'],
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_images');
        Schema::dropIfExists('gallery_categories');

        if (Schema::hasTable('permissions')) {
            DB::table('permissions')->where('slug', 'manage_gallery')->delete();
        }
    }
};
