<?php

namespace Tests\Feature;

use App\Models\Animal;
use App\Models\Category;
use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FieldOfficerAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected $category;
    protected $location;

    protected function setUp(): void
    {
        parent::setUp();
        $this->category = Category::create(['name' => 'Cow', 'slug' => 'cow', 'is_active' => true]);
        $this->location = Location::create(['union_name' => 'Dumuria', 'ward' => '1']);
    }

    public function test_survey_officer_only_sees_own_listings_in_dashboard()
    {
        $surveyOfficer = User::create([
            'name' => 'Survey Officer',
            'email' => 'officer@test.com',
            'password' => bcrypt('password'),
            'role' => 'survey_officer',
            'is_active' => true,
        ]);

        $otherUser = User::create([
            'name' => 'Other User',
            'email' => 'other@test.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'is_active' => true,
        ]);

        Animal::create([
            'user_id' => $surveyOfficer->id,
            'category_id' => $this->category->id,
            'title' => 'Officer Animal',
            'price' => 1000,
            'status' => 'approved',
            'phone' => '123',
        ]);

        Animal::create([
            'user_id' => $otherUser->id,
            'category_id' => $this->category->id,
            'title' => 'Other Animal',
            'price' => 2000,
            'status' => 'approved',
            'phone' => '456',
        ]);

        $response = $this->actingAs($surveyOfficer)->get(route('dashboard.animals.index'));

        $response->assertStatus(200);
        $response->assertSee('Officer Animal');
        $response->assertDontSee('Other Animal');
        $response->assertSee('My Listings');
    }

    public function test_regular_user_only_sees_own_listings_in_dashboard()
    {
        $user = User::create([
            'name' => 'Regular User',
            'email' => 'user@test.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'is_active' => true,
        ]);

        $otherUser = User::create([
            'name' => 'Other User',
            'email' => 'other@test.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'is_active' => true,
        ]);

        Animal::create([
            'user_id' => $user->id,
            'category_id' => $this->category->id,
            'title' => 'My Animal',
            'price' => 1000,
            'status' => 'approved',
            'phone' => '123',
        ]);

        Animal::create([
            'user_id' => $otherUser->id,
            'category_id' => $this->category->id,
            'title' => 'Other Animal',
            'price' => 2000,
            'status' => 'approved',
            'phone' => '456',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard.animals.index'));

        $response->assertStatus(200);
        $response->assertSee('My Animal');
        $response->assertDontSee('Other Animal');
        $response->assertSee('My Listings');
    }

    public function test_field_officer_cannot_edit_others_listing()
    {
        $fieldOfficer = User::create([
            'name' => 'Field Officer',
            'email' => 'officer@test.com',
            'password' => bcrypt('password'),
            'role' => 'field_officer',
            'is_active' => true,
        ]);

        $otherUser = User::create([
            'name' => 'Other User',
            'email' => 'other@test.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'is_active' => true,
        ]);

        $animal = Animal::create([
            'user_id' => $otherUser->id,
            'category_id' => $this->category->id,
            'title' => 'Other Animal',
            'price' => 2000,
            'status' => 'approved',
            'phone' => '456',
        ]);

        $response = $this->actingAs($fieldOfficer)->get(route('dashboard.animals.edit', $animal));
        $response->assertStatus(403);

        $response = $this->actingAs($fieldOfficer)->put(route('dashboard.animals.update', $animal), [
            'title' => 'Hacked',
        ]);
        $response->assertStatus(403);
    }

    public function test_field_officer_can_edit_own_listing()
    {
        $fieldOfficer = User::create([
            'name' => 'Field Officer',
            'email' => 'officer@test.com',
            'password' => bcrypt('password'),
            'role' => 'field_officer',
            'is_active' => true,
        ]);

        $animal = Animal::create([
            'user_id' => $fieldOfficer->id,
            'category_id' => $this->category->id,
            'title' => 'My Animal',
            'price' => 1000,
            'status' => 'approved',
            'phone' => '123',
        ]);

        $response = $this->actingAs($fieldOfficer)->get(route('dashboard.animals.edit', $animal));
        $response->assertStatus(200);
    }

    public function test_field_officer_can_view_any_listing_details()
    {
        $fieldOfficer = User::create([
            'name' => 'Field Officer',
            'email' => 'officer@test.com',
            'password' => bcrypt('password'),
            'role' => 'field_officer',
            'is_active' => true,
        ]);

        $otherUser = User::create([
            'name' => 'Other User',
            'email' => 'other@test.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'is_active' => true,
        ]);

        $animal = Animal::create([
            'user_id' => $otherUser->id,
            'category_id' => $this->category->id,
            'title' => 'Pending Animal',
            'price' => 2000,
            'status' => 'pending',
            'phone' => '456',
        ]);

        // Regular show route usually aborts if not approved
        $response = $this->actingAs($fieldOfficer)->get(route('animals.show', $animal));
        $response->assertStatus(200);
        $response->assertSee('Pending Animal');
    }

    public function test_admin_can_edit_anything()
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $otherUser = User::create([
            'name' => 'Other User',
            'email' => 'other@test.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'is_active' => true,
        ]);

        $animal = Animal::create([
            'user_id' => $otherUser->id,
            'category_id' => $this->category->id,
            'title' => 'Other Animal',
            'price' => 2000,
            'status' => 'approved',
            'phone' => '456',
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard.animals.edit', $animal));
        $response->assertStatus(200);
    }
}
