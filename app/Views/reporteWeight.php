<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Análisis de Peso por Editorial</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .container {
            max-width: 1200px;
            margin-top: 30px;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        .card-header {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
        }
        .chart-container {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
        }
        .stats-card {
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
            border-radius: 10px;
            padding: 15px;
            margin: 10px 0;
            text-align: center;
        }
        .btn-primary {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            border: none;
            border-radius: 25px;
            padding: 10px 30px;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .loading-chart {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 400px;
        }
        .weight-info {
            background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
            color: white;
            border-radius: 10px;
            padding: 20px;
            margin: 15px 0;
        }
        .top-publishers {
            max-height: 400px;
            overflow-y: auto;
        }
        .publisher-weight-item {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin: 8px 0;
            background: white;
            transition: all 0.3s ease;
        }
        .publisher-weight-item:hover {
            background-color: #fff5f5;
            border-color: #e74c3c;
        }
        .weight-badge {
            font-size: 1.1em;
            font-weight: bold;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container">
        <!-- Título principal -->
        <div class="card">
            <div class="card-header text-center">
                <h2 class="mb-0">⚖️ Análisis de Peso por Editorial 2025</h2>
                <small>Peso promedio de superhéroes por casa editorial</small>
            </div>
        </div>

        <!-- Información introductoria -->
        <div class="weight-info">
            <div class="row text-center">
                <div class="col-md-4">
                    <h4>📊 Análisis Estadístico</h4>
                    <p class="mb-0">Peso promedio calculado por editorial</p>
                </div>
                <div class="col-md-4">
                    <h4>📈 Visualización</h4>
                    <p class="mb-0">Gráfico interactivo ordenado de mayor a menor</p>
                </div>
                <div class="col-md-4">
                    <h4>📄 Reporte PDF</h4>
                    <p class="mb-0">Documento completo con estadísticas detalladas</p>
                </div>
            </div>
        </div>

        <!-- Gráfico de Peso Promedio -->
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">📊 Peso Promedio por Editorial (Kg)</h4>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <div id="loadingChart" class="loading-chart">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Cargando análisis de peso...</span>
                        </div>
                    </div>
                    <canvas id="weightChart" style="display: none; max-height: 500px;"></canvas>
                </div>
                
                <!-- Estadísticas generales -->
                <div class="row" id="statsRow" style="display: none;">
                    <div class="col-md-3">
                        <div class="stats-card">
                            <h5 id="totalAnalyzed">0</h5>
                            <small>Editoriales Analizadas</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <h5 id="totalHeroes">0</h5>
                            <small>Superhéroes con Peso</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <h5 id="averageWeight">0</h5>
                            <small>Peso Promedio General</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <h5 id="heaviestPublisher">-</h5>
                            <small>Editorial más Pesada</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lista detallada de publishers -->
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">📋 Ranking Detallado por Editorial</h4>
            </div>
            <div class="card-body">
                <div class="top-publishers" id="publishersRanking">
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Cargando ranking...</span>
                        </div>
                    </div>
                </div>

                <!-- Botón Generar PDF -->
                <div class="text-center mt-4">
                    <button type="button" class="btn btn-primary btn-lg" id="btnGenerarPDF" style="display: none;">
                        📄 Generar Reporte PDF Completo
                    </button>
                </div>
            </div>
        </div>

        <!-- Botón para volver -->
        <div class="text-center mt-3 mb-4">
            <a href="/filtros" class="btn btn-outline-secondary">
                ⬅️ Volver a Filtros
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let publishersWeightData = [];
        let chart = null;

        document.addEventListener('DOMContentLoaded', function() {
            loadWeightData();
            setupEventListeners();
        });

        function loadWeightData() {
            fetch('/filtros/getWeightData', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    publishersWeightData = data.publishers;
                    createWeightChart(publishersWeightData);
                    createPublishersRanking(publishersWeightData);
                    updateStats(publishersWeightData);
                    document.getElementById('btnGenerarPDF').style.display = 'inline-block';
                } else {
                    showError('Error al cargar datos: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showError('Error de conexión al cargar los datos de peso');
            });
        }

        function createWeightChart(data) {
            const ctx = document.getElementById('weightChart').getContext('2d');
            
            // Datos ya vienen ordenados de mayor a menor desde el backend
            const labels = data.map(p => p.publisher_name.length > 15 ? 
                p.publisher_name.substring(0, 15) + '...' : p.publisher_name);
            const weights = data.map(p => parseFloat(p.peso_promedio));
            
            // Colores degradados para el gráfico
            const colors = weights.map((weight, index) => {
                const intensity = 1 - (index / data.length) * 0.6; // De más intenso a menos
                return `rgba(231, 76, 60, ${intensity})`;
            });

            chart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Peso Promedio (kg)',
                        data: weights,
                        backgroundColor: colors,
                        borderColor: colors.map(c => c.replace('rgba', 'rgb').replace(/,\s*[\d\.]+\)/, ')')),
                        borderWidth: 2,
                        borderRadius: 8,
                        borderSkipped: false,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        title: {
                            display: true,
                            text: 'Peso Promedio por Editorial (Ordenado de Mayor a Menor)',
                            font: {
                                size: 16,
                                weight: 'bold'
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const publisherData = data[context.dataIndex];
                                    return [
                                        `Peso Promedio: ${parseFloat(publisherData.peso_promedio).toFixed(1)} kg`,
                                        `Superhéroes: ${publisherData.total_heroes}`,
                                        `Rango: ${parseFloat(publisherData.peso_min).toFixed(1)} - ${parseFloat(publisherData.peso_max).toFixed(1)} kg`
                                    ];
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Peso (kg)'
                            },
                            ticks: {
                                callback: function(value) {
                                    return value + ' kg';
                                }
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Editoriales'
                            },
                            ticks: {
                                maxRotation: 45,
                                minRotation: 0
                            }
                        }
                    },
                    animation: {
                        duration: 2000,
                        easing: 'easeOutQuart'
                    }
                }
            });

            // Mostrar gráfico y ocultar loading
            document.getElementById('loadingChart').style.display = 'none';
            document.getElementById('weightChart').style.display = 'block';
            document.getElementById('statsRow').style.display = 'flex';
        }

        function createPublishersRanking(data) {
            const container = document.getElementById('publishersRanking');
            
            let html = '';
            data.forEach((publisher, index) => {
                const rank = index + 1;
                const pesoPromedio = parseFloat(publisher.peso_promedio).toFixed(1);
                const pesoMin = parseFloat(publisher.peso_min).toFixed(1);
                const pesoMax = parseFloat(publisher.peso_max).toFixed(1);
                
                // Medalla para los primeros 3 lugares
                let medallIcon = '';
                if (rank === 1) medallIcon = '🥇';
                else if (rank === 2) medallIcon = '🥈';
                else if (rank === 3) medallIcon = '🥉';
                else medallIcon = `#${rank}`;
                
                html += `
                    <div class="publisher-weight-item">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h5 class="mb-1">
                                    <span class="badge bg-secondary me-2">${medallIcon}</span>
                                    ${publisher.publisher_name}
                                </h5>
                                <p class="mb-0 text-muted">
                                    ${publisher.total_heroes} superhéroes analizados
                                </p>
                            </div>
                            <div class="col-md-4 text-end">
                                <span class="badge bg-primary weight-badge fs-6">
                                    ⚖️ ${pesoPromedio} kg
                                </span>
                                <br>
                                <small class="text-muted">
                                    Rango: ${pesoMin} - ${pesoMax} kg
                                </small>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            container.innerHTML = html;
        }

        function updateStats(data) {
            const totalAnalyzed = data.length;
            const totalHeroes = data.reduce((sum, p) => sum + parseInt(p.total_heroes), 0);
            const totalWeight = data.reduce((sum, p) => sum + (parseFloat(p.peso_promedio) * parseInt(p.total_heroes)), 0);
            const averageWeight = (totalWeight / totalHeroes).toFixed(1);
            const heaviestPublisher = data.length > 0 ? data[0].publisher_name : '-';

            document.getElementById('totalAnalyzed').textContent = totalAnalyzed;
            document.getElementById('totalHeroes').textContent = totalHeroes;
            document.getElementById('averageWeight').textContent = averageWeight + ' kg';
            document.getElementById('heaviestPublisher').textContent = heaviestPublisher.length > 20 ? 
                heaviestPublisher.substring(0, 20) + '...' : heaviestPublisher;
        }

        function setupEventListeners() {
            document.getElementById('btnGenerarPDF').addEventListener('click', function() {
                // Mostrar loading
                this.innerHTML = '⏳ Generando PDF...';
                this.disabled = true;
                
                // Redirigir para generar PDF
                window.location.href = '/filtros/generarPDFWeight';
            });
        }

        function showError(message) {
            const container = document.getElementById('publishersRanking');
            container.innerHTML = `
                <div class="alert alert-danger">
                    <strong>Error:</strong> ${message}
                </div>
            `;
        }
    </script>
</body>
</html>