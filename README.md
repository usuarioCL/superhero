# Sistema de Gestión de Superhéroes

## 🎯 Características Principales

### 🔍 **Búsqueda Avanzada**
- **Autocompletado en tiempo real** estilo Google mientras escribes
- **Búsqueda por nombre** de superhéroe con coincidencias parciales
- **Navegación con teclado** (↑↓ para navegar, Enter seleccionar, Esc cerrar)

### 📄 **Generación de PDFs Clásicos**
- **PDFs individuales** para cada superhéroe con todos sus datos
- **PDFs por editorial** con listado completo de superhéroes
- **Información completa**: datos básicos + superpoderes

### 📊 **Nuevos Reportes Avanzados** *(Rama: Tarea5-seminario)*
- **🚻 Reporte por Género**: Análisis demográfico con filtros personalizables
- **🏢 Reporte por Publisher**: Análisis con gráficos Chart.js interactivos
- **⚖️ Análisis de Peso**: Peso promedio por editorial con visualización

### 🎨 **Interfaz Moderna**
- **Diseño responsive** con Bootstrap 5.3.3
- **Gráficos interactivos** con Chart.js
- **Estadísticas en tiempo real** y análisis visual

## Base de Datos

El sistema incluye una base de datos completa con:

- **750+ superhéroes** con información detallada
- **167 superpoderes únicos** catalogados
- **25 editoriales** principales (Marvel, DC, etc.)
- **Atributos físicos** (altura, peso, colores)
- **Alineaciones morales** (Good, Bad, Neutral)



##  Instalación y Configuración

### Requisitos del Sistema

- **PHP 8.1+** con extensiones:
  - `intl`, `mbstring`, `json`
  - `mysqlnd` (para MySQL)
  - `libcurl` (para HTTP requests)
- **MySQL 8.0+**
- **Composer 2.x**
- **Servidor web** (Apache/Nginx)

### Instalación Paso a Paso

1. **Clonar el repositorio**
   ```bash
   git clone [URL_DEL_REPOSITORIO]
   cd superhero
   ```

2. **Instalar dependencias**
   ```bash
   composer install
   ```

3. **Configurar base de datos**
   ```bash
   # Copiar archivo de configuración
   cp env .env
   
   # Editar .env con tus datos de BD
   database.default.hostname = localhost
   database.default.database = superhero
   database.default.username = tu_usuario
   database.default.password = tu_password
   ```

4. **Crear y poblar base de datos**
   ```sql
   -- Ejecutar en orden:
   app/Database/01_reference_data.sql
   app/Database/02_hero_attribute.sql
   app/Database/03_hero_power.sql
   ```

5. **Configurar servidor web**
   ```apache
   # Apache Virtual Host
   <VirtualHost *:80>
       DocumentRoot "C:/ruta/al/proyecto/superhero/public"
       ServerName superhero.local
       <Directory "C:/ruta/al/proyecto/superhero/public">
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```

## 🚀 Uso del Sistema

### 🔍 Buscador de Superhéroes

1. **Autocompletado**: Escribe mínimo 2 caracteres y aparecerán sugerencias
2. **Navegación**: Usa ↑↓ para navegar, Enter para seleccionar
3. **Búsqueda directa**: Escribe el nombre completo y presiona buscar
4. **Resultados**: Se muestran en cards con información completa

### 📄 Generación de PDFs Clásicos

#### PDF Individual
- Haz clic en **"Generar PDF"** en cualquier card de superhéroe
- Se descarga automáticamente con información completa
- Incluye: datos básicos + todos los superpoderes

#### PDF por Editorial
- Selecciona una editorial del dropdown
- Haz clic en **"Generar PDF"** 
- Obtén listado completo de superhéroes de esa editorial

### 📊 Nuevos Reportes Avanzados *(Rama: Tarea5-seminario)*

#### 🚻 Reporte por Género
- **Acceso**: `/filtros/reporteGender` o desde menú principal
- **Características**:
  - Checkboxes para seleccionar géneros (Masculino, Femenino, Otros)
  - Límites personalizables (mínimo-máximo)
  - Contador dinámico de superhéroes estimados
  - PDF con resumen estadístico por género

#### 🏢 Reporte por Publisher
- **Acceso**: `/filtros/reportePublisher` o desde menú principal
- **Características**:
  - **Gráfico Chart.js** con top 10 publishers
  - **Estadísticas dinámicas** (total editoriales, superhéroes, promedio)
  - **Checklist interactivo** con contadores por editorial
  - **Controles de selección** (Seleccionar/Deseleccionar todo)
  - PDF con análisis completo por editorial y género

#### ⚖️ Análisis de Peso
- **Acceso**: `/filtros/reporteWeight` o desde menú principal
- **Características**:
  - **Gráfico de barras** ordenado de mayor a menor peso promedio
  - **Ranking visual** con medallas (🥇🥈🥉)
  - **Filtros inteligentes** (peso entre 10-500 kg, editorials válidos)
  - PDF con análisis estadístico avanzado y distribución por rangos

## Arquitectura del Sistema

### Backend (CodeIgniter 4)

```
app/
├── Controllers/
│   ├── FiltrosController.php      # Controlador principal
│   ├── ReporteController.php      # Reportes especializados
│   └── Home.php                   # Página principal
├── Models/
│   └── Superhero.php              # Modelo de datos
├── Views/
│   ├── filtros.php                # Vista principal
│   ├── partials/
│   │   └── tabla_superheroes.php  # Cards de superhéroes
│   └── Reportes/
│       ├── reporteIndividual.php  # Template PDF individual
│       ├── reportePublisher.php   # Template PDF editorial
│       └── style.php              # Estilos para PDFs
└── Config/
    ├── Routes.php                 # Configuración de rutas
    └── Database.php               # Configuración de BD
```

### Frontend (HTML5 + Bootstrap + JavaScript)

- **Bootstrap 5.3.3**: Framework CSS responsivo
- **Font Awesome 6.4.0**: Iconografía moderna
- **JavaScript Vanilla**: Sin dependencias externas para funcionalidad básica
- **Chart.js**: Gráficos interactivos *(Nuevos reportes)*
- **AJAX**: Comunicación asíncrona con backend

### APIs y Endpoints

#### Endpoints Clásicos
```php
GET  /filtros                                    # Página principal
POST /filtros/ajax                              # Búsqueda AJAX
POST /filtros/autocompletado                    # Autocompletado
POST /filtros/generarPDF                        # PDF por editorial
GET  /filtros/generarPDFIndividual/{id}         # PDF individual
```

#### Nuevos Endpoints *(Rama: Tarea5-seminario)*
```php
# Reporte por Género
GET  /filtros/reporteGender                     # Formulario de género
POST /filtros/generarPDFGender                  # PDF por género

# Reporte por Publisher
GET  /filtros/reportePublisher                  # Formulario con gráfico
GET  /filtros/getPublishersData                 # API datos para Chart.js
POST /filtros/generarPDFPublisher               # PDF multi-publisher

# Análisis de Peso
GET  /filtros/reporteWeight                     # Análisis de peso
GET  /filtros/getWeightData                     # API datos de peso
GET  /filtros/generarPDFWeight                  # PDF análisis peso
```

> **Nota**: Las funcionalidades marcadas con *(Rama: Tarea5-seminario)* están disponibles únicamente en la rama de desarrollo `Tarea5-seminario`. Para acceder a estas características, cambia a dicha rama antes de la instalación.



