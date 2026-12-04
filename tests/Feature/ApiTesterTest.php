<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTesterTest extends TestCase
{
    use RefreshDatabase;

    public function test_jetstream_session_can_render_the_api_tester_and_call_protected_api(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/api-tester')
            ->assertOk()
            ->assertViewIs('api-tester');

        $this->actingAs($user)
            ->get('/api/user')
            ->assertOk()
            ->assertJsonPath('id', $user->id);
    }
}