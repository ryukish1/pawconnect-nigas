@extends('admin.layout')

@section('content')
<div class="admin-dashboard-container">
    <!-- Header Section -->
    <div class="admin-dashboard-header">
        <h1 class="admin-dashboard-title">Dashboard Overview</h1>
        <p class="admin-dashboard-subtitle">Monitor your pet adoption platform performance</p>
    </div>

    <!-- Statistics Cards -->
    <div class="admin-dashboard-stats">
        <div class="admin-dashboard-stat-card">
            <div class="admin-dashboard-stat-icon">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                </svg>
            </div>
            <div class="admin-dashboard-stat-content">
                <h3 class="admin-dashboard-stat-number">{{ $totalUsers }}</h3>
                <p class="admin-dashboard-stat-label">Total Users</p>
            </div>
        </div>

        <div class="admin-dashboard-stat-card">
            <div class="admin-dashboard-stat-icon">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                </svg>
            </div>
            <div class="admin-dashboard-stat-content">
                <h3 class="admin-dashboard-stat-number">{{ $totalPets }}</h3>
                <p class="admin-dashboard-stat-label">Total Pets</p>
            </div>
        </div>

        <div class="admin-dashboard-stat-card">
            <div class="admin-dashboard-stat-icon">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="admin-dashboard-stat-content">
                <h3 class="admin-dashboard-stat-number">{{ $adoptedPets }}</h3>
                <p class="admin-dashboard-stat-label">Adopted Pets</p>
            </div>
        </div>

        <div class="admin-dashboard-stat-card">
            <div class="admin-dashboard-stat-icon">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="admin-dashboard-stat-content">
                <h3 class="admin-dashboard-stat-number">{{ $availablePets }}</h3>
                <p class="admin-dashboard-stat-label">Available Pets</p>
            </div>
        </div>
    </div>

    <!-- Adoption Rate Chart Section -->
    <div class="admin-dashboard-chart-container">
        <div class="admin-dashboard-chart-header">
            <div>
                <h2 class="admin-dashboard-chart-title">Adoption Rate</h2>
                <p class="admin-dashboard-chart-subtitle">Track pet adoption trends over time</p>
            </div>
            <div class="admin-dashboard-chart-controls">
                <select id="periodSelect" class="admin-dashboard-period-select">
                    <option value="daily">Daily</option>
                    <option value="weekly">Weekly</option>
                    <option value="monthly">Monthly</option>
                </select>
            </div>
        </div>
        
        <div class="admin-dashboard-chart-content">
            <canvas id="adoptionChart" width="400" height="200"></canvas>
        </div>
    </div>

    <!-- Recent Activity Section -->
    <div class="admin-dashboard-activity">
        <h2 class="admin-dashboard-section-title">Recent Activity</h2>
        <div class="admin-dashboard-activity-grid">
            <div class="admin-dashboard-activity-card">
                <div class="admin-dashboard-activity-icon">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                </div>
                <div class="admin-dashboard-activity-content">
                    <h4 class="admin-dashboard-activity-title">New Users</h4>
                    <p class="admin-dashboard-activity-description">Recent user registrations</p>
                </div>
            </div>

            <div class="admin-dashboard-activity-card">
                <div class="admin-dashboard-activity-icon">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                </div>
                <div class="admin-dashboard-activity-content">
                    <h4 class="admin-dashboard-activity-title">New Pets</h4>
                    <p class="admin-dashboard-activity-description">Recently added pets</p>
                </div>
            </div>

            <div class="admin-dashboard-activity-card">
                <div class="admin-dashboard-activity-icon">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="admin-dashboard-activity-content">
                    <h4 class="admin-dashboard-activity-title">Adoptions</h4>
                    <p class="admin-dashboard-activity-description">Recent pet adoptions</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize chart with daily data
    const ctx = document.getElementById('adoptionChart').getContext('2d');
    let adoptionChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json(array_column($adoptionData, 'date')),
            datasets: [{
                label: 'Adopted Pets',
                data: @json(array_column($adoptionData, 'adopted')),
                borderColor: '#f59e0b',
                backgroundColor: 'rgba(245, 158, 11, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#f59e0b',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 6,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    },
                    ticks: {
                        color: '#6b7280'
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#6b7280'
                    }
                }
            },
            elements: {
                point: {
                    hoverBackgroundColor: '#f59e0b'
                }
            }
        }
    });

    // Handle period change
    document.getElementById('periodSelect').addEventListener('change', function() {
        const period = this.value;
        
        fetch(`{{ route('admin.dashboard.adoption-data') }}?period=${period}`)
            .then(response => response.json())
            .then(data => {
                adoptionChart.data.labels = data.map(item => item.date);
                adoptionChart.data.datasets[0].data = data.map(item => item.adopted);
                adoptionChart.update();
            })
            .catch(error => {
                console.error('Error fetching adoption data:', error);
            });
    });
});
</script>
@endsection