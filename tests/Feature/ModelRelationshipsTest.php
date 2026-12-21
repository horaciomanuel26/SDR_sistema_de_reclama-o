<?php

namespace Tests\Feature;

use App\Models\AnaliseIa;
use App\Models\Atendimento;
use App\Models\Categoria;
use App\Models\Duvida;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelRelationshipsTest extends TestCase
{
    use RefreshDatabase;

    public function test_domain_models_load_their_foreign_key_relationships(): void
    {
        $usuario = User::factory()->create();
        $admin = User::factory()->create(['tipo' => 'admin']);
        $categoria = Categoria::create(['nome' => 'Financeiro']);
        $duvida = Duvida::create([
            'usuario_id' => $usuario->id,
            'texto' => 'Preciso de ajuda.',
        ]);
        $analise = AnaliseIa::create([
            'duvida_id' => $duvida->id,
            'categoria_id' => $categoria->id,
            'prioridade' => 'media',
            'resposta_bruta' => ['resultado' => 'ok'],
        ]);
        $atendimento = Atendimento::create([
            'duvida_id' => $duvida->id,
            'admin_id' => $admin->id,
            'resposta' => 'Recebemos a sua solicitação.',
        ]);

        $this->assertTrue($duvida->usuario->is($usuario));
        $this->assertTrue($analise->duvida->is($duvida));
        $this->assertTrue($analise->categoria->is($categoria));
        $this->assertTrue($atendimento->duvida->is($duvida));
        $this->assertTrue($atendimento->admin->is($admin));
        $this->assertSame(['resultado' => 'ok'], $analise->resposta_bruta);
        $this->assertCount(1, $usuario->duvidas);
        $this->assertCount(1, $admin->atendimentosComoAdmin);
    }
}
