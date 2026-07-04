<?php

namespace Tests\Feature;

use App\Models\Diario;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class DiarioTest extends TestCase
{
    use RefreshDatabase;

    private function datosDiario(array $overrides = []): array
    {
        return array_merge([
            'alimento_id' => '52772',
            'nombre' => 'Pollo asado',
            'marca' => null,
            'imagen' => null,
            'cantidad' => 150,
            'calorias' => 250,
            'proteinas' => 30,
            'carbohidratos' => 0,
            'grasas' => 10,
            'tipo_comida' => 'comida',
            'fecha' => '2026-07-04',
        ], $overrides);
    }

    public function test_un_invitado_no_puede_acceder_al_diario(): void
    {
        $this->getJson('/api/diario/2026-07-04')->assertStatus(401);
    }

    public function test_un_usuario_autenticado_puede_guardar_un_registro(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->postJson('/api/diario', $this->datosDiario());

        $response->assertStatus(201);
        $this->assertDatabaseHas('diarios', ['nombre' => 'Pollo asado']);
    }

    public function test_un_usuario_solo_ve_sus_propios_registros(): void
    {
        $usuario = User::factory()->create();
        $otroUsuario = User::factory()->create();

        Diario::create(array_merge($this->datosDiario(), ['user_id' => $usuario->id]));
        Diario::create(array_merge($this->datosDiario(), ['user_id' => $otroUsuario->id]));

        Sanctum::actingAs($usuario);

        $response = $this->getJson('/api/diario/2026-07-04');

        $response->assertStatus(200)->assertJsonCount(1);
    }

    public function test_un_usuario_no_puede_modificar_el_registro_de_otro(): void
    {
        $usuario = User::factory()->create();
        $otroUsuario = User::factory()->create();
        $registroAjeno = Diario::create(array_merge($this->datosDiario(), ['user_id' => $otroUsuario->id]));

        Sanctum::actingAs($usuario);

        $response = $this->putJson("/api/diario/{$registroAjeno->id}", [
            'cantidad' => 999,
            'calorias' => 999,
            'proteinas' => 999,
            'carbohidratos' => 999,
            'grasas' => 999,
        ]);

        $response->assertStatus(404);
    }

    public function test_un_usuario_no_puede_borrar_el_registro_de_otro(): void
    {
        $usuario = User::factory()->create();
        $otroUsuario = User::factory()->create();
        $registroAjeno = Diario::create(array_merge($this->datosDiario(), ['user_id' => $otroUsuario->id]));

        Sanctum::actingAs($usuario);

        $response = $this->deleteJson("/api/diario/{$registroAjeno->id}");

        $response->assertStatus(404);
        $this->assertDatabaseHas('diarios', ['id' => $registroAjeno->id]);
    }
}
