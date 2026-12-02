<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Block;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlockPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_not_allowed_cant_create_block(): void
    {
        $user = User::factory()->create(['role' => Role::User]);

        $this->actingAs($user)
            ->post(route('blocks.store'), ['name' => 'X', 'status' => 'active'])
            ->assertForbidden();
    }

    public function test_user_allowed_can_create_block(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin]);

        $this->actingAs($admin)
            ->post(route('blocks.store'), ['name' => 'X', 'status' => 'active'])
            ->assertRedirect(route('blocks.index'));

        $this->assertDatabaseHas('block', ['name' => 'X']);
    }

    public function test_user_not_allowed_cant_update_block(): void
    {
        $block = Block::factory()->create();

        $this->actingAs(User::factory()->create())
            ->put(route('blocks.update', $block), ['name' => 'Outro', 'status' => 'active'])
            ->assertForbidden();

        $this->assertDatabaseMissing('block', ['name' => 'Outro']);
    }

    public function test_user_not_allowed_cant_update_toggle_status(): void
    {
        $block = Block::factory()->create();

        $this->actingAs(User::factory()->create())
            ->patch(route('blocks.toggle-status', $block))
            ->assertForbidden();

        $this->assertDatabaseHas('block', ['id' => $block->id, 'status' => 'active']);
    }

    public function test_user_not_allowed_cant_delete_block(): void
    {
        $block = Block::factory()->create();

        $this->actingAs(User::factory()->create())
            ->delete(route('blocks.destroy', $block))
            ->assertForbidden();

        $this->assertModelExists($block);
    }
}
