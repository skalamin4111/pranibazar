<?php

namespace Database\Seeders;

use App\Models\Animal;
use App\Models\Category;
use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Seeder;

class TestAnimalSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@qurbaniposu.com')->first();
        $categories = Category::all();
        $locations = Location::all();

        $animals = [
            [
                'title' => 'Large Red Cow',
                'category_id' => $categories->where('slug', 'cow')->first()->id,
                'location_id' => $locations->first()->id,
                'price' => 120000,
                'weight_kg' => 450,
                'size' => 'Large',
                'body_color' => 'Red',
                'health_condition' => 'Excellent',
                'status' => 'approved',
                'phone' => '01700000001',
            ],
            [
                'title' => 'Medium Black Goat',
                'category_id' => $categories->where('slug', 'goat')->first()->id,
                'location_id' => $locations->skip(10)->first()->id,
                'price' => 25000,
                'weight_kg' => 45,
                'size' => 'Medium',
                'body_color' => 'Black',
                'health_condition' => 'Good',
                'status' => 'approved',
                'phone' => '01700000002',
            ],
            [
                'title' => 'Small White Sheep',
                'category_id' => $categories->where('slug', 'sheep')->first()->id,
                'location_id' => $locations->skip(20)->first()->id,
                'price' => 18000,
                'weight_kg' => 25,
                'size' => 'Small',
                'body_color' => 'White',
                'health_condition' => 'Fair',
                'status' => 'approved',
                'phone' => '01700000003',
            ],
            [
                'title' => 'Extra Large Brown Bull',
                'category_id' => $categories->where('slug', 'cow')->first()->id,
                'location_id' => $locations->skip(30)->first()->id,
                'price' => 250000,
                'weight_kg' => 800,
                'size' => 'Extra Large',
                'body_color' => 'Brown',
                'health_condition' => 'Excellent',
                'status' => 'approved',
                'phone' => '01700000004',
            ],
        ];

        foreach ($animals as $animalData) {
            $animalData['user_id'] = $admin->id;
            Animal::create($animalData);
        }
    }
}
