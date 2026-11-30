<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::where('email', 'admin@agpl.in')->firstOrFail();
    }

    public function test_guest_is_redirected_to_login_when_accessing_dashboard(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect('/admin/login');
    }

    public function test_admin_can_view_dashboard(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Dashboard Overview');
        $response->assertSee('Welcome back');
        $response->assertSee('Hero Slides');
        $response->assertSee('Our Services');
        $response->assertSee('News &amp; Notices', false);
        $response->assertSee('Our Journey');
        $response->assertSee('Key Milestones');
    }

    public function test_dashboard_provides_correct_view_data(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin');

        $response->assertStatus(200);
        $response->assertViewHas('stats', function (array $stats) {
            return isset($stats['hero_slides']['total'])
                && isset($stats['services']['total'])
                && isset($stats['notices']['total'])
                && isset($stats['journey_cards']['total'])
                && isset($stats['milestones']['total']);
        });
        $response->assertViewHas('recentNotices');
        $response->assertViewHas('recentMilestones');
        $response->assertViewHas('recentServices');
    }

    public function test_admin_dashboard_displays_error_component_when_controller_catches_error(): void
    {
        $view = $this->actingAs($this->admin)->view('admin.dashboard', [
            'stats' => [],
            'recentNotices' => collect(),
            'recentMilestones' => collect(),
            'recentServices' => collect(),
            'error' => 'We are having trouble loading the dashboard metrics right now.',
            'errorDetails' => 'Database connection timeout',
        ]);

        $view->assertSee('Failed to Load Dashboard Overview');
        $view->assertSee('We are having trouble loading the dashboard metrics right now.');
        $view->assertSee('Database connection timeout');
    }
}
