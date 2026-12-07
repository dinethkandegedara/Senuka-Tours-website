<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number', 40)->unique();
            $table->string('name', 160);
            $table->string('email', 180);
            $table->string('phone', 50);
            $table->string('subject', 120);
            $table->date('travel_date')->nullable();
            $table->unsignedSmallInteger('travellers')->nullable();
            $table->text('message');
            $table->boolean('consent')->default(false);
            $table->string('status', 30)->default('new');
            $table->text('admin_notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index('subject');
            $table->index('email');
        });

        if (Schema::hasTable('permissions')) {
            $exists = DB::table('permissions')->where('slug', 'manage_contact_inquiries')->exists();
            if (!$exists) {
                DB::table('permissions')->insert([
                    'name' => 'Contact Inquiries',
                    'slug' => 'manage_contact_inquiries',
                    'description' => 'View, filter, update status, and respond to website contact form enquiries.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_inquiries');

        if (Schema::hasTable('permissions')) {
            DB::table('permissions')->where('slug', 'manage_contact_inquiries')->delete();
        }
    }
};
