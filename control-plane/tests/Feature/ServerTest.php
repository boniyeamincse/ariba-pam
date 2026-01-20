<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class ServerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Setup permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        Permission::create(['name' => 'view servers']);
        Permission::create(['name' => 'create servers']);
        $role = Role::create(['name' => 'admin']);
        $role->givePermissionTo(['view servers', 'create servers']);
    }

    public function test_can_create_server()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');

        $response = $this->actingAs($user)->postJson('/api/servers', [
            'hostname' => 'test-server',
            'ip_address' => '192.168.1.100',
            'os_type' => 'linux',
            'protocol' => 'ssh',
            'port' => 22,
            'description' => 'Test Server',
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('servers', ['hostname' => 'test-server']);
    }

    public function test_can_list_servers()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');

        $this->actingAs($user)->postJson('/api/servers', [
            'hostname' => 'server-1',
            'ip_address' => '10.0.0.1',
            'os_type' => 'linux',
        ]);

        $response = $this->actingAs($user)->getJson('/api/servers');

        $response->assertStatus(200)
            ->assertJsonFragment(['hostname' => 'server-1']);
    }
}
