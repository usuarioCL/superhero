<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte Superhéroes por Género</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .container {
            max-width: 600px;
            margin-top: 50px;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
        }
        .form-check-input:checked {
            background-color: #667eea;
            border-color: #667eea;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 25px;
            padding: 10px 30px;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .gender-options {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin: 15px 0;
        }
        .limit-section {
            background-color: #e9ecef;
            border-radius: 10px;
            padding: 20px;
            margin: 15px 0;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container">
        <div class="card">
            <div class="card-header text-center">
                <h2 class="mb-0">📊 Reporte Superhéroes 2025 (PDF)</h2>
                <small>Generar reporte filtrado por género</small>
            </div>
            <div class="card-body">
                <form action="/filtros/generarPDFGender" method="POST" id="genderForm">
                    <!-- Sección de Género -->
                    <div class="gender-options">
                        <h5 class="mb-3">🚻 Seleccionar Género:</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="masculino" name="generos[]" value="Male">
                                    <label class="form-check-label" for="masculino">
                                        👨 Masculino
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="femenino" name="generos[]" value="Female">
                                    <label class="form-check-label" for="femenino">
                                        👩 Femenino
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="mt-2">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="otros" name="generos[]" value="-">
                                <label class="form-check-label" for="otros">
                                    ❓ Otros/No especificado
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Sección de Límite -->
                    <div class="limit-section">
                        <h5 class="mb-3">📊 Límite de Superhéroes:</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <label for="minimo" class="form-label">Mínimo:</label>
                                <input type="number" class="form-control" id="minimo" name="minimo" min="1" max="100" value="1" required>
                            </div>
                            <div class="col-md-6">
                                <label for="maximo" class="form-label">Máximo:</label>
                                <input type="number" class="form-control" id="maximo" name="maximo" min="1" max="100" value="30" required>
                            </div>
                        </div>
                        <small class="text-muted">Ingrese el rango de superhéroes a incluir en el reporte (1-100)</small>
                    </div>

                    <!-- Contador de Superhéroes -->
                    <div class="alert alert-info text-center" id="contador">
                        <strong>🦸‍♂️ Total estimado: <span id="totalSuperheroes">0</span> superhéroes</strong>
                    </div>

                    <!-- Botón Generar PDF -->
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary btn-lg" id="btnGenerarPDF">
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
        // Validación del formulario
        document.getElementById('genderForm').addEventListener('submit', function(e) {
            const checkboxes = document.querySelectorAll('input[name="generos[]"]:checked');
            const minimo = parseInt(document.getElementById('minimo').value);
            const maximo = parseInt(document.getElementById('maximo').value);

            // Validar que se seleccione al menos un género
            if (checkboxes.length === 0) {
                e.preventDefault();
                alert('Por favor, seleccione al menos un género.');
                return;
            }

            // Validar que el mínimo sea menor o igual al máximo
            if (minimo > maximo) {
                e.preventDefault();
                alert('El límite mínimo no puede ser mayor al máximo.');
                return;
            }

            // Mostrar loading
            document.getElementById('btnGenerarPDF').innerHTML = '⏳ Generando PDF...';
            document.getElementById('btnGenerarPDF').disabled = true;
        });

        // Actualizar contador de superhéroes (simulado)
        function actualizarContador() {
            const checkboxes = document.querySelectorAll('input[name="generos[]"]:checked');
            const minimo = parseInt(document.getElementById('minimo').value) || 0;
            const maximo = parseInt(document.getElementById('maximo').value) || 0;
            
            let estimado = 0;
            if (checkboxes.length > 0 && maximo > 0) {
                // Estimación aproximada basada en la selección
                estimado = Math.min(maximo, Math.max(minimo, checkboxes.length * 15));
            }
            
            document.getElementById('totalSuperheroes').textContent = estimado;
        }

        // Event listeners para actualizar el contador
        document.querySelectorAll('input[name="generos[]"]').forEach(checkbox => {
            checkbox.addEventListener('change', actualizarContador);
        });

        document.getElementById('minimo').addEventListener('input', actualizarContador);
        document.getElementById('maximo').addEventListener('input', actualizarContador);

        // Inicializar contador
        actualizarContador();
    </script>
</body>
</html>