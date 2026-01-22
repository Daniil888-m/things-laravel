<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Place;
use App\Models\Thing;
use App\Models\Using;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // users
        $owner = User::firstOrCreate(
            ['email' => 'owner@test.com'],
            ['name' => 'Owner', 'password' => Hash::make('password')]
        );

        $user1 = User::firstOrCreate(
            ['email' => 'user1@test.com'],
            ['name' => 'User 1', 'password' => Hash::make('password')]
        );

        $user2 = User::firstOrCreate(
            ['email' => 'user2@test.com'],
            ['name' => 'User 2', 'password' => Hash::make('password')]
        );

        // places
        $garage = Place::firstOrCreate(
            ['name' => 'Garage'],
            ['description' => 'Tools + storage', 'repair' => false, 'work' => false]
        );

        $service = Place::firstOrCreate(
            ['name' => 'Service'],
            ['description' => 'Repair / wash', 'repair' => true, 'work' => true]
        );

        // things (owner)
        $drill = Thing::firstOrCreate(
            ['name' => 'Drill', 'master' => $owner->id],
            ['description' => 'Bosch drill', 'wrnt' => now()->addYear()->toDateString()]
        );

        $bike = Thing::firstOrCreate(
            ['name' => 'Bike', 'master' => $owner->id],
            ['description' => 'Mountain bike', 'wrnt' => null]
        );

        // usings (give)
        Using::firstOrCreate(
            ['thing_id' => $drill->id, 'place_id' => $garage->id, 'user_id' => $user1->id],
            ['amount' => 1]
        );

        Using::firstOrCreate(
            ['thing_id' => $bike->id, 'place_id' => $service->id, 'user_id' => $user2->id],
            ['amount' => 1]
        );
    }
}
