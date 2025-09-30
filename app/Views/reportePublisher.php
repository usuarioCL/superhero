<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte Superhéroes por Publisher</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .container {
            max-width: 1000px;
            margin-top: 30px;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        .card-header {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
        }
        .chart-container {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
        }
        .publishers-grid {
            max-height: 400px;
            overflow-y: auto;
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
        }
        .form-check-input:checked {
            background-color: #28a745;
            border-color: #28a745;
        }
        .btn-primary {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            border-radius: 25px;
            padding: 10px 30px;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .publisher-item {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 10px;
            margin: 5px 0;
            background: white;
            transition: all 0.3s ease;
        }
        .publisher-item:hover {
            background-color: #e8f5e8;
        }
        .publisher-item.selected {
            background-color: #d4edda;
            border-color: #28a745;
        }
        .stats-card {
            background: linear-gradient(135deg, #007bff 0%, #6610f2 100%);
            color: white;
            border-radius: 10px;
            padding: 15px;
            margin: 10px 0;
        }
        .loading-chart {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 300px;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container">
        <!-- Título principal -->
        <div class="card">
            <div class="card-header text-center">
                <h2 class="mb-0">📊 Reporte Superhéroes por Publisher 2025</h2>
                <small>Análisis gráfico y generación de reportes por casas editoriales</small>
            </div>
        </div>

        <!-- Gráfico de Publishers -->
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">📈 Distribución de Superhéroes por Editorial</h4>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <div id="loadingChart" class="loading-chart">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Cargando gráfico...</span>
                        </div>
                    </div>
                    <canvas id="publishersChart" style="display: none; max-height: 400px;"></canvas>
                </div>
                
                <!-- Estadísticas rápidas -->
                <div class="row" id="statsRow" style="display: none;">
                    <div class="col-md-4">
                        <div class="stats-card text-center">
                            <h5 id="totalPublishers">0</h5>
                            <small>Total Editoriales</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stats-card text-center">
                            <h5 id="totalSuperheroes">0</h5>
                            <small>Total Superhéroes</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stats-card text-center">
                            <h5 id="averagePerPublisher">0</h5>
                            <small>Promedio por Editorial</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulario de selección -->
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">✅ Seleccionar Editoriales para Reporte</h4>
            </div>
            <div class="card-body">
                <form action="/filtros/generarPDFPublisher" method="POST" id="publisherForm">
                    <!-- Controles de selección -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <button type="button" class="btn btn-outline-success btn-sm" id="selectAll">
                                ✅ Seleccionar Todas
                            </button>
                            <button type="button" class="btn btn-outline-warning btn-sm" id="selectNone">
                                ❌ Deseleccionar Todas
                            </button>
                        </div>
                        <div class="col-md-6 text-end">
                            <span class="badge bg-primary" id="selectedCount">0 seleccionadas</span>
                        </div>
                    </div>

                    <!-- Lista de Publishers -->
                    <div class="publishers-grid" id="publishersContainer">
                        <div class="text-center">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Cargando editoriales...</span>
                            </div>
                        </div>
                    </div>

                    <!-- Contador de superhéroes estimados -->
                    <div class="alert alert-info text-center mt-3" id="contador" style="display: none;">
                        <strong>🦸‍♂️ Total estimado: <span id="totalEstimated">0</span> superhéroes</strong>
                    </div>

                    <!-- Botón Generar PDF -->
                    <div class="text-center mt-3">
                        <button type="submit" class="btn btn-primary btn-lg" id="btnGenerarPDF" disabled>
                            📄 Generar Reporte PDF
                        </button>
                    </div>
                </form>

                <!-- Botón para volver -->
                <div class="text-center mt-3">
                    <a href="/filtros" class="btn btn-outline-secondary">
                        ⬅️ Volver a Filtros
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let publishersData = [];
        let chart = null;

        document.addEventListener('DOMContentLoaded', function() {
            loadPublishersData();
            setupEventListeners();
        });

        function loadPublishersData() {
            fetch('/filtros/getPublishersData', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    publishersData = data.publishers;
                    createChart(publishersData);
                    createPublishersList(publishersData);
                    updateStats(publishersData);
                } else {
                    showError('Error al cargar datos: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showError('Error de conexión al cargar los datos');
            });
        }

        function createChart(data) {
            const ctx = document.getElementById('publishersChart').getContext('2d');
            
            // Preparar datos para el gráfico (top 10 publishers)
            const sortedData = data.sort((a, b) => b.total_heroes - a.total_heroes).slice(0, 10);
            const labels = sortedData.map(p => p.publisher_name);
            const counts = sortedData.map(p => p.total_heroes);
            
            // Colores para el gráfico
            const colors = [
                '#FF6384', '#36A2EB', '#FFCE56', '#4CAF50', '#FF9F40',
                '#9966FF', '#FF6384', '#C9CBCF', '#4BC0C0', '#FF638A'
            ];

            chart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Cantidad de Superhéroes',
                        data: counts,
                        backgroundColor: colors,
                        borderColor: colors.map(c => c + '80'),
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
                            text: 'Top 10 Editoriales con más Superhéroes',
                            font: {
                                size: 16,
                                weight: 'bold'
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        },
                        x: {
                            ticks: {
                                maxRotation: 45,
                                minRotation: 0
                            }
                        }
                    },
                    animation: {
                        duration: 1500,
                        easing: 'easeOutBounce'
                    }
                }
            });

            // Mostrar gráfico y ocultar loading
            document.getElementById('loadingChart').style.display = 'none';
            document.getElementById('publishersChart').style.display = 'block';
            document.getElementById('statsRow').style.display = 'flex';
        }

        function createPublishersList(data) {
            const container = document.getElementById('publishersContainer');
            const sortedData = data.sort((a, b) => a.publisher_name.localeCompare(b.publisher_name));
            
            let html = '';
            sortedData.forEach((publisher, index) => {
                html += `
                    <div class="publisher-item" data-publisher="${publisher.publisher_name}" data-count="${publisher.total_heroes}">
                        <div class="form-check">
                            <input class="form-check-input publisher-checkbox" type="checkbox" 
                                   id="pub_${index}" name="publishers[]" value="${publisher.publisher_name}">
                            <label class="form-check-label d-flex justify-content-between w-100" for="pub_${index}">
                                <span><strong>${publisher.publisher_name}</strong></span>
                                <span class="badge bg-secondary">${publisher.total_heroes} superhéroes</span>
                            </label>
                        </div>
                    </div>
                `;
            });
            
            container.innerHTML = html;
            setupCheckboxListeners();
        }

        function updateStats(data) {
            const totalPublishers = data.length;
            const totalSuperheroes = data.reduce((sum, p) => sum + parseInt(p.total_heroes), 0);
            const average = Math.round(totalSuperheroes / totalPublishers * 10) / 10;

            document.getElementById('totalPublishers').textContent = totalPublishers;
            document.getElementById('totalSuperheroes').textContent = totalSuperheroes;
            document.getElementById('averagePerPublisher').textContent = average;
        }

        function setupEventListeners() {
            // Seleccionar todas
            document.getElementById('selectAll').addEventListener('click', function() {
                const checkboxes = document.querySelectorAll('.publisher-checkbox');
                checkboxes.forEach(cb => {
                    cb.checked = true;
                    cb.closest('.publisher-item').classList.add('selected');
                });
                updateSelectedCount();
                updateEstimatedTotal();
            });

            // Deseleccionar todas
            document.getElementById('selectNone').addEventListener('click', function() {
                const checkboxes = document.querySelectorAll('.publisher-checkbox');
                checkboxes.forEach(cb => {
                    cb.checked = false;
                    cb.closest('.publisher-item').classList.remove('selected');
                });
                updateSelectedCount();
                updateEstimatedTotal();
            });

            // Validación del formulario
            document.getElementById('publisherForm').addEventListener('submit', function(e) {
                const checkedBoxes = document.querySelectorAll('.publisher-checkbox:checked');
                
                if (checkedBoxes.length === 0) {
                    e.preventDefault();
                    alert('Por favor, seleccione al menos una editorial.');
                    return;
                }

                // Mostrar loading
                document.getElementById('btnGenerarPDF').innerHTML = '⏳ Generando PDF...';
                document.getElementById('btnGenerarPDF').disabled = true;
            });
        }

        function setupCheckboxListeners() {
            const checkboxes = document.querySelectorAll('.publisher-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    const item = this.closest('.publisher-item');
                    if (this.checked) {
                        item.classList.add('selected');
                    } else {
                        item.classList.remove('selected');
                    }
                    updateSelectedCount();
                    updateEstimatedTotal();
                });
            });
        }

        function updateSelectedCount() {
            const checkedBoxes = document.querySelectorAll('.publisher-checkbox:checked');
            const count = checkedBoxes.length;
            document.getElementById('selectedCount').textContent = `${count} seleccionada${count !== 1 ? 's' : ''}`;
            
            // Habilitar/deshabilitar botón PDF
            document.getElementById('btnGenerarPDF').disabled = count === 0;
        }

        function updateEstimatedTotal() {
            const checkedBoxes = document.querySelectorAll('.publisher-checkbox:checked');
            let total = 0;
            
            checkedBoxes.forEach(checkbox => {
                const item = checkbox.closest('.publisher-item');
                const count = parseInt(item.dataset.count);
                total += count;
            });
            
            document.getElementById('totalEstimated').textContent = total;
            
            // Mostrar/ocultar contador
            const contador = document.getElementById('contador');
            if (total > 0) {
                contador.style.display = 'block';
            } else {
                contador.style.display = 'none';
            }
        }

        function showError(message) {
            const container = document.getElementById('publishersContainer');
            container.innerHTML = `
                <div class="alert alert-danger">
                    <strong>Error:</strong> ${message}
                </div>
            `;
        }
    </script>
</body>
</html>