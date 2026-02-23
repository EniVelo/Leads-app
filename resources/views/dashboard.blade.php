@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')


<!-- Welcome Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="welcome-card" style="
            background: linear-gradient(135deg, #1f2f63 0%, #2c5282 100%);
            border-radius: 8px;
            padding: 2rem;
            color: white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        ">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-2 fw-semibold" style="font-size: 1.75rem; color: #ffffff;">
                        Welcome back, {{ auth()->user()->name }}
                    </h2>
                    <p class="mb-0" style="font-size: 0.95rem; opacity: 0.85;">
                        Here's what's happening with your leads and customers today.
                    </p>
                </div>
                <div class="text-end">
                    <div style="font-size: 0.875rem; opacity: 0.75;">{{ now()->format('l, F j, Y') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <!-- Total Leads -->
    <div class="col-xl-3 col-md-6">
        <div class="stats-card" style="
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #3182ce;
            border-radius: 6px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        ">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div style="color: #718096; font-size: 0.875rem; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px;">Total Leads</div>
                    <h3 class="mb-0 mt-2" style="font-size: 2.25rem; font-weight: 600; color: #2d3748;">{{ $totalLeads ?? 0 }}</h3>
                </div>
                <div style="
                    background: #ebf8ff;
                    width: 48px;
                    height: 48px;
                    border-radius: 6px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: #3182ce;
                    font-size: 1.25rem;
                ">
                    <i class="ri-user-add-line"></i>
                </div>
            </div>
            <div style="color: #48bb78; font-size: 0.875rem; font-weight: 500;">
                <i class="ri-arrow-up-line"></i> {{ $newLeadsThisMonth ?? 0 }} this month
            </div>
        </div>
    </div>

    <!-- Total Customers -->
    <div class="col-xl-3 col-md-6">
        <div class="stats-card" style="
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #805ad5;
            border-radius: 6px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        ">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div style="color: #718096; font-size: 0.875rem; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px;">Total Customers</div>
                    <h3 class="mb-0 mt-2" style="font-size: 2.25rem; font-weight: 600; color: #2d3748;">{{ $totalCustomers ?? 0 }}</h3>
                </div>
                <div style="
                    background: #faf5ff;
                    width: 48px;
                    height: 48px;
                    border-radius: 6px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: #805ad5;
                    font-size: 1.25rem;
                ">
                    <i class="ri-group-line"></i>
                </div>
            </div>
            <div style="color: #48bb78; font-size: 0.875rem; font-weight: 500;">
                <i class="ri-arrow-up-line"></i> {{ $newCustomersThisMonth ?? 0 }} this month
            </div>
        </div>
    </div>

    <!-- Conversion Rate -->
    <div class="col-xl-3 col-md-6">
        <div class="stats-card" style="
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #38b2ac;
            border-radius: 6px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        ">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div style="color: #718096; font-size: 0.875rem; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px;">Conversion Rate</div>
                    <h3 class="mb-0 mt-2" style="font-size: 2.25rem; font-weight: 600; color: #2d3748;">{{ $conversionRate ?? 0 }}%</h3>
                </div>
                <div style="
                    background: #e6fffa;
                    width: 48px;
                    height: 48px;
                    border-radius: 6px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: #38b2ac;
                    font-size: 1.25rem;
                ">
                    <i class="ri-exchange-line"></i>
                </div>
            </div>
            <div style="color: #718096; font-size: 0.875rem; font-weight: 500;">
                Lead to Customer
            </div>
        </div>
    </div>

    <!-- High Priority Leads -->
    <div class="col-xl-3 col-md-6">
        <div class="stats-card" style="
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #e53e3e;
            border-radius: 6px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        ">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div style="color: #718096; font-size: 0.875rem; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px;">High Priority</div>
                    <h3 class="mb-0 mt-2" style="font-size: 2.25rem; font-weight: 600; color: #2d3748;">{{ $highPriorityLeads ?? 0 }}</h3>
                </div>
                <div style="
                    background: #fff5f5;
                    width: 48px;
                    height: 48px;
                    border-radius: 6px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: #e53e3e;
                    font-size: 1.25rem;
                ">
                    <i class="ri-alert-line"></i>
                </div>
            </div>
            <div style="color: #e53e3e; font-size: 0.875rem; font-weight: 500;">
                Requires attention
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-4">
    <!-- Leads Chart -->
    <div class="col-xl-8">
        <div class="card border-0" style="border-radius: 6px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0 fw-semibold" style="color: #2d3748; font-size: 1.125rem;">Leads Overview</h5>
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-outline-secondary active" style="font-size: 0.875rem;">Month</button>
                        <button type="button" class="btn btn-outline-secondary" style="font-size: 0.875rem;">Year</button>
                    </div>
                </div>
                <canvas id="leadsChart" height="80"></canvas>
            </div>
        </div>
    </div>

    <!-- Lead Status Distribution -->
    <div class="col-xl-4">
        <div class="card border-0" style="border-radius: 6px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);">
            <div class="card-body p-4">
                <h5 class="mb-4 fw-semibold" style="color: #2d3748; font-size: 1.125rem;">Lead Status</h5>
                <canvas id="leadStatusChart" height="180"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity & Quick Actions -->
<div class="row g-4 mb-4">
    <!-- Recent Leads -->
    <div class="col-xl-6">
        <div class="card border-0" style="border-radius: 6px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0 fw-semibold" style="color: #2d3748; font-size: 1.125rem;">Recent Leads</h5>
                    <a href="{{ route('leads.index') }}" class="btn btn-sm btn-outline-primary" style="font-size: 0.875rem;">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead style="background-color: #f7fafc;">
                            <tr>
                                <th style="border: none; color: #718096; font-weight: 600; font-size: 0.8125rem;">Name</th>
                                <th style="border: none; color: #718096; font-weight: 600; font-size: 0.8125rem;">Status</th>
                                <th style="border: none; color: #718096; font-weight: 600; font-size: 0.8125rem;">Priority</th>
                                <th style="border: none; color: #718096; font-weight: 600; font-size: 0.8125rem;">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentLeads ?? [] as $lead)
                            <tr>
                                <td style="border: none; padding: 0.875rem 0.75rem;">
                                    <div class="d-flex align-items-center">
                                        <div style="
                                            width: 36px;
                                            height: 36px;
                                            border-radius: 6px;
                                            background: #4a5568;
                                            display: flex;
                                            align-items: center;
                                            justify-content: center;
                                            color: white;
                                            font-weight: 600;
                                            font-size: 0.8125rem;
                                            margin-right: 12px;
                                        ">
                                            {{ substr($lead->first_name, 0, 1) }}{{ substr($lead->last_name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div style="font-weight: 500; color: #2d3748; font-size: 0.9375rem;">{{ $lead->first_name }} {{ $lead->last_name }}</div>
                                            <div style="font-size: 0.8125rem; color: #718096;">{{ $lead->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="border: none; padding: 0.875rem 0.75rem;">
                                    <span class="badge" style="
                                        background-color: {{ $lead->status == 'new' ? '#48bb78' : ($lead->status == 'lost' ? '#e53e3e' : '#3182ce') }};
                                        color: white;
                                        padding: 0.25rem 0.625rem;
                                        border-radius: 4px;
                                        font-weight: 500;
                                        font-size: 0.75rem;
                                    ">
                                        {{ ucfirst($lead->status) }}
                                    </span>
                                </td>
                                <td style="border: none; padding: 0.875rem 0.75rem;">
                                    <span class="badge" style="
                                        background-color: {{ $lead->priority == 'high' ? '#e53e3e' : ($lead->priority == 'medium' ? '#ed8936' : '#48bb78') }};
                                        color: white;
                                        padding: 0.25rem 0.625rem;
                                        border-radius: 4px;
                                        font-weight: 500;
                                        font-size: 0.75rem;
                                    ">
                                        {{ ucfirst($lead->priority) }}
                                    </span>
                                </td>
                                <td style="border: none; padding: 0.875rem 0.75rem; color: #718096; font-size: 0.875rem;">
                                    {{ $lead->created_at->format('M d') }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4" style="font-size: 0.875rem;">No recent leads</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Customers -->
    <div class="col-xl-6">
        <div class="card border-0" style="border-radius: 6px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0 fw-semibold" style="color: #2d3748; font-size: 1.125rem;">Recent Customers</h5>
                    <a href="{{ route('customers.index') }}" class="btn btn-sm btn-outline-primary" style="font-size: 0.875rem;">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead style="background-color: #f7fafc;">
                            <tr>
                                <th style="border: none; color: #718096; font-weight: 600; font-size: 0.8125rem;">Name</th>
                                <th style="border: none; color: #718096; font-weight: 600; font-size: 0.8125rem;">Organization</th>
                                <th style="border: none; color: #718096; font-weight: 600; font-size: 0.8125rem;">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentCustomers ?? [] as $customer)
                            <tr>
                                <td style="border: none; padding: 0.875rem 0.75rem;">
                                    <div class="d-flex align-items-center">
                                        <div style="
                                            width: 36px;
                                            height: 36px;
                                            border-radius: 6px;
                                            background: #4a5568;
                                            display: flex;
                                            align-items: center;
                                            justify-content: center;
                                            color: white;
                                            font-weight: 600;
                                            font-size: 0.8125rem;
                                            margin-right: 12px;
                                        ">
                                            {{ substr($customer->first_name, 0, 1) }}{{ substr($customer->last_name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div style="font-weight: 500; color: #2d3748; font-size: 0.9375rem;">{{ $customer->first_name }} {{ $customer->last_name }}</div>
                                            <div style="font-size: 0.8125rem; color: #718096;">{{ $customer->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="border: none; padding: 0.875rem 0.75rem; color: #4a5568; font-size: 0.875rem;">
                                    {{ $customer->organization_name ?? '-' }}
                                </td>
                                <td style="border: none; padding: 0.875rem 0.75rem; color: #718096; font-size: 0.875rem;">
                                    {{ $customer->created_at->format('M d') }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4" style="font-size: 0.875rem;">No recent customers</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card border-0" style="border-radius: 6px; background: #ffffff; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);">
            <div class="card-body p-4">
                <h5 class="mb-4 fw-semibold" style="color: #2d3748; font-size: 1.125rem;">Quick Actions</h5>
                <div class="row g-3">
                    <div class="col-md-3">
                        <a href="{{ route('leads.create') }}" class="quick-action-btn" style="
                            display: block;
                            padding: 1.25rem;
                            background: #f7fafc;
                            border: 1px solid #e2e8f0;
                            border-radius: 6px;
                            text-decoration: none;
                            transition: all 0.2s;
                        " onmouseover="this.style.background='#edf2f7'; this.style.borderColor='#cbd5e0'" onmouseout="this.style.background='#f7fafc'; this.style.borderColor='#e2e8f0'">
                            <div class="text-center">
                                <div style="
                                    width: 48px;
                                    height: 48px;
                                    margin: 0 auto 0.875rem;
                                    background: #3182ce;
                                    border-radius: 6px;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    color: white;
                                    font-size: 1.25rem;
                                ">
                                    <i class="ri-user-add-line"></i>
                                </div>
                                <div style="font-weight: 500; color: #2d3748; font-size: 0.9375rem;">Add New Lead</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('customers.create') }}" class="quick-action-btn" style="
                            display: block;
                            padding: 1.25rem;
                            background: #f7fafc;
                            border: 1px solid #e2e8f0;
                            border-radius: 6px;
                            text-decoration: none;
                            transition: all 0.2s;
                        " onmouseover="this.style.background='#edf2f7'; this.style.borderColor='#cbd5e0'" onmouseout="this.style.background='#f7fafc'; this.style.borderColor='#e2e8f0'">
                            <div class="text-center">
                                <div style="
                                    width: 48px;
                                    height: 48px;
                                    margin: 0 auto 0.875rem;
                                    background: #805ad5;
                                    border-radius: 6px;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    color: white;
                                    font-size: 1.25rem;
                                ">
                                    <i class="ri-group-line"></i>
                                </div>
                                <div style="font-weight: 500; color: #2d3748; font-size: 0.9375rem;">Add Customer</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('leads.index') }}" class="quick-action-btn" style="
                            display: block;
                            padding: 1.25rem;
                            background: #f7fafc;
                            border: 1px solid #e2e8f0;
                            border-radius: 6px;
                            text-decoration: none;
                            transition: all 0.2s;
                        " onmouseover="this.style.background='#edf2f7'; this.style.borderColor='#cbd5e0'" onmouseout="this.style.background='#f7fafc'; this.style.borderColor='#e2e8f0'">
                            <div class="text-center">
                                <div style="
                                    width: 48px;
                                    height: 48px;
                                    margin: 0 auto 0.875rem;
                                    background: #38b2ac;
                                    border-radius: 6px;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    color: white;
                                    font-size: 1.25rem;
                                ">
                                    <i class="ri-list-check"></i>
                                </div>
                                <div style="font-weight: 500; color: #2d3748; font-size: 0.9375rem;">View All Leads</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('customers.index') }}" class="quick-action-btn" style="
                            display: block;
                            padding: 1.25rem;
                            background: #f7fafc;
                            border: 1px solid #e2e8f0;
                            border-radius: 6px;
                            text-decoration: none;
                            transition: all 0.2s;
                        " onmouseover="this.style.background='#edf2f7'; this.style.borderColor='#cbd5e0'" onmouseout="this.style.background='#f7fafc'; this.style.borderColor='#e2e8f0'">
                            <div class="text-center">
                                <div style="
                                    width: 48px;
                                    height: 48px;
                                    margin: 0 auto 0.875rem;
                                    background: #718096;
                                    border-radius: 6px;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    color: white;
                                    font-size: 1.25rem;
                                ">
                                    <i class="ri-contacts-line"></i>
                                </div>
                                <div style="font-weight: 500; color: #2d3748; font-size: 0.9375rem;">View All Customers</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>


// Leads Overview Chart
const leadsCtx = document.getElementById('leadsChart').getContext('2d');
const leadsChart = new Chart(leadsCtx, {
    type: 'line',
    data: {
        labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
        datasets: [{
            label: 'Leads',
            data: @json($leadsPerMonth ?? array_fill(0, 12, 0)),
            borderColor: '#3182ce',
            backgroundColor: 'rgba(49, 130, 206, 0.08)',
            tension: 0.3,
            fill: true,
            pointRadius: 4,
            pointBackgroundColor: '#3182ce',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointHoverRadius: 6
        },{
            label: 'Customers',
            data: @json($customersPerMonth ?? array_fill(0, 12, 0)),
            borderColor: '#805ad5',
            backgroundColor: 'rgba(128, 90, 213, 0.08)',
            tension: 0.3,
            fill: true,
            pointRadius: 4,
            pointBackgroundColor: '#805ad5',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointHoverRadius: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                display: true,
                position: 'top',
                labels: {
                    usePointStyle: true,
                    padding: 16,
                    font: { size: 12, weight: '500' },
                    color: '#4a5568'
                }
            },
            tooltip: {
                backgroundColor: 'rgba(45, 55, 72, 0.95)',
                padding: 10,
                cornerRadius: 6,
                titleFont: { size: 13, weight: '600' },
                bodyFont: { size: 12 },
                borderColor: '#cbd5e0',
                borderWidth: 1
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(0, 0, 0, 0.04)' },
                ticks: { font: { size: 11 }, color: '#718096' }
            },
            x: {
                grid: { display: false },
                ticks: { font: { size: 11 }, color: '#718096' }
            }
        }
    }
});


// Lead Status Pie Chart
@php
    $statusData = array_values($leadStatusData ?? [0,0,0,0]);
@endphp

const statusCtx = document.getElementById('leadStatusChart').getContext('2d');
const statusChart = new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: ['New', 'Contacted', 'Qualified', 'Lost'],
        datasets: [{
            data: @json($statusData),
            backgroundColor: ['#48bb78','#3182ce','#ed8936','#e53e3e'],
            borderWidth: 2,
            borderColor: '#fff',
            hoverOffset: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        cutout: '65%',
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    usePointStyle: true,
                    padding: 12,
                    font: { size: 12, weight: '500' },
                    color: '#4a5568'
                }
            },
            tooltip: {
                backgroundColor: 'rgba(45, 55, 72, 0.95)',
                padding: 10,
                cornerRadius: 6,
                borderColor: '#cbd5e0',
                borderWidth: 1,
                callbacks: {
                    label: function(context) {
                        let label = context.label || '';
                        if (label) label += ': ';
                        label += context.parsed;
                        return label;
                    }
                }
            }
        }
    }
});

</script>

<style>
.table-hover tbody tr:hover {
    background-color: #f7fafc;
}

.stats-card {
    transition: box-shadow 0.2s ease;
}

.stats-card:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}
</style>

@endsection
