<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>filtros</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    .autocomplete-container {
      position: relative;
    }
    
    .autocomplete-dropdown {
      position: absolute;
      top: 100%;
      left: 0;
      right: 0;
      background: white;
      border: 1px solid #dee2e6;
      border-top: none;
      border-radius: 0 0 0.375rem 0.375rem;
      box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
      max-height: 300px;
      overflow-y: auto;
      z-index: 1000;
      display: none;
    }
    
    .autocomplete-item {
      padding: 0.75rem 1rem;
      cursor: pointer;
      border-bottom: 1px solid #f8f9fa;
      transition: background-color 0.15s ease-in-out;
    }
    
    .autocomplete-item:hover,
    .autocomplete-item.highlighted {
      background-color: #e9ecef;
    }
    
    .autocomplete-item:last-child {
      border-bottom: none;
    }
    
    .autocomplete-no-results {
      padding: 0.75rem 1rem;
      color: #6c757d;
      font-style: italic;
    }
  </style>
</head>
<body>

  <div class="container mt-5">
    <h1 class="mb-4">Filtros</h1>
    <form method="post" action="/filtros/generarPDF">
      <div class="mb-3">
        <label for="publisher" class="form-label">Publisher</label>
        <select class="form-select" id="publisher" name="publisher" required>
            <option value="">Seleccione un publisher</option>
            <?php foreach ($publishers as $publisher): ?>
            <option value="<?= esc($publisher->publisher_name) ?>"><?= esc($publisher->publisher_name) ?></option>
            <?php endforeach; ?>
        </select>
      </div>
      <button type="submit" class="btn btn-primary">Generar PDF</button>
    </form>
  </div>

  <div class="container mt-5">
    <h2 class="mb-4">Buscador de Superheroes</h2>
    <form id="searchForm">
      <div class="row mb-3">
        <div class="col-10">
          <div class="autocomplete-container">
            <input type="text" class="form-control" id="superhero" name="superhero" 
                   placeholder="Escribe el nombre de un superhéroe..." autocomplete="off">
            <div id="autocompleteDropdown" class="autocomplete-dropdown"></div>
          </div>
        </div>
        <div class="col-2">
          <button type="submit" class="btn btn-primary" id="searchBtn">
            <span id="searchText">Buscar</span>
            <span id="loadingSpinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
          </button>
        </div>
      </div>
    </form>
  </div>

  <div class="container mt-3">
    <h2>Resultados de la Búsqueda</h2>
    <div id="searchResults">
      <?php if (isset($superheroes)): ?>
        <?= view('partials/tabla_superheroes', ['superheroes' => $superheroes, 'searchTerm' => $searchTerm ?? '']) ?>
      <?php else: ?>
        <!-- Los resultados se cargarán aquí dinámicamente -->
        <p class="text-muted">Ingrese un término de búsqueda para ver los resultados.</p>
      <?php endif; ?>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const searchForm = document.getElementById('searchForm');
      const searchResults = document.getElementById('searchResults');
      const searchBtn = document.getElementById('searchBtn');
      const searchText = document.getElementById('searchText');
      const loadingSpinner = document.getElementById('loadingSpinner');
      const superheroInput = document.getElementById('superhero');
      const autocompleteDropdown = document.getElementById('autocompleteDropdown');
      
      // Variables para el autocompletado
      let autocompleteTimeout;
      let currentFocus = -1;
      let suggestions = [];

      // Event listener para el autocompletado
      superheroInput.addEventListener('input', function() {
        const searchTerm = this.value.trim();
        
        // Limpiar timeout anterior
        clearTimeout(autocompleteTimeout);
        
        // Si hay menos de 2 caracteres, ocultar dropdown
        if (searchTerm.length < 2) {
          hideAutocomplete();
          return;
        }
        
        // Debounce: esperar 300ms antes de hacer la petición
        autocompleteTimeout = setTimeout(() => {
          fetchSuggestions(searchTerm);
        }, 300);
      });

      // Event listener para navegación con teclado
      superheroInput.addEventListener('keydown', function(e) {
        const items = autocompleteDropdown.querySelectorAll('.autocomplete-item');
        
        if (e.key === 'ArrowDown') {
          e.preventDefault();
          currentFocus++;
          if (currentFocus >= items.length) currentFocus = 0;
          highlightItem(items);
        } else if (e.key === 'ArrowUp') {
          e.preventDefault();
          currentFocus--;
          if (currentFocus < 0) currentFocus = items.length - 1;
          highlightItem(items);
        } else if (e.key === 'Enter') {
          e.preventDefault();
          if (currentFocus >= 0 && items[currentFocus]) {
            selectSuggestion(items[currentFocus]);
          } else {
            // Si no hay sugerencia seleccionada, hacer búsqueda normal
            performSearch();
          }
        } else if (e.key === 'Escape') {
          hideAutocomplete();
        }
      });

      // Ocultar dropdown al hacer clic fuera
      document.addEventListener('click', function(e) {
        if (!e.target.closest('.autocomplete-container')) {
          hideAutocomplete();
        }
      });

      // Función para obtener sugerencias
      function fetchSuggestions(searchTerm) {
        const formData = new FormData();
        formData.append('term', searchTerm);

        fetch('/filtros/autocompletado', {
          method: 'POST',
          body: formData,
          headers: {
            'X-Requested-With': 'XMLHttpRequest'
          }
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            suggestions = data.suggestions;
            showSuggestions(suggestions);
          }
        })
        .catch(error => {
          console.error('Error en autocompletado:', error);
        });
      }

      // Función para mostrar sugerencias
      function showSuggestions(suggestions) {
        autocompleteDropdown.innerHTML = '';
        currentFocus = -1;

        if (suggestions.length === 0) {
          autocompleteDropdown.innerHTML = '<div class="autocomplete-no-results">No se encontraron coincidencias</div>';
        } else {
          suggestions.forEach((suggestion, index) => {
            const item = document.createElement('div');
            item.className = 'autocomplete-item';
            item.textContent = suggestion.name;
            item.setAttribute('data-id', suggestion.id);
            item.setAttribute('data-name', suggestion.name);
            
            item.addEventListener('click', function() {
              selectSuggestion(this);
            });
            
            autocompleteDropdown.appendChild(item);
          });
        }

        autocompleteDropdown.style.display = 'block';
      }

      // Función para resaltar item
      function highlightItem(items) {
        items.forEach((item, index) => {
          item.classList.toggle('highlighted', index === currentFocus);
        });
      }

      // Función para seleccionar sugerencia
      function selectSuggestion(item) {
        const heroName = item.getAttribute('data-name');
        superheroInput.value = heroName;
        hideAutocomplete();
        performSearch();
      }

      // Función para ocultar autocompletado
      function hideAutocomplete() {
        autocompleteDropdown.style.display = 'none';
        currentFocus = -1;
      }

      // Función para realizar búsqueda
      function performSearch() {
        const superheroName = superheroInput.value.trim();
        
        if (!superheroName) {
          showError('Por favor, ingrese un nombre de superhéroe.');
          return;
        }

        // Ocultar autocompletado
        hideAutocomplete();

        // Mostrar indicador de carga
        showLoading(true);

        // Preparar datos para enviar
        const formData = new FormData();
        formData.append('superhero', superheroName);

        // Realizar petición AJAX
        fetch('/filtros/ajax', {
          method: 'POST',
          body: formData,
          headers: {
            'X-Requested-With': 'XMLHttpRequest'
          }
        })
        .then(response => response.json())
        .then(data => {
          showLoading(false);
          
          if (data.success) {
            displayResults(data.html);
            // Agregar event listeners a los botones de PDF después de cargar los resultados
            addPdfButtonListeners();
          } else {
            showError(data.message);
          }
        })
        .catch(error => {
          showLoading(false);
          console.error('Error:', error);
          showError('Error en la conexión. Por favor, intente nuevamente.');
        });
      }

      // Event listener para el formulario
      searchForm.addEventListener('submit', function(e) {
        e.preventDefault();
        performSearch();
      });

      function showLoading(show) {
        if (show) {
          searchText.textContent = 'Buscando...';
          loadingSpinner.classList.remove('d-none');
          searchBtn.disabled = true;
        } else {
          searchText.textContent = 'Buscar';
          loadingSpinner.classList.add('d-none');
          searchBtn.disabled = false;
        }
      }

      function displayResults(html) {
        searchResults.innerHTML = html;
      }

      function showError(message) {
        searchResults.innerHTML = `
          <div class="alert alert-danger">
            <strong>Error:</strong> ${message}
          </div>
        `;
      }

      // Función para agregar event listeners a los botones de PDF
      function addPdfButtonListeners() {
        const pdfButtons = document.querySelectorAll('.btn-generar-pdf');
        
        pdfButtons.forEach(button => {
          button.addEventListener('click', function() {
            const heroId = this.getAttribute('data-hero-id');
            const heroName = this.getAttribute('data-hero-name');
            
            if (!heroId) {
              alert('Error: No se pudo obtener el ID del superhéroe');
              return;
            }
            
            // Cambiar el texto del botón para mostrar que se está procesando
            const originalContent = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generando PDF...';
            this.disabled = true;
            
            // Crear un enlace temporal para descargar el PDF
            const downloadLink = document.createElement('a');
            downloadLink.href = `/filtros/generarPDFIndividual/${heroId}`;
            downloadLink.target = '_blank';
            downloadLink.style.display = 'none';
            document.body.appendChild(downloadLink);
            downloadLink.click();
            document.body.removeChild(downloadLink);
            
            // Restaurar el botón después de un breve retraso
            setTimeout(() => {
              this.innerHTML = originalContent;
              this.disabled = false;
            }, 2000);
          });
        });
      }

      // Agregar event listeners iniciales si ya hay resultados en la página
      addPdfButtonListeners();
    });
  </script>
</body>
</html>