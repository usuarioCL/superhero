<?php

namespace App\Controllers;
use CodeIgniter\Controller;
use Spipu\Html2Pdf\Html2Pdf;
use Spipu\Html2Pdf\Exception\Html2PdfException;
use Spipu\Html2Pdf\Exception\ExceptionFormatter;
class FiltrosController extends Controller
{   protected $db;
    public function __construct(){
        $this->db =  \Config\Database::connect(); //Cargar la base de datos
    }
    public function index()
    {    
       $query = "
        SELECT 
            PB.publisher_name
            FROM publisher PB
            ORDER BY PB.publisher_name ASC";
      $result = $this->db->query($query);
      $data['publishers'] = $result->getResult();

      return view('filtros', $data);
    }

    public function generarPDF()
    {
        try {
            // Obtener datos del formulario
            $editorial = $this->request->getPost('publisher');
            
            // Debug: verificar que se recibe el dato
            if (empty($editorial)) {
                throw new \Exception('No se seleccionó ningún publisher');
            }
            
            // Consultar superhéroes según el publisher seleccionado
            $query = "
                SELECT 
                    SH.id,
                    SH.superhero_name,
                    SH.full_name,
                    PB.publisher_name,
                    AL.alignment
                FROM superhero SH
                LEFT JOIN publisher PB ON SH.publisher_id = PB.id
                LEFT JOIN alignment AL ON SH.alignment_id = AL.id
                WHERE PB.publisher_name = ?
                ORDER BY SH.superhero_name ASC
                LIMIT 100";
            
            $result = $this->db->query($query, [$editorial]);
            $superheroes = $result->getResult();
            
            // Debug: verificar cantidad de resultados
            $count = count($superheroes);
            
            // Preparar datos para la vista
            $data = [
                'editorial' => $editorial,
                'superheroes' => $superheroes,
                'count' => $count,
                'estilos' => view('reportes/style'),
            ];
            
            // Generar HTML usando la vista
            $html = view('Reportes/reportePublisher', $data);
            
            // Generar el PDF usando Html2Pdf
            $html2pdf = new Html2Pdf('P', 'A4', 'es');
            $html2pdf->writeHTML($html);
            $this->response->setHeader('Content-Type', 'application/pdf');
            $html2pdf->output('superheroes_' . preg_replace('/[^a-zA-Z0-9]/', '_', $editorial) . '.pdf');
            
        } catch (Html2PdfException $e) {
            $formatter = new ExceptionFormatter($e);
            echo $formatter->getHtmlMessage();
        } catch (\Exception $e) {
            echo '<h2>Error:</h2><p>' . $e->getMessage() . '</p>';
            echo '<p><a href="/filtros">Volver al formulario</a></p>';
        }
    }



    public function generarPDFIndividual($heroId = null)
    {
        try {
            // Validar que se reciba el ID del superhéroe
            if (!$heroId) {
                $heroId = $this->request->getPost('hero_id') ?? $this->request->getGet('hero_id');
            }
            
            if (empty($heroId)) {
                throw new \Exception('No se proporcionó el ID del superhéroe');
            }
            
            // Consultar datos del superhéroe específico
            $query = "
                SELECT 
                    SH.id,
                    SH.superhero_name,
                    SH.full_name,
                    PB.publisher_name,
                    AL.alignment
                FROM superhero SH
                LEFT JOIN publisher PB ON SH.publisher_id = PB.id
                LEFT JOIN alignment AL ON SH.alignment_id = AL.id
                WHERE SH.id = ?";
            
            $result = $this->db->query($query, [$heroId]);
            $superhero = $result->getRow();
            
            if (!$superhero) {
                throw new \Exception('Superhéroe no encontrado');
            }
            
            // Consultar superpoderes del superhéroe
            $powersQuery = "
                SELECT SP.power_name
                FROM hero_power HP
                INNER JOIN superpower SP ON HP.power_id = SP.id
                WHERE HP.hero_id = ?
                ORDER BY SP.power_name ASC";
            
            $powersResult = $this->db->query($powersQuery, [$heroId]);
            $superpowers = $powersResult->getResult();
            
            // Preparar datos para la vista
            $data = [
                'superhero' => $superhero,
                'superpowers' => $superpowers,
                'estilos' => view('reportes/style'),
            ];
            
            // Generar HTML usando la vista
            $html = view('Reportes/reporteIndividual', $data);
            
            // Generar el PDF usando Html2Pdf
            $html2pdf = new Html2Pdf('P', 'A4', 'es');
            $html2pdf->writeHTML($html);
            $this->response->setHeader('Content-Type', 'application/pdf');
            $filename = 'superhero_' . preg_replace('/[^a-zA-Z0-9]/', '_', $superhero->superhero_name) . '.pdf';
            $html2pdf->output($filename);
            
        } catch (Html2PdfException $e) {
            $formatter = new ExceptionFormatter($e);
            echo $formatter->getHtmlMessage();
        } catch (\Exception $e) {
            echo '<h2>Error:</h2><p>' . $e->getMessage() . '</p>';
            echo '<p><a href="/filtros">Volver al formulario</a></p>';
        }
    }

