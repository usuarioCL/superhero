<page backtop="15mm" backbottom="15mm" backleft="15mm" backright="15mm">
    <?= $estilos ?>
    
    <div class="header">
        <h1>REPORTE SUPERHÉROES POR GÉNERO 2025</h1>
        <div class="report-info">
            <p><strong>Géneros seleccionados:</strong> <?= implode(', ', $generos) ?></p>
            <p><strong>Total de superhéroes:</strong> <?= count($superheroes) ?></p>
            <p><strong>Fecha de generación:</strong> <?= date('d/m/Y H:i:s') ?></p>
        </div>
    </div>

    <?php if (empty($superheroes)): ?>
        <div class="no-data">
            <h3>❌ No se encontraron superhéroes</h3>
            <p>No hay superhéroes que coincidan con los criterios de búsqueda seleccionados.</p>
        </div>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 25%;">Nombre Superhéroe</th>
                    <th style="width: 25%;">Nombre Real</th>
                    <th style="width: 15%;">Género</th>
                    <th style="width: 15%;">Editorial</th>
                    <th style="width: 15%;">Alineación</th>
                </tr>
            </thead>
            <tbody>
                <?php $contador = 1; ?>
                <?php foreach ($superheroes as $hero): ?>
                    <tr class="<?= $contador % 2 == 0 ? 'even' : 'odd' ?>">
                        <td class="text-center"><?= $contador ?></td>
                        <td class="superhero-name">
                            <strong><?= htmlspecialchars($hero->superhero_name ?? 'N/A') ?></strong>
                        </td>
                        <td><?= htmlspecialchars($hero->full_name ?? 'Desconocido') ?></td>
                        <td class="text-center">
                            <?php 
                                $genderIcon = '';
                                $genderText = $hero->gender ?? 'N/A';
                                switch($genderText) {
                                    case 'Male':
                                        $genderIcon = '';
                                        $genderText = 'Masculino';
                                        break;
                                    case 'Female':
                                        $genderIcon = '';
                                        $genderText = 'Femenino';
                                        break;
                                    default:
                                        $genderIcon = '';
                                        $genderText = 'No especificado';
                                        break;
                                }
                                echo $genderIcon . ' ' . $genderText;
                            ?>
                        </td>
                        <td><?= htmlspecialchars($hero->publisher_name ?? 'N/A') ?></td>
                        <td class="text-center">
                            <?php 
                                $alignmentColor = '';
                                $alignmentText = $hero->alignment ?? 'N/A';
                                switch($alignmentText) {
                                    case 'good':
                                        $alignmentColor = 'color: #28a745;';
                                        $alignmentText = ' Bueno';
                                        break;
                                    case 'bad':
                                        $alignmentColor = 'color: #dc3545;';
                                        $alignmentText = ' Malo';
                                        break;
                                    case 'neutral':
                                        $alignmentColor = 'color: #ffc107;';
                                        $alignmentText = 'Neutral';
                                        break;
                                    default:
                                        $alignmentColor = 'color: #6c757d;';
                                        $alignmentText = ' N/A';
                                        break;
                                }
                            ?>
                            <span style="<?= $alignmentColor ?>"><?= $alignmentText ?></span>
                        </td>
                    </tr>
                    <?php $contador++; ?>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Resumen por género -->
        <div class="summary-section">
            <h3> RESUMEN POR GÉNERO</h3>
            <?php 
                $resumenGenero = [];
                foreach ($superheroes as $hero) {
                    $genero = $hero->gender ?? 'No especificado';
                    if (!isset($resumenGenero[$genero])) {
                        $resumenGenero[$genero] = 0;
                    }
                    $resumenGenero[$genero]++;
                }
            ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Género</th>
                        <th>Cantidad</th>
                        <th>Porcentaje</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($resumenGenero as $genero => $cantidad): ?>
                        <tr>
                            <td>
                                <?php 
                                    switch($genero) {
                                        case 'Male':
                                            echo ' Masculino';
                                            break;
                                        case 'Female':
                                            echo ' Femenino';
                                            break;
                                        default:
                                            echo ' No especificado';
                                            break;
                                    }
                                ?>
                            </td>
                            <td class="text-center"><?= $cantidad ?></td>
                            <td class="text-center"><?= round(($cantidad / count($superheroes)) * 100, 1) ?>%</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <div class="footer">
        <p> Sistema de Gestión de Superhéroes | Reporte generado automáticamente</p>
    </div>
</page>