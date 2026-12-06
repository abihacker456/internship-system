<?php

namespace Tests\Feature;

use Tests\TestCase;

class LanguageTest extends TestCase
{
    public function test_supported_language_can_be_selected(): void
    {
        $response = $this->get('/language/am');

        $response->assertRedirect();
        $this->assertSame('am', session('locale'));
        $response->assertCookie('locale', 'am');
    }

    public function test_unsupported_language_is_rejected(): void
    {
        $this->get('/language/fr')->assertNotFound();
    }

    public function test_login_page_uses_selected_language(): void
    {
        $response = $this->withSession(['locale' => 'am'])->get('/login');

        $response->assertOk();
        $response->assertSee('ወደ አካውንትዎ ይግቡ');
    }

    public function test_login_page_uses_oromo_when_selected(): void
    {
        $response = $this->withSession(['locale' => 'om'])->get('/login');

        $response->assertOk();
        $response->assertSee('Herrega keetti seeni');
    }

    public function test_language_switcher_lists_all_languages(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('English');
        $response->assertSee('አማርኛ');
        $response->assertSee('Afaan Oromoo');
    }
}
