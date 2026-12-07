<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class LogoutTest extends TestCase
{
    public function test_authenticated_user_sees_the_logout_menu()
    {
        $this->actingAs($this->user());

        $html = view('layouts.app')->render();

        $this->assertStringContainsString('Logout', $html);
        $this->assertStringContainsString('action="' . route('logout') . '"', $html);
    }

    public function test_authenticated_user_can_logout()
    {
        $response = $this->actingAs($this->user())->post(route('logout'));

        $response->assertRedirect('/');
        $this->assertGuest();
    }

    private function user(): User
    {
        $user = new User();
        $user->id = 1;
        $user->name = 'Test User';
        $user->email = 'test@example.com';

        return $user;
    }
}