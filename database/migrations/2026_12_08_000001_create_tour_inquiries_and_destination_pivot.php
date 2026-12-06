<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Many-to-many pivot table so one tour can belong to many destinations
        Schema::create('destination_tour', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained('tours')->cascadeOnDelete();
            $table->foreignId('destination_id')->constrained('destinations')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['tour_id', 'destination_id']);
            $table->index(['destination_id', 'tour_id']);
        });

        // Backfill existing primary destination_id into pivot table
        if (Schema::hasTable('tours')) {
            $existing = DB::table('tours')->whereNotNull('destination_id')->get(['id', 'destination_id']);
            $now = now();
            foreach ($existing as $row) {
                DB::table('destination_tour')->insertOrIgnore([
                    'tour_id' => $row->id,
                    'destination_id' => $row->destination_id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // 2. Tour Inquiries table
        Schema::create('tour_inquiries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained('tours')->cascadeOnDelete();
            $table->string('name', 160);
            $table->string('email', 180);
            $table->string('phone', 50);
            $table->date('travel_date')->nullable();
            $table->unsignedSmallInteger('travellers')->nullable();
            $table->string('contact_method', 20)->default('whatsapp');
            $table->text('message')->nullable();
            $table->boolean('consent')->default(false);
            $table->string('status', 20)->default('new')->index();
            $table->text('admin_notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->index(['tour_id', 'status']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tour_inquiries');
        Schema::dropIfExists('destination_tour');
    }
};
