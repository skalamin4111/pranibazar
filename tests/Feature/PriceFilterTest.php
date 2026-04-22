<?php

namespace Tests\Feature;

use App\Models\Animal;
use App\Models\Category;
use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PriceFilterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create();
        $this->category = Category::create([
            'name' => 'Cow',
            'slug' => 'cow',
            'icon' => '🐄',
            'is_active' => true,
        ]);
        $this->location = Location::create([
            'union_name' => 'Dumuria',
            'ward' => '1',
        ]);
    }

    public function test_can_filter_by_min_price()
    {
        Animal::create([
            'user_id' => $this->user->id,
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'title' => 'Cheap Cow',
            'slug' => 'cheap-cow',
            'price' => 50000,
            'phone' => '01711223344',
            'status' => 'approved',
        ]);

        Animal::create([
            'user_id' => $this->user->id,
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'title' => 'Expensive Cow',
            'slug' => 'expensive-cow',
            'price' => 150000,
            'phone' => '01711223344',
            'status' => 'approved',
        ]);

        $response = $this->get(route('search', ['min_price' => 100000]));

        $response->assertStatus(200);
        $response->assertSee('Expensive Cow');
        $response->assertDontSee('Cheap Cow');
    }

    public function test_can_filter_by_max_price()
    {
        Animal::create([
            'user_id' => $this->user->id,
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'title' => 'Cheap Cow',
            'slug' => 'cheap-cow',
            'price' => 50000,
            'phone' => '01711223344',
            'status' => 'approved',
        ]);

        Animal::create([
            'user_id' => $this->user->id,
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'title' => 'Expensive Cow',
            'slug' => 'expensive-cow',
            'price' => 150000,
            'phone' => '01711223344',
            'status' => 'approved',
        ]);

        $response = $this->get(route('search', ['max_price' => 100000]));

        $response->assertStatus(200);
        $response->assertSee('Cheap Cow');
        $response->assertDontSee('Expensive Cow');
    }

    public function test_can_filter_by_price_range()
    {
        Animal::create([
            'user_id' => $this->user->id,
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'title' => 'Cheap Cow',
            'slug' => 'cheap-cow',
            'price' => 50000,
            'phone' => '01711223344',
            'status' => 'approved',
        ]);

        Animal::create([
            'user_id' => $this->user->id,
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'title' => 'Medium Cow',
            'slug' => 'medium-cow',
            'price' => 80000,
            'phone' => '01711223344',
            'status' => 'approved',
        ]);

        Animal::create([
            'user_id' => $this->user->id,
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'title' => 'Expensive Cow',
            'slug' => 'expensive-cow',
            'price' => 150000,
            'phone' => '01711223344',
            'status' => 'approved',
        ]);

        $response = $this->get(route('search', ['min_price' => 60000, 'max_price' => 100000]));

        $response->assertStatus(200);
        $response->assertSee('Medium Cow');
        $response->assertDontSee('Cheap Cow');
        $response->assertDontSee('Expensive Cow');
    }
}
