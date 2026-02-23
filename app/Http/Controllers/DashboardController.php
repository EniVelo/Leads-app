<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->hasAnyRole(['admin', 'manager'])) {

            $leadsQuery = Lead::query();
            $customersQuery = Customer::query();
        } else {
            $leadsQuery = Lead::where('owner_id', $user->id);
            $customersQuery = Customer::where('owner_id', $user->id);
        }

        // Total Leads
        $totalLeads = $leadsQuery->count();

        // Total Customers
        $totalCustomers = $customersQuery->count();

        // New Leads This Month
        $newLeadsThisMonth = (clone $leadsQuery)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // New Customers This Month
        $newCustomersThisMonth = (clone $customersQuery)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Conversion Rate
        $conversionRate = $totalLeads > 0
            ? round(($totalCustomers / $totalLeads) * 100, 1)
            : 0;

        // High Priority Leads
        $highPriorityLeads = (clone $leadsQuery)
            ->where('priority', 'high')
            ->where('status', '!=', 'converted')
            ->count();

        // Recent Leads (last 5)
        $recentLeads = (clone $leadsQuery)
            ->latest()
            ->take(5)
            ->get();

        // Recent Customers (last 5)
        $recentCustomers = (clone $customersQuery)
            ->latest()
            ->take(5)
            ->get();

        // Leads per Month (last 12 months)
        $leadsPerMonth = [];
        $customersPerMonth = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);

            $leadsCount = (clone $leadsQuery)
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();

            $customersCount = (clone $customersQuery)
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();

            $leadsPerMonth[] = $leadsCount;
            $customersPerMonth[] = $customersCount;
        }

        // Lead Status Distribution
        $leadStatusData = [
            (clone $leadsQuery)->where('status', 'new')->count(),
            (clone $leadsQuery)->where('status', 'contacted')->count(),
            (clone $leadsQuery)->where('status', 'qualified')->count(),
            (clone $leadsQuery)->where('status', 'lost')->count(),
        ];

        return view('dashboard', compact(
            'totalLeads',
            'totalCustomers',
            'newLeadsThisMonth',
            'newCustomersThisMonth',
            'conversionRate',
            'highPriorityLeads',
            'recentLeads',
            'recentCustomers',
            'leadsPerMonth',
            'customersPerMonth',
            'leadStatusData'
        ));
    }
}
