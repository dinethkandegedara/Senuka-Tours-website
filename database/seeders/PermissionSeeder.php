<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            [
                'name' => 'Blog Management',
                'slug' => 'manage_blog',
                'description' => 'Can view, create, edit, and delete blog articles.',
            ],
            [
                'name' => 'Tour Management',
                'slug' => 'manage_tours',
                'description' => 'Can view, create, edit, and delete tours and destinations.',
            ],
            [
                'name' => 'Tour Inquiry Management',
                'slug' => 'manage_inquiries',
                'description' => 'Can view and manage customer tour inquiries, statuses, and internal notes.',
            ],
            [
                'name' => 'Testimonial Management',
                'slug' => 'manage_testimonials',
                'description' => 'Can manage client reviews and testimonials.',
            ],
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(
                ['slug' => $perm['slug']],
                [
                    'name' => $perm['name'],
                    'description' => $perm['description'],
                ]
            );
        }
    }
}
