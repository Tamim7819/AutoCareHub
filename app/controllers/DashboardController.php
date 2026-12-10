<?php
class DashboardController extends Controller
{
    /** The page is an empty shell; public/js/dashboard.js fills it with data from the JSON API (GET /api/dashboard). */
    public function index(): void
    {
        $this->requireAuth();
        $hour = (int) date('G');                       // server time, already set to Asia/Dhaka
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
        $first = explode(' ', trim((string) Auth::name()))[0];
        $this->view('dashboard/index', ['title' => 'Dashboard', 'greeting' => $greeting, 'first' => $first], 'app');
    }
}
