<?php
class ReportController extends Controller
{
    /** Shell page; public/js/reports.js loads GET /api/expenses?year=YYYY and draws the charts. */
    public function index(): void
    {
        $this->requireAuth();
        $this->view('reports/index', ['title' => 'Expense Reports'], 'app');
    }
}
