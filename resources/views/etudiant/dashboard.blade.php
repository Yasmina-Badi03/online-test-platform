
{{-- filepath: c:\wamp64\www\pfaa\resources\views\etudiant\dashboard.blade.php --}}
@extends('etudiant.layout')

@section('content')
<div class="container mt-5">
    <h1>Bienvenue, {{ auth()->user()->Nom }} !</h1>
    <p>Suivez vos performances et continuez à progresser dans vos tests.</p>

    <!-- Statistiques principales -->
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Tests Disponibles</h5>
                    <p class="card-text text-primary" style="font-size: 24px; font-weight: bold;">{{ $testsDisponibles }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Tests Passés</h5>
                    <p class="card-text text-success" style="font-size: 24px; font-weight: bold;">{{ $testsPasses }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Pourcentage de Réussite</h5>
                    <p class="card-text text-info" style="font-size: 24px; font-weight: bold;">{{ $pourcentageReussite }}%</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Graphiques -->
    <div class="row mt-5">
        <!-- Graphique circulaire -->
        <div class="col-md-6">
            <canvas id="testsPieChart" style="max-height: 300px; max-width: 300px;"></canvas>
        </div>

        <!-- Graphique en barres -->
        <div class="col-md-6">
            <canvas id="testsBarChart" style="max-height: 300px; max-width: 300px;"></canvas>
        </div>
    </div>
</div>

<!-- Script pour les graphiques -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
<script>
    // Données pour le graphique circulaire
    const testsReussis = {{ $testsReussis }};
const testsEchoues = {{ $testsEchoues }};

const pieData = (testsReussis === 0 && testsEchoues === 0)
    ? {
        labels: ['Aucun test passé'],
        datasets: [{
            data: [1],
            backgroundColor: ['#d3d3d3'], // Gris clair
            hoverBackgroundColor: ['#c0c0c0'], // Gris légèrement plus foncé
            borderWidth: 2,
        }]
    }
    : {
        labels: ['Réussis', 'Échoués'],
        datasets: [{
            data: [testsReussis, testsEchoues],
            backgroundColor: ['#81C784', '#E57373'], // Vert clair et rouge clair
            hoverBackgroundColor: ['#A5D6A7', '#EF9A9A'], // Couleurs légèrement plus foncées au survol
            borderWidth: 2,
        }]
    };

    // Graphique circulaire : Répartition des tests réussis et échoués
    const testsPieChart = new Chart(document.getElementById('testsPieChart'), {
        type: 'doughnut', // Utilisation d'un graphique en anneau
        data: pieData,
        options: {
            responsive: true,
            maintainAspectRatio: false, // Permet de contrôler la taille
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        font: {
                            size: 14,
                            family: 'Poppins',
                        },
                        color: '#333',
                    },
                },
                tooltip: {
                    backgroundColor: '#fff',
                    titleColor: '#333',
                    bodyColor: '#666',
                    borderColor: '#ddd',
                    borderWidth: 1,
                },
                datalabels: {
                    formatter: (value, ctx) => {
                        if (testsReussis === 0 && testsEchoues === 0) {
                            return '0%';
                        }
                        let sum = ctx.chart.data.datasets[0].data.reduce((a, b) => a + b, 0);
                        let percentage = ((value / sum) * 100).toFixed(1) + '%';
                        return percentage;
                    },
                    color: '#fff',
                    font: {
                        size: 14,
                        family: 'Poppins',
                    },
                },
            },
            animation: {
                animateScale: true,
                animateRotate: true,
            },
        },
        plugins: [ChartDataLabels],
    });

    // Graphique en barres : Tests disponibles et passés
    const testsBarChart = new Chart(document.getElementById('testsBarChart'), {
        type: 'bar',
        data: {
            labels: ['Tests Disponibles', 'Tests Passés'],
            datasets: [{
                label: 'Nombre de Tests',
                data: [{{ $testsDisponibles }}, {{ $testsPasses }}],
                backgroundColor: ['#64B5F6', '#FFD54F'], // Bleu clair et jaune clair (plus visibles)
                hoverBackgroundColor: ['#90CAF9', '#FFE082'], // Couleurs légèrement plus foncées au survol
                borderWidth: 1,
                barThickness: 20, // Rendre les barres plus étroites
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false, // Permet de contrôler la taille
            plugins: {
                legend: {
                    display: false, // Masquer la légende pour un graphique en barres
                },
                tooltip: {
                    backgroundColor: '#fff',
                    titleColor: '#333',
                    bodyColor: '#666',
                    borderColor: '#ddd',
                    borderWidth: 1,
                },
            },
            scales: {
                x: {
                    grid: {
                        display: false,
                    },
                    ticks: {
                        font: {
                            size: 14,
                            family: 'Poppins',
                        },
                        color: '#333',
                    },
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#eee',
                    },
                    ticks: {
                        font: {
                            size: 14,
                            family: 'Poppins',
                        },
                        color: '#333',
                    },
                },
            },
            animation: {
                duration: 1500,
                easing: 'easeOutBounce',
            },
        },
    });
</script>
@endsection