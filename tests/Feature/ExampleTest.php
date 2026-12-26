<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_anonymous_visitors_are_sent_to_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
    }

    public function test_guest_link_opens_the_homepage(): void
    {
        SiteSetting::set('guest_link_token', 'token');

        $this->get('/guest/token')->assertRedirect(route('home'));
        $this->get('/')->assertOk();
    }
}
