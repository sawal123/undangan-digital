<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthLayoutCssTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_memakai_css_lokal_bukan_cdn(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertDontSee('cdn.tailwindcss.com', false);
        $response->assertSee('build/assets/app-', false);
    }

    public function test_halaman_register_dan_forgot_password_memakai_css_lokal(): void
    {
        $this->get(route('register.index'))->assertOk()->assertDontSee('cdn.tailwindcss.com', false);
        $this->get(route('forgot.password'))->assertOk()->assertDontSee('cdn.tailwindcss.com', false);
    }
}