    public function buscarAjax()
    {
        // Validar que sea una petición AJAX
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['error' => 'Solo se permiten peticiones AJAX']);
        }

        // Obtener el nombre del superhéroe desde el formulario
        $superheroName = $this->request->getPost('superhero');

        // Validar que se haya ingresado un nombre
        if (empty($superheroName)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Por favor, ingrese un nombre de superhéroe.'
            ]);
        }

        try {
            // Consulta para buscar superhéroes por nombre (parcial)
            $query = "
                SELECT 
                    SH.id,
                    SH.superhero_name,
                    SH.full_name,
                    PB.publisher_name,
                    AL.alignment
                FROM superhero SH
                LEFT JOIN publisher PB ON SH.publisher_id = PB.id
                LEFT JOIN alignment AL ON SH.alignment_id = AL.id
                WHERE SH.superhero_name LIKE ?
                ORDER BY SH.superhero_name ASC";

            // Ejecutar la consulta con el parámetro de búsqueda
            $result = $this->db->query($query, ['%' . $superheroName . '%']);
            $superheroes = $result->getResult();
            
            // Obtener superpoderes para cada superhéroe
            foreach ($superheroes as $hero) {
                $powersQuery = "
                    SELECT SP.power_name
                    FROM hero_power HP
                    INNER JOIN superpower SP ON HP.power_id = SP.id
                    WHERE HP.hero_id = ?
                    ORDER BY SP.power_name ASC
                    LIMIT 5";
                
                $powersResult = $this->db->query($powersQuery, [$hero->id]);
                $hero->superpowers = $powersResult->getResult();
            }

            // Preparar datos para la vista parcial
            $data = [
                'superheroes' => $superheroes,
                'searchTerm' => $superheroName
            ];

            // Renderizar la vista parcial
            $html = view('partials/tabla_superheroes', $data);

            // Retornar respuesta JSON con el HTML renderizado
            return $this->response->setJSON([
                'success' => true,
                'html' => $html,
                'count' => count($superheroes),
                'searchTerm' => $superheroName
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error en la búsqueda: ' . $e->getMessage()
            ]);
        }
    }

    public function autocompletado()
    {
        // Validar que sea una petición AJAX
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['error' => 'Solo se permiten peticiones AJAX']);
        }

        // Obtener el término de búsqueda
        $searchTerm = $this->request->getPost('term') ?? $this->request->getGet('term');

        // Validar que haya al menos 2 caracteres
        if (empty($searchTerm) || strlen($searchTerm) < 2) {
            return $this->response->setJSON([
                'success' => true,
                'suggestions' => []
            ]);
        }

        try {
            // Consulta para obtener nombres de superhéroes que coincidan
            $query = "
                SELECT 
                    SH.id,
                    SH.superhero_name
                FROM superhero SH
                WHERE SH.superhero_name LIKE ?
                ORDER BY SH.superhero_name ASC
                LIMIT 10";

            $result = $this->db->query($query, ['%' . $searchTerm . '%']);
            $heroes = $result->getResult();

            // Preparar las sugerencias
            $suggestions = array_map(function($hero) {
                return [
                    'id' => $hero->id,
                    'name' => $hero->superhero_name
                ];
            }, $heroes);

            return $this->response->setJSON([
                'success' => true,
                'suggestions' => $suggestions
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error en la búsqueda: ' . $e->getMessage()
            ]);
        }
    }

    public function reporteGender()
    {
        // Mostrar la vista del formulario de reporte por género
        return view('reporteGender');
    }

    public function generarPDFGender()
    {
        try {
            // Obtener datos del formulario
            $generos = $this->request->getPost('generos');
            $minimo = (int) $this->request->getPost('minimo');
            $maximo = (int) $this->request->getPost('maximo');
            
            // Validaciones
            if (empty($generos)) {
                throw new \Exception('Debe seleccionar al menos un género');
            }
            
            if ($minimo < 1 || $maximo < 1) {
                throw new \Exception('Los límites deben ser mayor a 0');
            }
            
            if ($minimo > $maximo) {
                throw new \Exception('El límite mínimo no puede ser mayor al máximo');
            }
            
            // Preparar la consulta SQL
            $placeholders = str_repeat('?,', count($generos) - 1) . '?';
            
            $query = "
                SELECT 
                    SH.id,
                    SH.superhero_name,
                    SH.full_name,
                    G.gender,
                    PB.publisher_name,
                    AL.alignment
                FROM superhero SH
                LEFT JOIN gender G ON SH.gender_id = G.id
                LEFT JOIN publisher PB ON SH.publisher_id = PB.id
                LEFT JOIN alignment AL ON SH.alignment_id = AL.id
                WHERE G.gender IN ($placeholders)
                ORDER BY G.gender ASC, SH.superhero_name ASC
                LIMIT ?, ?";
            
            // Preparar parámetros (géneros + offset + limit)
            $params = array_merge($generos, [$minimo - 1, $maximo - $minimo + 1]);
            
            $result = $this->db->query($query, $params);
            $superheroes = $result->getResult();
            
            // Traducir nombres de géneros para mostrar
            $generosTexto = array_map(function($genero) {
                switch($genero) {
                    case 'Male': return 'Masculino';
                    case 'Female': return 'Femenino';
                    case 'N/A':
                    case '-': return 'No especificado';
                    default: return $genero;
                }
            }, $generos);
            
            // Preparar datos para la vista
            $data = [
                'superheroes' => $superheroes,
                'generos' => $generosTexto,
                'minimo' => $minimo,
                'maximo' => $maximo,
                'estilos' => view('reportes/style'),
            ];
            
            // Generar HTML usando la vista
            $html = view('Reportes/reporteGender', $data);
            
            // Generar el PDF usando Html2Pdf
            $html2pdf = new Html2Pdf('P', 'A4', 'es');
            $html2pdf->writeHTML($html);
            $this->response->setHeader('Content-Type', 'application/pdf');
            
            // Nombre del archivo
            $generosFileName = str_replace(['Masculino', 'Femenino', 'No especificado'], ['M', 'F', 'N'], implode('_', $generosTexto));
            $filename = 'superheroes_genero_' . $generosFileName . '_' . date('Y-m-d') . '.pdf';
            
            $html2pdf->output($filename);
            
        } catch (Html2PdfException $e) {
            $formatter = new ExceptionFormatter($e);
            echo $formatter->getHtmlMessage();
        } catch (\Exception $e) {
            echo '<div class="container mt-5">';
            echo '<div class="alert alert-danger">';
            echo '<h4>❌ Error al generar el reporte</h4>';
            echo '<p><strong>Detalle:</strong> ' . $e->getMessage() . '</p>';
            echo '<a href="/filtros/reporteGender" class="btn btn-primary">⬅️ Volver al formulario</a>';
            echo '</div>';
            echo '</div>';
        }
    }

    public function reportePublisher()
    {
        // Mostrar la vista del formulario de reporte por publisher con gráfico
        return view('reportePublisher');
    }

    public function getPublishersData()
    {
        try {
            // Validar que sea una petición AJAX
            if (!$this->request->isAJAX()) {
                return $this->response->setJSON(['error' => 'Solo se permiten peticiones AJAX']);
            }

            // Consultar publishers con conteo de superhéroes
            $query = "
                SELECT 
                    PB.publisher_name,
                    COUNT(SH.id) as total_heroes
                FROM publisher PB
                LEFT JOIN superhero SH ON PB.id = SH.publisher_id
                GROUP BY PB.id, PB.publisher_name
                HAVING COUNT(SH.id) > 0
                ORDER BY total_heroes DESC, PB.publisher_name ASC";
            
            $result = $this->db->query($query);
            $publishers = $result->getResult();
            
            return $this->response->setJSON([
                'success' => true,
                'publishers' => $publishers
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al obtener datos: ' . $e->getMessage()
            ]);
        }
    }

    public function generarPDFPublisher()
    {
        try {
            // Obtener datos del formulario
            $publishers = $this->request->getPost('publishers');
            
            // Validaciones
            if (empty($publishers)) {
                throw new \Exception('Debe seleccionar al menos una editorial');
            }
            
            // Preparar la consulta SQL
            $placeholders = str_repeat('?,', count($publishers) - 1) . '?';
            
            $query = "
                SELECT 
                    SH.id,
                    SH.superhero_name,
                    SH.full_name,
                    G.gender,
                    PB.publisher_name,
                    AL.alignment
                FROM superhero SH
                LEFT JOIN gender G ON SH.gender_id = G.id
                LEFT JOIN publisher PB ON SH.publisher_id = PB.id
                LEFT JOIN alignment AL ON SH.alignment_id = AL.id
                WHERE PB.publisher_name IN ($placeholders)
                ORDER BY PB.publisher_name ASC, SH.superhero_name ASC";
            
            $result = $this->db->query($query, $publishers);
            $superheroes = $result->getResult();
            
            // Preparar datos para la vista
            $data = [
                'superheroes' => $superheroes,
                'publishers' => $publishers,
                'estilos' => view('reportes/style'),
            ];
            
            // Generar HTML usando la vista
            $html = view('Reportes/reporteMultiPublisher', $data);
            
            // Generar el PDF usando Html2Pdf
            $html2pdf = new Html2Pdf('P', 'A4', 'es');
            $html2pdf->writeHTML($html);
            $this->response->setHeader('Content-Type', 'application/pdf');
            
            // Nombre del archivo
            $publishersFileName = str_replace(' ', '_', implode('_', array_slice($publishers, 0, 3)));
            if (count($publishers) > 3) {
                $publishersFileName .= '_y_mas';
            }
            $filename = 'superheroes_publishers_' . $publishersFileName . '_' . date('Y-m-d') . '.pdf';
            
            $html2pdf->output($filename);
            
        } catch (Html2PdfException $e) {
            $formatter = new ExceptionFormatter($e);
            echo $formatter->getHtmlMessage();
        } catch (\Exception $e) {
            echo '<div class="container mt-5">';
            echo '<div class="alert alert-danger">';
            echo '<h4>Error al generar el reporte</h4>';
            echo '<p><strong>Detalle:</strong> ' . $e->getMessage() . '</p>';
            echo '<a href="/filtros/reportePublisher" class="btn btn-primary">Volver al formulario</a>';
            echo '</div>';
            echo '</div>';
        }
    }

    public function reporteWeight()
    {
        // Mostrar la vista del análisis de peso por editorial
        return view('reporteWeight');
    }

    public function getWeightData()
    {
        try {
            // Validar que sea una petición AJAX
            if (!$this->request->isAJAX()) {
                return $this->response->setJSON(['error' => 'Solo se permiten peticiones AJAX']);
            }

            // Consultar peso promedio por editorial con filtros estrictos
            $query = "
                SELECT 
                    p.publisher_name,
                    COUNT(s.id) as total_heroes,
                    AVG(s.weight_kg) as peso_promedio,
                    MIN(s.weight_kg) as peso_min,
                    MAX(s.weight_kg) as peso_max
                FROM publisher p
                INNER JOIN superhero s ON p.id = s.publisher_id
                WHERE s.weight_kg IS NOT NULL 
                    AND s.weight_kg BETWEEN 10 AND 500
                    AND p.publisher_name IS NOT NULL 
                    AND p.publisher_name != ''
                    AND TRIM(p.publisher_name) != ''
                GROUP BY p.id, p.publisher_name
                HAVING COUNT(s.id) >= 2
                ORDER BY peso_promedio DESC";
            
            $result = $this->db->query($query);
            $publishers = $result->getResult();
            
            return $this->response->setJSON([
                'success' => true,
                'publishers' => $publishers
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al obtener datos de peso: ' . $e->getMessage()
            ]);
        }
    }

    public function generarPDFWeight()
    {
        try {
            // Consultar datos de peso promedio por editorial con filtros estrictos
            $query = "
                SELECT 
                    p.publisher_name,
                    COUNT(s.id) as total_heroes,
                    AVG(s.weight_kg) as peso_promedio,
                    MIN(s.weight_kg) as peso_min,
                    MAX(s.weight_kg) as peso_max
                FROM publisher p
                INNER JOIN superhero s ON p.id = s.publisher_id
                WHERE s.weight_kg IS NOT NULL 
                    AND s.weight_kg BETWEEN 10 AND 500
                    AND p.publisher_name IS NOT NULL 
                    AND p.publisher_name != ''
                    AND TRIM(p.publisher_name) != ''
                GROUP BY p.id, p.publisher_name
                HAVING COUNT(s.id) >= 2
                ORDER BY peso_promedio DESC";
            
            $result = $this->db->query($query);
            $publishers = $result->getResult();
            
            // Calcular estadísticas generales
            $totalHeroes = 0;
            $sumaPesosTotal = 0;
            
            foreach ($publishers as $pub) {
                $totalHeroes += $pub->total_heroes;
                $sumaPesosTotal += ($pub->peso_promedio * $pub->total_heroes);
            }
            
            $pesoPromedioGeneral = $totalHeroes > 0 ? round($sumaPesosTotal / $totalHeroes, 1) : 0;
            
            // Preparar datos para la vista
            $data = [
                'publishers' => $publishers,
                'totalHeroes' => $totalHeroes,
                'pesoPromedioGeneral' => $pesoPromedioGeneral,
                'estilos' => view('reportes/style'),
            ];
            
            // Generar HTML usando la vista
            $html = view('Reportes/reporteWeight', $data);
            
            // Generar el PDF usando Html2Pdf
            $html2pdf = new Html2Pdf('P', 'A4', 'es');
            $html2pdf->writeHTML($html);
            $this->response->setHeader('Content-Type', 'application/pdf');
            
            // Nombre del archivo
            $filename = 'analisis_peso_editoriales_' . date('Y-m-d') . '.pdf';
            
            $html2pdf->output($filename);
            
        } catch (Html2PdfException $e) {
            $formatter = new ExceptionFormatter($e);
            echo $formatter->getHtmlMessage();
        } catch (\Exception $e) {
            echo '<div class="container mt-5">';
            echo '<div class="alert alert-danger">';
            echo '<h4>Error al generar el reporte de peso</h4>';
            echo '<p><strong>Detalle:</strong> ' . $e->getMessage() . '</p>';
            echo '<a href="/filtros/reporteWeight" class="btn btn-primary">Volver al análisis</a>';
            echo '</div>';
            echo '</div>';
        }
    }
    
}