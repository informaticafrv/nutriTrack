<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_usuario_normal_no_puede_listar_usuarios(): void
    {
        Sanctum::actingAs(User::factory()->create(['is_admin' => false]));

        $this->getJson('/api/admin/usuarios')->assertStatus(403);
    }

    public function test_un_admin_puede_listar_usuarios(): void
    {
        Sanctum::actingAs(User::factory()->create(['is_admin' => true]));
        User::factory()->count(3)->create();

        $response = $this->getJson('/api/admin/usuarios');

        $response->assertStatus(200)->assertJsonPath('total', 4);
    }

    public function test_un_usuario_normal_no_puede_borrar_usuarios(): void
    {
        Sanctum::actingAs(User::factory()->create(['is_admin' => false]));
        $victima = User::factory()->create();

        $this->deleteJson("/api/admin/usuarios/{$victima->id}")->assertStatus(403);
        $this->assertDatabaseHas('users', ['id' => $victima->id]);
    }

    public function test_un_admin_puede_borrar_usuarios(): void
    {
        Sanctum::actingAs(User::factory()->create(['is_admin' => true]));
        $victima = User::factory()->create();

        $this->deleteJson("/api/admin/usuarios/{$victima->id}")->assertStatus(200);
        $this->assertDatabaseMissing('users', ['id' => $victima->id]);
    }
}
