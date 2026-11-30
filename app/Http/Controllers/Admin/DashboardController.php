<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use App\Models\JourneyCard;
use App\Models\Milestone;
use App\Models\Notice;
use App\Models\Service;
use Illuminate\View\View;
use Throwable;

class DashboardController extends Controller
{
    /**
     * Display the central admin dashboard overview.
     */
    public function index(): View
    {
        $error = null;
        $errorDetails = null;

        try {
            $stats = [
                'hero_slides' => [
                    'total' => HeroSlide::count(),
                    'active' => HeroSlide::where('is_active', true)->count(),
                ],
                'services' => [
                    'total' => Service::count(),
                    'active' => Service::where('is_active', true)->count(),
                ],
                'notices' => [
                    'total' => Notice::count(),
                    'active' => Notice::where('is_active', true)->count(),
                ],
                'journey_cards' => [
                    'total' => JourneyCard::count(),
                    'active' => JourneyCard::where('is_active', true)->count(),
                ],
                'milestones' => [
                    'total' => Milestone::count(),
                    'active' => Milestone::where('is_active', true)->count(),
                    'highlighted' => Milestone::where('is_highlighted', true)->count(),
                ],
            ];

            $recentNotices = Notice::latest()->take(5)->get();
            $recentMilestones = Milestone::orderBy('order')->take(5)->get();
            $recentServices = Service::orderBy('order')->take(4)->get();
        } catch (Throwable $e) {
            report($e);
            $stats = [
                'hero_slides' => ['total' => 0, 'active' => 0],
                'services' => ['total' => 0, 'active' => 0],
                'notices' => ['total' => 0, 'active' => 0],
                'journey_cards' => ['total' => 0, 'active' => 0],
                'milestones' => ['total' => 0, 'active' => 0, 'highlighted' => 0],
            ];
            $recentNotices = collect();
            $recentMilestones = collect();
            $recentServices = collect();
            $error = 'We are having trouble loading the dashboard metrics right now. Please try refreshing the page.';
            $errorDetails = $e->getMessage();
        }

        return view('admin.dashboard', compact(
            'stats',
            'recentNotices',
            'recentMilestones',
            'recentServices',
            'error',
            'errorDetails'
        ));
    }
}
