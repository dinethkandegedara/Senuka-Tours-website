<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Destinations: foundation for the future Destination Management module (city-details page).
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->string('status')->default('active')->index();
            $table->timestamps();
        });

        Schema::create('tour_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->string('status')->default('active')->index();
            $table->timestamps();
        });

        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('tour_categories')->restrictOnDelete();
            $table->foreignId('destination_id')->nullable()->constrained('destinations')->nullOnDelete();
            $table->foreignId('author_id')->constrained('users')->restrictOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt');
            $table->longText('description');
            $table->string('featured_image')->nullable();

            // Duration
            $table->unsignedSmallInteger('duration_days')->default(1);
            $table->unsignedSmallInteger('duration_nights')->default(0);
            $table->string('duration_label')->nullable();

            // Pricing
            $table->decimal('regular_price', 12, 2)->default(0);
            $table->decimal('discounted_price', 12, 2)->nullable();
            $table->string('currency', 8)->default('LKR');
            $table->string('price_label', 30)->default('per_person');

            // Additional information
            $table->string('difficulty', 30)->nullable()->index();
            $table->unsignedSmallInteger('min_group_size')->nullable();
            $table->unsignedSmallInteger('max_group_size')->nullable();
            $table->string('recommended_age')->nullable();
            $table->string('languages')->nullable();
            $table->string('transportation')->nullable();
            $table->string('accommodation')->nullable();
            $table->string('meeting_point')->nullable();
            $table->text('cancellation_policy')->nullable();
            $table->text('important_notes')->nullable();

            // Publishing & SEO
            $table->string('status')->default('draft')->index(); // draft, published, scheduled
            $table->boolean('is_featured')->default(false)->index();
            $table->string('seo_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('canonical_url')->nullable();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'published_at']);
            $table->index(['category_id', 'status']);
            $table->index(['destination_id', 'status']);
        });

        Schema::create('tour_itinerary', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained('tours')->cascadeOnDelete();
            $table->unsignedSmallInteger('day_number');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['tour_id', 'sort_order']);
        });

        Schema::create('tour_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained('tours')->cascadeOnDelete();
            $table->string('image_path');
            $table->string('alt_text')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['tour_id', 'sort_order']);
        });

        foreach (['tour_inclusions', 'tour_exclusions', 'tour_highlights'] as $tableName) {
            Schema::create($tableName, function (Blueprint $table) {
                $table->id();
                $table->foreignId('tour_id')->constrained('tours')->cascadeOnDelete();
                $table->string('title');
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();

                $table->index(['tour_id', 'sort_order']);
            });
        }

        Schema::create('tour_faqs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained('tours')->cascadeOnDelete();
            $table->string('question');
            $table->text('answer');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['tour_id', 'sort_order']);
        });

        // Old-slug redirects so published tour URLs never break after a slug change.
        Schema::create('tour_slug_redirects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained('tours')->cascadeOnDelete();
            $table->string('old_slug')->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tour_slug_redirects');
        Schema::dropIfExists('tour_faqs');
        Schema::dropIfExists('tour_highlights');
        Schema::dropIfExists('tour_exclusions');
        Schema::dropIfExists('tour_inclusions');
        Schema::dropIfExists('tour_images');
        Schema::dropIfExists('tour_itinerary');
        Schema::dropIfExists('tours');
        Schema::dropIfExists('tour_categories');
        Schema::dropIfExists('destinations');
    }
};
