@extends('layouts.app')

@section('title')
    Dashboard - Gestão CDD
@endsection

@section('conteudo')
<div class="mb-4">
    <h1 class="fs-3 fw-bold text-dark">Dashboard</h1>
</div>

<div class="row mb-4">
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-3">
        <div class="card">
            <div class="card-body d-flex align-items-center" style="gap:12px;">
                <i class="fa fa-book fs-1 text-primary"></i>
                <div>
                    <div class="text-muted">Total de Termos</div>
                    <div class="fs-3 fw-bold text-dark">{{ $stats['total_termos'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-3">
        <div class="card">
            <div class="card-body d-flex align-items-center" style="gap:12px;">
                <i class="fa fa-users fs-1 text-primary"></i>
                <div>
                    <div class="text-muted">Total de Usuários</div>
                    <div class="fs-3 fw-bold text-dark">{{ $stats['total_users'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-3">
        <div class="card">
            <div class="card-body d-flex align-items-center" style="gap:12px;">
                <i class="fa fa-user-shield fs-1 text-primary"></i>
                <div>
                    <div class="text-muted">Total de Grupos</div>
                    <div class="fs-3 fw-bold text-dark">{{ $stats['total_grupos'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-3">
        <div class="card">
            <div class="card-body d-flex align-items-center" style="gap:12px;">
                <i class="fa fa-key fs-1 text-primary"></i>
                <div>
                    <div class="text-muted">Total de Acessos</div>
                    <div class="fs-3 fw-bold text-dark">{{ $stats['total_acessos'] }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-6 col-lg-12 mb-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title fw-semibold text-secondary mb-0">Termos por Categoria</h3>
            </div>
            <div class="card-body">
                <canvas id="categoryChart" height="300"></canvas>
            </div>
        </div>
    </div>
    <div class="col-xl-6 col-lg-12 mb-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title fw-semibold text-secondary mb-0">Status dos Termos</h3>
            </div>
            <div class="card-body">
                <canvas id="statusChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title fw-semibold text-secondary mb-0">Atividade Recente (Últimos 7 dias)</h3>
            </div>
            <div class="card-body">
                <canvas id="activityChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

@section('javascripts_bottom')
    @parent
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    const categoryCtx = document.getElementById('categoryChart').getContext('2d');
    const categoryData = {
        labels: @json($termosByCategory->pluck('categoria')),
        datasets: [{
            label: 'Termos',
            data: @json($termosByCategory->pluck('total')),
            backgroundColor: [
                'rgba(37, 99, 235, 0.7)',
                'rgba(5, 150, 105, 0.7)',
                'rgba(217, 119, 6, 0.7)',
                'rgba(2, 132, 199, 0.7)',
                'rgba(124, 58, 237, 0.7)',
            ],
            borderColor: [
                'rgba(37, 99, 235, 1)',
                'rgba(5, 150, 105, 1)',
                'rgba(217, 119, 6, 1)',
                'rgba(2, 132, 199, 1)',
                'rgba(124, 58, 237, 1)',
            ],
            borderWidth: 2
        }]
    };

    new Chart(categoryCtx, {
        type: 'pie',
        data: categoryData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { font: { size: 13 } }
                }
            }
        }
    });

    const statusCtx = document.getElementById('statusChart').getContext('2d');
    const statusData = {
        labels: ['Enviado SIBI', 'Normalizado', 'Pendente'],
        datasets: [{
            label: 'Termos',
            data: [
                {{ $termosByStatus['sibi'] }},
                {{ $termosByStatus['normalizado'] }},
                {{ $termosByStatus['pendente'] }}
            ],
            backgroundColor: [
                'rgba(5, 150, 105, 0.7)',
                'rgba(37, 99, 235, 0.7)',
                'rgba(217, 119, 6, 0.7)',
            ],
            borderColor: [
                'rgba(5, 150, 105, 1)',
                'rgba(37, 99, 235, 1)',
                'rgba(217, 119, 6, 1)',
            ],
            borderWidth: 2
        }]
    };

    new Chart(statusCtx, {
        type: 'doughnut',
        data: statusData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { font: { size: 13 } }
                }
            }
        }
    });

    const activityCtx = document.getElementById('activityChart').getContext('2d');
    const activityData = {
        labels: @json($recentTermos->pluck('date')),
        datasets: [{
            label: 'Novos Termos',
            data: @json($recentTermos->pluck('total')),
            backgroundColor: 'rgba(37, 99, 235, 0.1)',
            borderColor: 'rgba(37, 99, 235, 1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4,
            pointRadius: 4,
            pointHoverRadius: 6,
        }]
    };

    new Chart(activityCtx, {
        type: 'line',
        data: activityData,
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
                    ticks: {
                        stepSize: 1,
                        font: { size: 12 }
                    },
                    grid: { color: 'rgba(0,0,0,0.06)' }
                },
                x: {
                    ticks: { font: { size: 12 } },
                    grid: { display: false }
                }
            }
        }
    });
</script>
@endsection

@endsection
