<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        $now = now();
        DB::table('site_settings')->insert([
            [
                'key' => 'whatsapp_enabled',
                'value' => '1',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'whatsapp_phone',
                'value' => '+94 77 123 4567',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'whatsapp_message',
                'value' => 'Hello Senuka Tours! I would like to inquire about a Sri Lanka tour package.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'whatsapp_label',
                'value' => 'Chat on WhatsApp',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
