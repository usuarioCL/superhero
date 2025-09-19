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
    
}