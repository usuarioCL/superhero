<page backtop="15mm" backbottom="15mm" backleft="15mm" backright="15mm">
    <?= $estilos ?>
    
    <div class="header">
        <h1>ANÁLISIS DE PESO POR EDITORIAL 2025</h1>
        <div class="report-info">
            <p><strong>Total editoriales analizadas:</strong> <?= count($publishers) ?></p>
            <p><strong>Total superhéroes con peso registrado:</strong> <?= $totalHeroes ?></p>
            <p><strong>Peso promedio general:</strong> <?= $pesoPromedioGeneral ?> kg</p>
            <p><strong>Fecha de generación:</strong> <?= date('d/m/Y H:i:s') ?></p>
        </div>
    </div>

    <?php if (empty($publishers)): ?>
        <div class="no-data">
            <h3>No se encontraron datos de peso</h3>
            <p>No hay superhéroes con información de peso registrada en el sistema.</p>
        </div>
    <?php else: ?>
        <!-- Ranking de Editoriales por Peso Promedio -->
        <div class="summary-section">
            <h3>RANKING POR PESO PROMEDIO (MAYOR A MENOR)</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 10%;">Ranking</th>
                        <th style="width: 35%;">Editorial</th>
                        <th style="width: 15%;">Peso Promedio</th>
                        <th style="width: 15%;">Superhéroes</th>
                        <th style="width: 12.5%;">Peso Mín.</th>
                        <th style="width: 12.5%;">Peso Máx.</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $ranking = 1; ?>
                    <?php foreach ($publishers as $publisher): ?>
                        <tr class="<?= $ranking % 2 == 0 ? 'even' : 'odd' ?>">
                            <td class="text-center">
                                <?php 
                                    if ($ranking == 1) echo '🥇 #1';
                                    elseif ($ranking == 2) echo '🥈 #2';
                                    elseif ($ranking == 3) echo '🥉 #3';
                                    else echo '#' . $ranking;
                                ?>
                            </td>
                            <td><strong><?= htmlspecialchars($publisher->publisher_name) ?></strong></td>
                            <td class="text-center">
                                <strong><?= number_format($publisher->peso_promedio, 1) ?> kg</strong>
                            </td>
                            <td class="text-center"><?= $publisher->total_heroes ?></td>
                            <td class="text-center"><?= number_format($publisher->peso_min, 1) ?> kg</td>
                            <td class="text-center"><?= number_format($publisher->peso_max, 1) ?> kg</td>
                        </tr>
                        <?php $ranking++; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Análisis Estadístico -->
        <div class="summary-section">
            <h3>ANÁLISIS ESTADÍSTICO DETALLADO</h3>
            
            <!-- Top 3 Editoriales -->
            <h4>Top 3 Editoriales con Mayor Peso Promedio</h4>
            <table class="table">
                <thead>
                    <tr>
                        <th>Posición</th>
                        <th>Editorial</th>
                        <th>Peso Promedio</th>
                        <th>Diferencia con Promedio General</th>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($i = 0; $i < min(3, count($publishers)); $i++): ?>
                        <?php 
                            $publisher = $publishers[$i];
                            $diferencia = $publisher->peso_promedio - $pesoPromedioGeneral;
                            $signo = $diferencia >= 0 ? '+' : '';
                        ?>
                        <tr>
                            <td class="text-center">
                                <?php 
                                    if ($i == 0) echo '🥇 1°';
                                    elseif ($i == 1) echo '🥈 2°';
                                    else echo '🥉 3°';
                                ?>
                            </td>
                            <td><?= htmlspecialchars($publisher->publisher_name) ?></td>
                            <td class="text-center"><?= number_format($publisher->peso_promedio, 1) ?> kg</td>
                            <td class="text-center">
                                <?= $signo . number_format($diferencia, 1) ?> kg
                            </td>
                        </tr>
                    <?php endfor; ?>
                </tbody>
            </table>

            <!-- Distribución por Rangos de Peso -->
            <h4>Distribución de Editoriales por Rangos de Peso Promedio</h4>
            <?php 
                $rangos = [
                    'Muy Ligero (< 70 kg)' => 0,
                    'Ligero (70-85 kg)' => 0,
                    'Medio (85-100 kg)' => 0,
                    'Pesado (100-120 kg)' => 0,
                    'Muy Pesado (> 120 kg)' => 0
                ];
                
                foreach ($publishers as $pub) {
                    $peso = $pub->peso_promedio;
                    if ($peso < 70) $rangos['Muy Ligero (< 70 kg)']++;
                    elseif ($peso < 85) $rangos['Ligero (70-85 kg)']++;
                    elseif ($peso < 100) $rangos['Medio (85-100 kg)']++;
                    elseif ($peso < 120) $rangos['Pesado (100-120 kg)']++;
                    else $rangos['Muy Pesado (> 120 kg)']++;
                }
            ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Rango de Peso</th>
                        <th>Cantidad de Editoriales</th>
                        <th>Porcentaje</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rangos as $rango => $cantidad): ?>
                        <tr>
                            <td><?= $rango ?></td>
                            <td class="text-center"><?= $cantidad ?></td>
                            <td class="text-center"><?= round(($cantidad / count($publishers)) * 100, 1) ?>%</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Datos Curiosos -->
        <div class="summary-section">
            <h3>DATOS CURIOSOS</h3>
            <?php 
                $masLigera = end($publishers);
                $masPesada = $publishers[0];
                $diferenciaTotalPeso = $masPesada->peso_promedio - $masLigera->peso_promedio;
            ?>
            <ul style="font-size: 12px; line-height: 1.6;">
                <li><strong>Editorial más pesada:</strong> <?= htmlspecialchars($masPesada->publisher_name) ?> 
                    (<?= number_format($masPesada->peso_promedio, 1) ?> kg promedio)</li>
                <li><strong>Editorial más ligera:</strong> <?= htmlspecialchars($masLigera->publisher_name) ?> 
                    (<?= number_format($masLigera->peso_promedio, 1) ?> kg promedio)</li>
                <li><strong>Diferencia entre extremos:</strong> <?= number_format($diferenciaTotalPeso, 1) ?> kg</li>
                <li><strong>Editorial con más variedad de pesos:</strong> 
                    <?php 
                        $mayorVariedad = $publishers[0];
                        $mayorRango = 0;
                        foreach ($publishers as $pub) {
                            $rango = $pub->peso_max - $pub->peso_min;
                            if ($rango > $mayorRango) {
                                $mayorRango = $rango;
                                $mayorVariedad = $pub;
                            }
                        }
                        echo htmlspecialchars($mayorVariedad->publisher_name) . ' (Rango: ' . number_format($mayorRango, 1) . ' kg)';
                    ?>
                </li>
            </ul>
        </div>
    <?php endif; ?>

    <div class="footer">
        <p>Sistema de Gestión de Superhéroes | Análisis de Peso por Editorial | Reporte generado automáticamente</p>
    </div>
</page>