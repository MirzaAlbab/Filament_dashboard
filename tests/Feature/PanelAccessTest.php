<?php

namespace Tests\Feature;

use App\Models\User;
use Filament\Facades\Filament;
use Filament\Panel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PanelAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_user_cannot_enter_admin_panel_even_in_production(): void
    {
        $this->app['env'] = 'production';
        $this->actingAs(User::factory()->create())
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_configured_admin_can_enter_admin_panel(): void
    {
        config()->set('panel.admin_emails', ['admin@example.test']);
        $user = User::factory()->create(['email' => 'admin@example.test']);

        $this->assertTrue($user->canAccessPanel(Filament::getPanel('admin')));
        $this->actingAs($user)->get('/admin')->assertOk();
    }

    public function test_unconfigured_email_and_other_panel_are_denied(): void
    {
        config()->set('panel.admin_emails', []);
        $user = User::factory()->create();

        $this->assertFalse($user->canAccessPanel(Filament::getPanel('admin')));
        $this->assertFalse($user->canAccessPanel(Panel::make()->id('other')));
    }
}
