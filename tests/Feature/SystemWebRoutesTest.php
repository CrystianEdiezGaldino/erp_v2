<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SystemWebRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_load_system_module_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $this->get('/system/roles')->assertOk();
        $this->get('/system/roles/create')->assertOk();
        $this->get('/system/settings')->assertOk();
        $this->get('/system/users')->assertOk();
    }
}
