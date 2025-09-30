<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Filtros</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        
        <!-- Header -->
        <div class="text-center mb-5">
          <h1 class="display-6 fw-light text-dark">Filtros</h1>
          <p class="text-muted">Genera reportes y busca superhéroes</p>
        </div>

        <!-- PDF Generator Form -->
        <div class="card shadow-sm border-0 mb-5">
          <div class="card-body p-4">
            <h5 class="card-title mb-3">Generar PDF por Publisher</h5>
            <form method="post" action="/filtros/generarPDF">
              <div class="mb-3">
                <label for="publisher" class="form-label text-muted">Publisher</label>
                <select class="form-select border-0 bg-light" id="publisher" name="publisher" required>
                    <option value="">Seleccione un publisher</option>
                    <?php foreach ($publishers as $publisher): ?>
                    <option value="<?= esc($publisher->publisher_name) ?>"><?= esc($publisher->publisher_name) ?></option>
                    <?php endforeach; ?>
                </select>
              </div>
              <button type="submit" class="btn btn-dark btn-sm px-4">Generar PDF</button>
            </form>
          </div>
        </div>
        
        <!-- Advanced Reports -->
        <div class="card shadow-sm border-0 mb-5">
          <div class="card-body p-4">
            <h5 class="card-title mb-2">Reportes Avanzados</h5>
            <p class="text-muted mb-4">Genera reportes personalizados con análisis gráficos</p>
            <div class="row g-3">
              <div class="col-md-4">
                <a href="/filtros/reporteGender" class="btn btn-outline-dark btn-sm w-100">
                  <i class="fas fa-venus-mars me-2"></i>Por Género
                </a>
              </div>
              <div class="col-md-4">
                <a href="/filtros/reportePublisher" class="btn btn-outline-dark btn-sm w-100">
                  <i class="fas fa-building me-2"></i>Por Publisher
                </a>
              </div>
              <div class="col-md-4">
                <a href="/filtros/reporteWeight" class="btn btn-outline-dark btn-sm w-100">
                  <i class="fas fa-weight me-2"></i>Por Peso
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- Superhero Search -->
        <div class="card shadow-sm border-0 mb-4">
          <div class="card-body p-4">
            <h5 class="card-title mb-3">Buscar Superhéroes</h5>
            <form id="searchForm">
              <div class="input-group">
                <div class="position-relative flex-grow-1">
                  <input type="text" class="form-control border-0 bg-light" id="superhero" name="superhero" 
                         placeholder="Nombre del superhéroe..." autocomplete="off">
                  <div id="autocompleteDropdown" class="position-absolute w-100 bg-white shadow-sm border rounded-bottom" 
                       style="top: 100%; z-index: 1000; display: none; max-height: 300px; overflow-y: auto;"></div>
                </div>
                <button type="submit" class="btn btn-dark" id="searchBtn">
                  <span id="searchText">Buscar</span>
                  <span id="loadingSpinner" class="spinner-border spinner-border-sm d-none ms-2" role="status"></span>
                </button>
              </div>
            </form>
          </div>
        </div>

        <!-- Search Results -->
        <div class="card shadow-sm border-0">
          <div class="card-body p-4">
            <h5 class="card-title mb-3">Resultados</h5>
            <div id="searchResults">
              <?php if (isset($superheroes)): ?>
                <?= view('partials/tabla_superheroes', ['superheroes' => $superheroes, 'searchTerm' => $searchTerm ?? '']) ?>
              <?php else: ?>
                <p class="text-muted text-center py-4">Ingrese un término de búsqueda para ver los resultados</p>
              <?php endif; ?>
            </div>
          </div>
        </div>

      </div>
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
        
        clearTimeout(autocompleteTimeout);
        
        if (searchTerm.length < 2) {
          hideAutocomplete();
          return;
        }
        
        autocompleteTimeout = setTimeout(() => {
          fetchSuggestions(searchTerm);
        }, 300);
      });

      superheroInput.addEventListener('keydown', function(e) {
        const items = autocompleteDropdown.querySelectorAll('.list-group-item');
        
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
            performSearch();
          }
        } else if (e.key === 'Escape') {
          hideAutocomplete();
        }
      });

      document.addEventListener('click', function(e) {
        if (!e.target.closest('.position-relative')) {
          hideAutocomplete();
        }
      });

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

      function showSuggestions(suggestions) {
        autocompleteDropdown.innerHTML = '';
        currentFocus = -1;

        if (suggestions.length === 0) {
          autocompleteDropdown.innerHTML = '<div class="p-3 text-muted fst-italic">No se encontraron coincidencias</div>';
        } else {
          const listGroup = document.createElement('div');
          listGroup.className = 'list-group list-group-flush';
          
          suggestions.forEach((suggestion, index) => {
            const item = document.createElement('button');
            item.className = 'list-group-item list-group-item-action border-0';
            item.textContent = suggestion.name;
            item.setAttribute('data-id', suggestion.id);
            item.setAttribute('data-name', suggestion.name);
            item.type = 'button';
            
            item.addEventListener('click', function() {
              selectSuggestion(this);
            });
            
            listGroup.appendChild(item);
          });
          
          autocompleteDropdown.appendChild(listGroup);
        }

        autocompleteDropdown.style.display = 'block';
      }

      function highlightItem(items) {
        items.forEach((item, index) => {
          if (index === currentFocus) {
            item.classList.add('active');
          } else {
            item.classList.remove('active');
          }
        });
      }

      function selectSuggestion(item) {
        const heroName = item.getAttribute('data-name');
        superheroInput.value = heroName;
        hideAutocomplete();
        performSearch();
      }

      function hideAutocomplete() {
        autocompleteDropdown.style.display = 'none';
        currentFocus = -1;
      }

      function performSearch() {
        const superheroName = superheroInput.value.trim();
        
        if (!superheroName) {
          showError('Por favor, ingrese un nombre de superhéroe.');
          return;
        }

        hideAutocomplete();
        showLoading(true);

        const formData = new FormData();
        formData.append('superhero', superheroName);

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
          <div class="alert alert-danger border-0">
            <strong>Error:</strong> ${message}
          </div>
        `;
      }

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
            
            const originalContent = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generando...';
            this.disabled = true;
            
            const downloadLink = document.createElement('a');
            downloadLink.href = `/filtros/generarPDFIndividual/${heroId}`;
            downloadLink.target = '_blank';
            downloadLink.style.display = 'none';
            document.body.appendChild(downloadLink);
            downloadLink.click();
            document.body.removeChild(downloadLink);
            
            setTimeout(() => {
              this.innerHTML = originalContent;
              this.disabled = false;
            }, 2000);
          });
        });
      }

      addPdfButtonListeners();
    });
  </script>
</body>
</html>