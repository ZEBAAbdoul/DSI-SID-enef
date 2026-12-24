<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

/** Ces tests n'utilisent pas la base de données. */
class PagesCorrigeesTest extends TestCase
{
    public function test_le_composant_d_erreur_accepte_field_et_messages(): void
    {
        $errors = (new ViewErrorBag())->put('default', new MessageBag(['name' => ['Nom requis']]));
        view()->share('errors', $errors);

        $this->assertStringContainsString('Nom requis', Blade::render('<x-input-error field="name" />'));
        $this->assertStringContainsString('Nom requis', Blade::render('<x-input-error :messages="$errors->get(\'name\')" />', ['errors' => $errors]));
        $this->assertStringNotContainsString('<span', Blade::render('<x-input-error field="email" />'));
        $this->assertStringNotContainsString('<span', Blade::render('<x-input-error :messages="[]" />'));
    }

    public function test_les_pages_publiques_de_compte_s_affichent(): void
    {
        foreach (['/forgot-password', '/reset-password/jeton'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get('/register')->assertRedirect(route('inscription'));
    }

    public function test_le_manuel_demande_une_connexion(): void
    {
        $this->get('/manual')->assertRedirect(route('login'));
    }
}
