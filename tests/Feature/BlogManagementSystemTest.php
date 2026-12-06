<?php

namespace Tests\Feature;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use App\Models\User;
use Database\Seeders\BlogSeeder;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BlogManagementSystemTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;
    private User $blogAdmin;
    private User $tourOnlyAdmin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(PermissionSeeder::class);

        $this->superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'super@senukatours.test',
            'password' => Hash::make('Password123!'),
            'role' => 'super_admin',
            'status' => 'active',
        ]);

        $this->blogAdmin = User::create([
            'name' => 'Blog Editor',
            'email' => 'blog@senukatours.test',
            'password' => Hash::make('Password123!'),
            'role' => 'admin',
            'status' => 'active',
        ]);
        $this->blogAdmin->syncPermissionSlugs(['manage_blog']);

        $this->tourOnlyAdmin = User::create([
            'name' => 'Tour Editor',
            'email' => 'tours@senukatours.test',
            'password' => Hash::make('Password123!'),
            'role' => 'admin',
            'status' => 'active',
        ]);
        $this->tourOnlyAdmin->syncPermissionSlugs(['manage_tours']);
    }

    private function createCategory(string $name = 'Adventure', string $slug = 'adventure'): BlogCategory
    {
        return BlogCategory::create([
            'name' => $name,
            'slug' => $slug,
            'description' => "{$name} travel articles",
            'status' => 'active',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | 1. Admin Permissions & Access Control
    |--------------------------------------------------------------------------
    */

    public function test_unauthenticated_users_cannot_access_blog_admin_routes(): void
    {
        $this->get(route('admin.blog.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.blog.create'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.blog.store'), [])->assertRedirect(route('admin.login'));
        $this->get(route('admin.blog.categories.index'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_without_manage_blog_permission_is_forbidden_from_all_blog_admin_routes(): void
    {
        $category = $this->createCategory();
        $post = BlogPost::create([
            'category_id' => $category->id,
            'author_id' => $this->superAdmin->id,
            'title' => 'Protected Post',
            'slug' => 'protected-post',
            'excerpt' => 'Short summary',
            'content' => '<p>Protected body</p>',
            'status' => 'draft',
        ]);

        $this->actingAs($this->tourOnlyAdmin);

        $this->get(route('admin.blog.index'))->assertStatus(403);
        $this->get(route('admin.blog.create'))->assertStatus(403);
        $this->post(route('admin.blog.store'), ['title' => 'Hack'])->assertStatus(403);
        $this->get(route('admin.blog.edit', $post))->assertStatus(403);
        $this->put(route('admin.blog.update', $post), ['title' => 'Hack'])->assertStatus(403);
        $this->delete(route('admin.blog.destroy', $post))->assertStatus(403);
        $this->get(route('admin.blog.preview', $post))->assertStatus(403);
        $this->get(route('admin.blog.categories.index'))->assertStatus(403);
    }

    public function test_super_admin_and_blog_admin_can_access_blog_dashboard(): void
    {
        $this->actingAs($this->superAdmin)
            ->get(route('admin.blog.index'))
            ->assertStatus(200)
            ->assertSee('Blog Articles');

        $this->actingAs($this->blogAdmin)
            ->get(route('admin.blog.index'))
            ->assertStatus(200)
            ->assertSee('Blog Articles');
    }

    /*
    |--------------------------------------------------------------------------
    | 2. Blog CRUD, Slugs, Rich Text Sanitization, Images & Preview
    |--------------------------------------------------------------------------
    */

    public function test_blog_admin_can_create_draft_and_publish_post_with_auto_slug_and_xss_sanitization(): void
    {
        $category = $this->createCategory();
        $this->actingAs($this->blogAdmin);

        // Save as draft first
        $response = $this->post(route('admin.blog.store'), [
            'title' => 'Exploring the Hidden Beauty of Sri Lanka',
            'slug' => '',
            'excerpt' => 'A scenic journey across hill country and ancient cities.',
            'content' => '<h2>Misty Mountains</h2><p>Safe paragraph.</p><script>alert("xss")</script><p onclick="evil()">Clean me</p>',
            'category_id' => $category->id,
            'status' => 'draft',
            'seo_title' => 'Hidden Beauty of Sri Lanka SEO',
            'meta_description' => 'Custom meta description for SEO testing.',
        ]);

        $post = BlogPost::where('slug', 'exploring-the-hidden-beauty-of-sri-lanka')->first();
        $this->assertNotNull($post);
        $response->assertRedirect(route('admin.blog.edit', $post));

        $this->assertEquals('draft', $post->status);
        $this->assertStringContainsString('<h2>Misty Mountains</h2>', $post->content);
        $this->assertStringNotContainsString('<script>', $post->content);
        $this->assertStringNotContainsString('onclick', $post->content);

        // Publish via update
        $updateResponse = $this->put(route('admin.blog.update', $post), [
            'title' => 'Exploring the Hidden Beauty of Sri Lanka Updated',
            'slug' => 'exploring-the-hidden-beauty-of-sri-lanka',
            'excerpt' => 'Updated excerpt text.',
            'content' => '<h2>Updated Heading</h2><p>Updated travel story.</p>',
            'category_id' => $category->id,
            'status' => 'published',
            'seo_title' => 'Updated SEO Title',
            'meta_description' => 'Updated Meta Description',
        ]);

        $updateResponse->assertRedirect(route('admin.blog.edit', $post));
        $post->refresh();
        $this->assertEquals('published', $post->status);
        $this->assertNotNull($post->published_at);
        $this->assertEquals('Exploring the Hidden Beauty of Sri Lanka Updated', $post->title);
    }

    public function test_featured_image_upload_replacement_and_deletion_cleanup(): void
    {
        Storage::fake('public');
        $category = $this->createCategory();
        $this->actingAs($this->superAdmin);

        $firstImage = UploadedFile::fake()->image('kandy-cover.jpg', 800, 500);

        $this->post(route('admin.blog.store'), [
            'title' => 'Kandy Visual Story',
            'excerpt' => 'Visual guide to Kandy.',
            'content' => '<p>Detailed Kandy travel guide content.</p>',
            'category_id' => $category->id,
            'status' => 'published',
            'featured_image' => $firstImage,
        ]);

        $post = BlogPost::where('slug', 'kandy-visual-story')->firstOrFail();
        $firstPath = $post->featured_image;
        $this->assertNotNull($firstPath);
        Storage::disk('public')->assertExists($firstPath);

        // Public media delivery works
        $this->get($post->featured_image_url)->assertStatus(200);

        // Replace featured image -> old file must be cleaned up
        $secondImage = UploadedFile::fake()->image('kandy-new.png', 900, 600);
        $this->put(route('admin.blog.update', $post), [
            'title' => 'Kandy Visual Story',
            'slug' => 'kandy-visual-story',
            'excerpt' => 'Visual guide to Kandy.',
            'content' => '<p>Detailed Kandy travel guide content.</p>',
            'category_id' => $category->id,
            'status' => 'published',
            'featured_image' => $secondImage,
        ]);

        $post->refresh();
        $secondPath = $post->featured_image;
        $this->assertNotEquals($firstPath, $secondPath);
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($secondPath);

        // Delete post -> current uploaded image is cleaned up
        $this->delete(route('admin.blog.destroy', $post))
            ->assertRedirect(route('admin.blog.index'));

        $this->assertSoftDeleted('blog_posts', ['id' => $post->id]);
        Storage::disk('public')->assertMissing($secondPath);
    }

    public function test_slug_uniqueness_and_required_field_validation(): void
    {
        $category = $this->createCategory();
        $this->actingAs($this->superAdmin);

        // Missing required fields
        $this->post(route('admin.blog.store'), [
            'title' => '',
            'excerpt' => '',
            'content' => '',
            'category_id' => '',
            'status' => 'draft',
        ])->assertSessionHasErrors(['title', 'excerpt', 'content', 'category_id']);

        // Create initial post
        BlogPost::create([
            'category_id' => $category->id,
            'author_id' => $this->superAdmin->id,
            'title' => 'Sigiriya Fortress Guide',
            'slug' => 'sigiriya-fortress-guide',
            'excerpt' => 'Climb Lion Rock.',
            'content' => '<p>Ancient sky palace.</p>',
            'status' => 'published',
            'published_at' => now(),
        ]);

        // Submitting duplicate manual slug fails validation
        $this->post(route('admin.blog.store'), [
            'title' => 'Another Sigiriya Article',
            'slug' => 'sigiriya-fortress-guide',
            'excerpt' => 'Duplicate slug attempt.',
            'content' => '<p>Body text.</p>',
            'category_id' => $category->id,
            'status' => 'draft',
        ])->assertSessionHasErrors(['slug']);

        // Submitting blank slug with identical title auto-generates collision-free suffix
        $this->post(route('admin.blog.store'), [
            'title' => 'Sigiriya Fortress Guide',
            'slug' => '',
            'excerpt' => 'Auto-incremented slug.',
            'content' => '<p>Body text.</p>',
            'category_id' => $category->id,
            'status' => 'draft',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('blog_posts', ['slug' => 'sigiriya-fortress-guide-2']);
    }

    public function test_category_management_and_safe_deletion_reassignment(): void
    {
        $this->actingAs($this->blogAdmin);

        // Create two categories
        $this->post(route('admin.blog.categories.store'), [
            'name' => 'Heritage Sites',
            'slug' => '',
            'description' => 'Ancient monuments',
            'status' => 'active',
        ])->assertRedirect(route('admin.blog.categories.index'));

        $cat1 = BlogCategory::where('slug', 'heritage-sites')->firstOrFail();
        $cat2 = $this->createCategory('Nature Trails', 'nature-trails');

        $post = BlogPost::create([
            'category_id' => $cat1->id,
            'author_id' => $this->blogAdmin->id,
            'title' => 'Polonnaruwa Ruins',
            'slug' => 'polonnaruwa-ruins',
            'excerpt' => 'Cycling ancient ruins.',
            'content' => '<p>Detailed ruins guide.</p>',
            'status' => 'published',
            'published_at' => now(),
        ]);

        // Deleting cat1 without reassignment is blocked
        $this->delete(route('admin.blog.categories.destroy', $cat1))
            ->assertSessionHasErrors('error');
        $this->assertDatabaseHas('blog_categories', ['id' => $cat1->id]);

        // Deleting cat1 WITH reassignment safely moves the post to cat2
        $this->delete(route('admin.blog.categories.destroy', $cat1), [
            'reassign_category_id' => $cat2->id,
        ])->assertRedirect(route('admin.blog.categories.index'));

        $this->assertDatabaseMissing('blog_categories', ['id' => $cat1->id]);
        $this->assertEquals($cat2->id, $post->fresh()->category_id);
    }

    public function test_draft_post_preview_works_for_authorized_admin_without_publishing(): void
    {
        $category = $this->createCategory();
        $draft = BlogPost::create([
            'category_id' => $category->id,
            'author_id' => $this->blogAdmin->id,
            'title' => 'Secret Draft Itinerary',
            'slug' => 'secret-draft-itinerary',
            'excerpt' => 'Unpublished draft excerpt.',
            'content' => '<p>Unpublished travel itinerary body.</p>',
            'status' => 'draft',
        ]);

        // Public visitor gets 404
        $this->get(route('blog.show', $draft->slug))->assertStatus(404);

        // Authorized blog admin can preview on public layout
        $this->actingAs($this->blogAdmin)
            ->get(route('admin.blog.preview', $draft))
            ->assertStatus(200)
            ->assertSee('Administrator Preview Mode')
            ->assertSee('Secret Draft Itinerary')
            ->assertSee('Unpublished travel itinerary body.');

        // Post remains a draft
        $this->assertEquals('draft', $draft->fresh()->status);
    }

    /*
    |--------------------------------------------------------------------------
    | 3. Public Blog Archive, Category Filter, Search, Pagination, Single & SEO
    |--------------------------------------------------------------------------
    */

    public function test_public_archive_hides_drafts_and_future_scheduled_posts(): void
    {
        $category = $this->createCategory();

        $published = BlogPost::create([
            'category_id' => $category->id,
            'author_id' => $this->superAdmin->id,
            'title' => 'Live Published Guide',
            'slug' => 'live-published-guide',
            'excerpt' => 'Visible to everyone.',
            'content' => '<p>Public content.</p>',
            'status' => 'published',
            'published_at' => now()->subHour(),
        ]);

        $draft = BlogPost::create([
            'category_id' => $category->id,
            'author_id' => $this->superAdmin->id,
            'title' => 'Hidden Draft Guide',
            'slug' => 'hidden-draft-guide',
            'excerpt' => 'Private draft.',
            'content' => '<p>Draft content.</p>',
            'status' => 'draft',
        ]);

        $futureScheduled = BlogPost::create([
            'category_id' => $category->id,
            'author_id' => $this->superAdmin->id,
            'title' => 'Future Scheduled Guide',
            'slug' => 'future-scheduled-guide',
            'excerpt' => 'Not live yet.',
            'content' => '<p>Scheduled content.</p>',
            'status' => 'scheduled',
            'published_at' => now()->addDays(3),
        ]);

        $this->get(route('blog.index'))
            ->assertStatus(200)
            ->assertSee($published->title)
            ->assertDontSee($draft->title)
            ->assertDontSee($futureScheduled->title);

        $this->get(route('blog.show', $futureScheduled->slug))->assertStatus(404);
        $this->get(route('blog.show', 'non-existent-article-slug'))->assertStatus(404);
    }

    public function test_sample_seeder_creates_6_categories_and_12_published_posts_idempotently_and_public_features_work(): void
    {
        // Run BlogSeeder twice to verify idempotency
        $this->seed(BlogSeeder::class);
        $this->seed(BlogSeeder::class);

        $this->assertEquals(6, BlogCategory::count());
        $this->assertEquals(12, BlogPost::count());
        $this->assertEquals(12, BlogPost::published()->count());

        $expectedCategories = [
            'art-and-culture' => 'Art and culture',
            'adventure' => 'Adventure',
            'nature' => 'Nature',
            'beach-trips' => 'Beach Trips',
            'food-travel' => 'Food & Travel',
            'travel-tips' => 'Travel Tips',
        ];

        foreach ($expectedCategories as $slug => $name) {
            $category = BlogCategory::where('slug', $slug)->first();
            $this->assertNotNull($category, "Category {$slug} should exist");
            $this->assertEquals($name, $category->name);
            $this->assertEquals(2, $category->publishedPosts()->count(), "Category {$slug} should have exactly 2 published posts");
        }

        // Verify every seeded post featured image exists in public/assets
        foreach (BlogPost::all() as $seededPost) {
            $this->assertNotEmpty($seededPost->featured_image);
            $this->assertFileExists(public_path($seededPost->featured_image));
        }

        // Pagination on /blog (6 per page -> page 1 and page 2)
        $this->get(route('blog.index'))
            ->assertStatus(200)
            ->assertSee('Art and culture')
            ->assertSee('Food &amp; Travel', false);

        $this->get(route('blog.index', ['page' => 2]))
            ->assertStatus(200);

        // Category filtering (/blog/category/adventure)
        $this->get(route('blog.category', 'adventure'))
            ->assertStatus(200)
            ->assertSee('Hiking Ella Rock: A Complete Travel Guide')
            ->assertSee('Adventure Awaits in the Knuckles Mountain Range')
            ->assertDontSee('Exploring the Wildlife of Yala National Park');

        // Search functionality (/blog?search=Sinharaja)
        $this->get(route('blog.index', ['search' => 'Sinharaja']))
            ->assertStatus(200)
            ->assertSee('Discovering the Beauty of Sinharaja Rainforest')
            ->assertDontSee('Hiking Ella Rock: A Complete Travel Guide');

        // Single post page, related posts, recent posts, and SEO metadata
        $kandyPost = BlogPost::where('slug', 'exploring-the-cultural-heritage-of-kandy')->firstOrFail();
        $singleResponse = $this->get(route('blog.show', $kandyPost->slug));

        $singleResponse->assertStatus(200)
            ->assertSee($kandyPost->title)
            ->assertSee('Discovering Sri Lanka&#039;s Ancient Temples and Traditions', false) // Related post in same category
            ->assertSee('Latest Posts')
            ->assertSee('Related Travel Articles')
            ->assertSee('<title>' . e($kandyPost->effective_seo_title) . '</title>', false)
            ->assertSee('<meta name="description" content="' . e($kandyPost->effective_meta_description) . '">', false)
            ->assertSee('<link rel="canonical" href="' . e($kandyPost->effective_canonical_url) . '">', false)
            ->assertSee('<meta property="og:type" content="article">', false);
    }

    public function test_tag_management_crud_permissions_and_post_tagging_and_public_tag_archive(): void
    {
        $category = $this->createCategory();

        // Tour-only admin cannot access tag management
        $this->actingAs($this->tourOnlyAdmin)
            ->get(route('admin.blog.tags.index'))
            ->assertStatus(403);

        // Blog admin can create, update, and validate tags
        $this->actingAs($this->blogAdmin);

        $this->post(route('admin.blog.tags.store'), [
            'name' => 'Tea Plantations',
            'slug' => '',
            'description' => 'Scenic tea estates',
            'status' => 'active',
        ])->assertRedirect(route('admin.blog.tags.index'));

        $tag = BlogTag::where('slug', 'tea-plantations')->firstOrFail();

        // Duplicate tag name rejected
        $this->post(route('admin.blog.tags.store'), [
            'name' => 'Tea Plantations',
            'status' => 'active',
        ])->assertSessionHasErrors(['name']);

        // Create a post attaching existing tag ID + inline comma-separated new tag
        $this->post(route('admin.blog.store'), [
            'title' => 'Nuwara Eliya Tea Trail',
            'excerpt' => 'Explore misty highland estates.',
            'content' => '<p>A guide to Sri Lanka tea country.</p>',
            'category_id' => $category->id,
            'status' => 'published',
            'tags' => [$tag->id],
            'new_tags' => 'Scenic Trains, Highland Escapes',
        ])->assertSessionHasNoErrors();

        $post = BlogPost::where('slug', 'nuwara-eliya-tea-trail')->firstOrFail();
        $this->assertEquals(3, $post->tags()->count());
        $this->assertDatabaseHas('blog_tags', ['slug' => 'scenic-trains']);
        $this->assertDatabaseHas('blog_tags', ['slug' => 'highland-escapes']);

        // Public tag archive filters posts by tag and shows links on single post
        $this->get(route('blog.tag', 'scenic-trains'))
            ->assertStatus(200)
            ->assertSee('Nuwara Eliya Tea Trail');

        $this->get(route('blog.show', $post->slug))
            ->assertStatus(200)
            ->assertSee('#Tea Plantations')
            ->assertSee('#Scenic Trains');

        // Unknown tag returns 404
        $this->get(route('blog.tag', 'does-not-exist'))->assertStatus(404);

        // Deleting a tag detaches it without deleting the post
        $this->delete(route('admin.blog.tags.destroy', $tag))
            ->assertRedirect(route('admin.blog.tags.index'));

        $this->assertDatabaseMissing('blog_tags', ['id' => $tag->id]);
        $this->assertDatabaseHas('blog_posts', ['id' => $post->id, 'deleted_at' => null]);
        $this->assertEquals(2, $post->fresh()->tags()->count());
    }
}
