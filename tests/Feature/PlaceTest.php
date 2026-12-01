<?php

namespace Tests\Feature;

use App\Models\Block;
use App\Models\Place;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PlaceTest extends TestCase
{
    use RefreshDatabase;

    private function asAdmin(): static
    {
        return $this->actingAs(User::factory()->admin()->create());
    }

    public function test_create_place(): void
    {
        $this->asAdmin();

        $block = Block::factory()->create();

        $response = $this->post(route('place.store'), [
            'block_id' => $block->id,
            'name' => 'Laboratório 1',
            'type' => 'laboratório',
            'description' => 'Laboratório de informática',
            'capacity' => 30,
            'is_reservable' => 1,
            'is_active' => 1,
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('place.index'));

        $this->assertDatabaseHas('place', [
            'block_id' => $block->id,
            'name' => 'Laboratório 1',
            'type' => 'laboratório',
            'description' => 'Laboratório de informática',
            'capacity' => 30,
            'is_reservable' => 1,
            'is_active' => 1,
        ]);
    }

    public function teste_create_sub_place(): void
    {
        $this->asAdmin();

        $place = Place::factory()->create();

        $response = $this->post(route('place.store'), [
            'parent_id' => $place->id,
            'block_id' => $place->block_id,
            'name' => 'mesa 1',
            'type' => 'subambiente',
            'description' => 'mesa Laboratório de informática',
            'capacity' => 1,
            'is_reservable' => 1,
            'is_active' => 1,
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('place.index'));

        $this->assertDatabaseHas('place', [
            'parent_id' => $place->id,
            'block_id' => $place->block_id,
            'name' => 'mesa 1',
            'type' => 'subambiente',
            'description' => 'mesa Laboratório de informática',
            'capacity' => 1,
            'is_reservable' => 1,
            'is_active' => 1,
        ]);
    }

    public function test_validate_place_create(): void
    {
        $this->asAdmin();

        $response = $this->post(route('place.store'), [
            'block_id' => '',
            'name' => '',
            'type' => '',
            'description' => 'Laboratório de informática',
            'capacity' => 30,
            'is_reservable' => 1,
            'is_active' => 1,
        ]);

        $response->assertSessionHasErrors(['name', 'block_id', 'type']);
    }

    public function test_upload_images(): void
    {
        Storage::fake('public');
        $this->asAdmin();

        $block = Block::factory()->create();

        $response = $this->post(route('place.store'), [
            'block_id' => $block->id,
            'name' => 'Laboratório 2',
            'type' => 'laboratório',
            'capacity' => 30,
            'photos' => [UploadedFile::fake()->image('sala1.jpg'), UploadedFile::fake()->image('sala2.jpg')],
        ]);

        $response->assertSessionHasNoErrors();

        $place = Place::first();
        $this->assertCount(2, $place->photos);

        foreach ($place->photos as $foto) {
            Storage::disk('public')->assertExists($foto->path);
        }

        $this->assertDatabaseHas('place_photo', ['original_name' => 'sala1.jpg']);
    }

    public function test_upload_six_images(): void
    {
        Storage::fake('public');
        $this->asAdmin();

        $block = Block::factory()->create();

        $response = $this->post(route('place.store'), [
            'block_id' => $block->id,
            'name' => 'Laboratório 2',
            'type' => 'laboratório',
            'capacity' => 30,
            'photos' => [
                UploadedFile::fake()->image('sala1.jpg'),
                UploadedFile::fake()->image('sala2.jpg'),
                UploadedFile::fake()->image('sala3.jpg'),
                UploadedFile::fake()->image('sala4.jpg'),
                UploadedFile::fake()->image('sala5.jpg'),
                UploadedFile::fake()->image('sala6.jpg'),
            ],
        ]);

        $response->assertSessionHasErrors('photos');
        $this->assertDatabaseCount('place', 0);
    }

    public function test_upload_extension_not_allowed(): void
    {
        Storage::fake('public');
        $this->asAdmin();

        $block = Block::factory()->create();

        $response = $this->post(route('place.store'), [
            'block_id' => $block->id,
            'name' => 'Laboratório 2',
            'type' => 'laboratório',
            'capacity' => 30,
            'photos' => [
                UploadedFile::fake()->create('documento.pdf', 100),
            ],
        ]);

        $response->assertSessionHasErrors('photos.0');
        $this->assertDatabaseCount('place', 0);
    }

    private function createPlaceWithPhotos(int $quantity): Place
    {
        $photos = [];
        for ($i = 1; $i <= $quantity; $i++) {
            $photos[] = UploadedFile::fake()->image("sala{$i}.jpg");
        }

        $this->post(route('place.store'), [
            'block_id' => Block::factory()->create()->id,
            'name' => 'Laboratório com fotos',
            'type' => 'laboratório',
            'photos' => $photos,
        ]);

        return Place::first();
    }

    public function test_delete_photo_and_record(): void
    {
        Storage::fake('public');
        $this->asAdmin();

        $photo = $this->createPlaceWithPhotos(1)->photos->first();
        Storage::disk('public')->assertExists($photo->path);

        $response = $this->delete(route('place-photos.destroy', $photo));

        $response->assertRedirect(route('place.index'));
        Storage::disk('public')->assertMissing($photo->path);
        $this->assertDatabaseMissing('place_photo', ['id' => $photo->id]);
    }

    public function test_delete_photo_keeps_other_photos(): void
    {
        Storage::fake('public');
        $this->asAdmin();

        $place = $this->createPlaceWithPhotos(2);
        [$deleted, $kept] = $place->photos;

        $this->delete(route('place-photos.destroy', $deleted));

        $this->assertCount(1, $place->fresh()->photos);
        Storage::disk('public')->assertExists($kept->path);
        $this->assertDatabaseHas('place_photo', ['id' => $kept->id]);
    }
}
