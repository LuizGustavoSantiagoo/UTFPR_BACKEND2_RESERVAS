<?php

namespace Tests\Feature;

use App\Models\Block;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlockTest extends TestCase
{
    use RefreshDatabase;

    private function asAdmin(): static
    {
        return $this->actingAs(User::factory()->admin()->create());
    }

    public function test_name_validate(): void
    {
        $this->asAdmin();

        $response = $this->post(route('blocks.store'), [
            'name' => '',
            'description' => 'teste',
            'status' => 'active',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_status_validate(): void
    {
        $this->asAdmin();

        $response = $this->post(route('blocks.store'), [
            'name' => 'teste',
            'description' => 'teste',
            'status' => '',
        ]);

        $response->assertSessionHasErrors('status');
    }

    public function test_toggle_status(): void
    {
        $this->asAdmin();
        $block = Block::factory()->create();

        $this->assertDatabaseHas('block', [
            'id' => $block->id,
            'status' => 'active',
        ]);
        $this->patch(route('blocks.toggle-status', $block));
        $this->assertDatabaseHas('block', [
            'id' => $block->id,
            'status' => 'inactive',
        ]);
    }

    public function test_create_block(): void
    {
        $this->asAdmin();
        $response = $this->post(route('blocks.store'),
            [
                'name' => 'block teste 1',
                'status' => 'inactive',
            ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('blocks.index'));

        $this->assertDatabaseHas('block', [
            'name' => 'block teste 1',
            'status' => 'inactive',
        ]);
    }

    public function test_delete_block(): void
    {
        $this->asAdmin();
        $block = Block::factory()->create();

        $this->delete(route('blocks.destroy', $block));
        $this->assertDatabaseMissing('block', [
            'id' => $block->id,
        ]);
    }
}
