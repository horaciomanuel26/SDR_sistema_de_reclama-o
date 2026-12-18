<?php

namespace Tests\Feature;

use App\Models\Alojamento;
use App\Models\Empresa;
use App\Models\Municipio;
use App\Models\Provincia;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NzoTest extends TestCase
{
    use RefreshDatabase;

    private function criarEmpresaComQuarto(array $atributosEmpresa = [], array $atributosQuarto = []): Empresa
    {
        $provincia = Provincia::firstOrCreate(
            ['slug' => 'luanda'],
            ['nome' => 'Luanda', 'hue' => 215]
        );

        $municipio = Municipio::firstOrCreate(
            ['slug' => 'luanda'],
            ['provincia_id' => $provincia->id, 'nome' => 'Luanda', 'hue' => 215]
        );

        $gestor = User::factory()->create([
            'tipo' => User::TIPO_EMPRESA,
            'estado' => 'ativo',
        ]);

        $empresa = Empresa::create(array_merge([
            'user_id' => $gestor->id,
            'municipio_id' => $municipio->id,
            'nome' => 'Hotel Miramar Luanda',
            'slug' => 'hotel-miramar-luanda',
            'tipo' => 'hotel',
            'descricao' => 'Hotel urbano junto à baía de Luanda.',
            'endereco' => 'Av. 4 de Fevereiro',
            'telefone' => '+244 923 100 201',
            'email' => 'reservas@miramarluanda.ao',
            'estado' => 'ativa',
            'comissao_percentual' => 8,
            'destaque' => true,
        ], $atributosEmpresa));

        Alojamento::create(array_merge([
            'empresa_id' => $empresa->id,
            'titulo' => 'Quarto Standard',
            'slug' => 'hotel-miramar-luanda-quarto-standard',
            'tipo_quarto' => 'Standard',
            'preco_noite' => 45000,
            'capacidade' => 2,
            'quantidade_quartos' => 12,
            'estado' => 'publicado',
        ], $atributosQuarto));

        return $empresa;
    }

    public function test_home_page_renders(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('NZO')
            ->assertSee('Os melhores alojamentos de Angola');
    }

    public function test_home_page_shows_published_establishments(): void
    {
        $this->criarEmpresaComQuarto();

        $this->get('/')
            ->assertOk()
            ->assertSee('Hotel Miramar Luanda')
            ->assertSee('Kz 45.000');
    }

    public function test_listing_page_renders_and_can_filter(): void
    {
        $this->criarEmpresaComQuarto();

        $this->get('/alojamentos')
            ->assertOk()
            ->assertSee('Hotel Miramar Luanda');

        $this->get('/alojamentos?municipio=luanda&ordem=preco_asc')
            ->assertOk()
            ->assertSee('Hotel Miramar Luanda');

        $this->get('/alojamentos?q=hotel+inexistente')
            ->assertOk()
            ->assertDontSee('Hotel Miramar Luanda');
    }

    public function test_establishment_detail_page_renders(): void
    {
        $empresa = $this->criarEmpresaComQuarto();

        $this->get('/alojamentos/'.$empresa->slug)
            ->assertOk()
            ->assertSee('Hotel Miramar Luanda')
            ->assertSee('Quarto Standard')
            ->assertSee('Kz 45.000');
    }

    public function test_inactive_or_empty_establishment_returns_not_found(): void
    {
        $inativa = $this->criarEmpresaComQuarto(['estado' => 'pendente'], [
            'slug' => 'hotel-pendente-quarto-standard',
        ]);

        $this->get('/alojamentos/'.$inativa->slug)->assertNotFound();

        $semQuartos = $this->criarEmpresaComQuarto([
            'nome' => 'Pousada Vazia',
            'slug' => 'pousada-vazia',
        ], [
            'titulo' => 'Rascunho',
            'slug' => 'pousada-vazia-rascunho',
            'estado' => 'rascunho',
        ]);

        $this->get('/alojamentos/'.$semQuartos->slug)->assertNotFound();
    }

    public function test_login_and_register_pages_render(): void
    {
        $this->get('/login')->assertOk()->assertSee('Entrar');
        $this->get('/register')->assertOk()->assertSee('Criar conta na NZO');
    }

    public function test_normal_user_can_login(): void
    {
        $user = User::factory()->create([
            'tipo' => User::TIPO_NORMAL,
            'estado' => 'ativo',
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('cliente.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_suspended_user_cannot_login(): void
    {
        $user = User::factory()->create([
            'tipo' => User::TIPO_NORMAL,
            'estado' => 'suspenso',
        ]);

        $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_new_client_can_register(): void
    {
        $this->post('/register', [
            'name' => 'Novo Viajante',
            'email' => 'viajante@exemplo.ao',
            'telefone' => '+244 923 000 000',
            'tipo' => 'normal',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('cliente.dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'viajante@exemplo.ao',
            'tipo' => User::TIPO_NORMAL,
            'estado' => 'ativo',
        ]);

        $this->assertAuthenticated();
    }

    public function test_new_company_can_register_and_is_pending(): void
    {
        $provincia = Provincia::create(['nome' => 'Benguela', 'slug' => 'benguela', 'hue' => 190]);
        $municipio = Municipio::create([
            'provincia_id' => $provincia->id,
            'nome' => 'Lobito',
            'slug' => 'lobito',
            'hue' => 175,
        ]);

        $this->post('/register', [
            'name' => 'Gestor Novo',
            'email' => 'gestor.novo@exemplo.ao',
            'telefone' => '+244 923 111 111',
            'tipo' => 'empresa',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'empresa_nome' => 'Pousada do Porto',
            'empresa_tipo' => 'pousada',
            'municipio_id' => $municipio->id,
        ])->assertRedirect(route('empresa.dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'gestor.novo@exemplo.ao',
            'tipo' => User::TIPO_EMPRESA,
        ]);

        $this->assertDatabaseHas('empresas', [
            'nome' => 'Pousada do Porto',
            'slug' => 'pousada-do-porto',
            'estado' => 'pendente',
            'municipio_id' => $municipio->id,
        ]);
    }

    public function test_registration_validates_company_fields(): void
    {
        $this->from('/register')->post('/register', [
            'name' => 'Gestor Sem Dados',
            'email' => 'gestor.sem.dados@exemplo.ao',
            'tipo' => 'empresa',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/register')->assertSessionHasErrors(['empresa_nome', 'empresa_tipo']);
    }

    public function test_role_areas_are_protected(): void
    {
        $normal = User::factory()->create([
            'tipo' => User::TIPO_NORMAL,
            'estado' => 'ativo',
        ]);

        $this->actingAs($normal)->get('/admin')->assertForbidden();
        $this->actingAs($normal)->get('/empresa')->assertForbidden();

        $admin = User::factory()->create([
            'tipo' => User::TIPO_ADMIN,
            'estado' => 'ativo',
        ]);

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Painel NZO');
    }

    public function test_company_and_client_dashboards_render(): void
    {
        $empresa = $this->criarEmpresaComQuarto();
        $gestor = $empresa->user;

        $this->actingAs($gestor)->get('/empresa')
            ->assertOk()
            ->assertSee('Hotel Miramar Luanda')
            ->assertSee('Quarto Standard');

        $cliente = User::factory()->create([
            'tipo' => User::TIPO_NORMAL,
            'estado' => 'ativo',
        ]);

        $this->actingAs($cliente)->get('/conta')
            ->assertOk()
            ->assertSee('Olá, '.$cliente->name)
            ->assertSee('Ainda não tem pedidos de reserva');
    }

    public function test_establishment_contacts_are_hidden_until_a_contact_is_registered(): void
    {
        $empresa = $this->criarEmpresaComQuarto();

        $this->get('/alojamentos/'.$empresa->slug)
            ->assertOk()
            ->assertDontSee('reservas@miramarluanda.ao')
            ->assertDontSee('+244 923 100 201');

        $this->post(route('alojamentos.contacto', $empresa), [
            'nome' => 'Visitante Interessado',
            'telefone' => '+244 923 555 000',
            'mensagem' => 'Gostaria de saber a disponibilidade para o próximo fim de semana.',
        ])->assertRedirect(route('alojamentos.show', $empresa).'#contacto')
            ->assertSessionHas('contactos_liberados');

        $this->assertDatabaseHas('contactos', [
            'empresa_id' => $empresa->id,
            'nome' => 'Visitante Interessado',
            'telefone' => '+244 923 555 000',
            'estado' => 'novo',
        ]);

        $this->get('/alojamentos/'.$empresa->slug)
            ->assertOk()
            ->assertSee('reservas@miramarluanda.ao')
            ->assertSee('+244 923 100 201');
    }

    public function test_contact_requires_guest_identification(): void
    {
        $empresa = $this->criarEmpresaComQuarto();

        $this->from('/alojamentos/'.$empresa->slug)
            ->post(route('alojamentos.contacto', $empresa), [
                'nome' => '',
            ])->assertRedirect('/alojamentos/'.$empresa->slug)
            ->assertSessionHasErrors(['nome', 'email', 'telefone']);

        $this->assertDatabaseCount('contactos', 0);
    }

    public function test_room_photos_are_rendered_on_the_detail_page(): void
    {
        $empresa = $this->criarEmpresaComQuarto();
        $alojamento = $empresa->alojamentos()->firstOrFail();

        \App\Models\AlojamentoImagem::create([
            'alojamento_id' => $alojamento->id,
            'caminho' => 'quartos/quarto-standard.jpg',
            'alt' => 'Quarto Standard do Hotel Miramar',
            'ordem' => 1,
            'principal' => true,
        ]);

        $this->get('/alojamentos/'.$empresa->slug)
            ->assertOk()
            ->assertSee(asset('storage/quartos/quarto-standard.jpg'));
    }

    public function test_company_can_edit_its_profile(): void
    {
        $empresa = $this->criarEmpresaComQuarto();
        $gestor = $empresa->user;

        $this->actingAs($gestor)->get('/empresa/perfil')
            ->assertOk()
            ->assertSee('Dados da empresa')
            ->assertSee('Hotel Miramar Luanda');

        $this->actingAs($gestor)->put('/empresa/perfil', [
            'nome' => 'Hotel Miramar Renovado',
            'tipo' => 'hotel',
            'descricao' => 'Descrição atualizada do estabelecimento.',
            'endereco' => 'Nova morada, Luanda',
            'telefone' => '+244 923 999 000',
            'email' => 'novo@miramarluanda.ao',
            'municipio_id' => $empresa->municipio_id,
        ])->assertRedirect(route('empresa.perfil.edit'));

        $this->assertDatabaseHas('empresas', [
            'id' => $empresa->id,
            'nome' => 'Hotel Miramar Renovado',
            'telefone' => '+244 923 999 000',
            'email' => 'novo@miramarluanda.ao',
        ]);
    }

    public function test_company_reports_show_contacts_and_reservations(): void
    {
        $empresa = $this->criarEmpresaComQuarto();
        $gestor = $empresa->user;

        \App\Models\Contacto::create([
            'empresa_id' => $empresa->id,
            'nome' => 'Cliente Recente',
            'telefone' => '+244 923 444 000',
            'origem' => 'contacto',
            'estado' => 'novo',
        ]);

        $this->actingAs($gestor)->get('/empresa/relatorios')
            ->assertOk()
            ->assertSee('Relatórios')
            ->assertSee('Contactos recentes')
            ->assertSee('Cliente Recente')
            ->assertSee('Reservas recentes');
    }

    public function test_company_panel_includes_sidebar_navigation(): void
    {
        $empresa = $this->criarEmpresaComQuarto();
        $gestor = $empresa->user;

        $this->actingAs($gestor)->get('/empresa')
            ->assertOk()
            ->assertSee('A minha empresa')
            ->assertSee('Relatórios')
            ->assertSee('Dados da empresa');
    }

    public function test_password_reset_pages_render(): void
    {
        $this->get('/forgot-password')
            ->assertOk()
            ->assertSee('Recuperar palavra-passe');

        $this->get('/reset-password/token-de-exemplo?email=ana@exemplo.ao')
            ->assertOk()
            ->assertSee('Definir nova palavra-passe');
    }

    public function test_legacy_auth_urls_redirect_to_fortify_routes(): void
    {
        $this->get('/entrar')->assertRedirect('/login');
        $this->get('/registo')->assertRedirect('/register');
    }

    public function test_logout_redirects_home_with_confirmation(): void
    {
        $user = User::factory()->create([
            'tipo' => User::TIPO_NORMAL,
            'estado' => 'ativo',
        ]);

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect(route('home'))
            ->assertSessionHas('sucesso');

        $this->assertGuest();
    }
}
