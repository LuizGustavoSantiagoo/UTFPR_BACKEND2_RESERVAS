<?php

namespace Tests\Feature;

use App\Models\Place;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlacePolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_not_allowed_cant_create_place(): void
    {
        $place = Place::factory()->make();

        $this->actingAs(User::factory()->create())
            ->post(route('place.store'), $place->toArray())
            ->assertForbidden();
    }

    public function test_user_not_allowed_cant_update_place(): void
    {
        $place = Place::factory()->create();

        $this->actingAs(User::factory()->create())
            ->put(route('place.update', $place), ['name' => 'Outro nome'])
            ->assertForbidden();

        $this->assertDatabaseMissing('place', ['name' => 'Outro nome']);
    }

    public function test_user_not_allowed_cant_delete_photo(): void
    {
        $photo = Place::factory()->create()->photos()->create(['path' => 'place/x.jpg', 'original_name' => 'x.jpg']);

        $this->actingAs(User::factory()->create())
            ->delete(route('place-photos.destroy', $photo))
            ->assertForbidden();

        $this->assertModelExists($photo);
    }
}
