
<page backtop="20mm" backbottom="20mm" backleft="10mm" backright="10mm">
    <page_header>
        <h1>Ficha de Superhéroe</h1>
        <div class="info">
            <p>Fecha de generación: <?= date('d/m/Y H:i:s') ?></p>
        </div>
    </page_header>
    <page_footer>
        <hr>
        <p class="pie">Reporte generado por: Sistema de Superhéroes - Página [[page_cu]]/[[page_nb]]</p>
    </page_footer>
    
    <div class="hero-card">
        <h2 class="hero-title"><?= htmlspecialchars($superhero->superhero_name) ?></h2>
        
        <table class="hero-details">
            <tr>
                <td class="label"><strong>Nombre del Superhéroe:</strong></td>
                <td class="value"><?= htmlspecialchars($superhero->superhero_name) ?></td>
            </tr>
            <?php if (!empty($superhero->full_name)): ?>
            <tr>
                <td class="label"><strong>Nombre Completo:</strong></td>
                <td class="value"><?= htmlspecialchars($superhero->full_name) ?></td>
            </tr>
            <?php endif; ?>
            <?php if (!empty($superhero->publisher_name)): ?>
            <tr>
                <td class="label"><strong>Editorial:</strong></td>
                <td class="value"><?= htmlspecialchars($superhero->publisher_name) ?></td>
            </tr>
            <?php endif; ?>
            <?php if (!empty($superhero->alignment)): ?>
            <tr>
                <td class="label"><strong>Alineación:</strong></td>
                <td class="value"><?= htmlspecialchars(ucfirst($superhero->alignment)) ?></td>
            </tr>
            <?php endif; ?>
            <?php if (!empty($superpowers)): ?>
            <tr>
                <td class="label"><strong>Superpoderes:</strong></td>
                <td class="value">
                    <?php 
                    $powerNames = array_map(function($power) {
                        return htmlspecialchars($power->power_name);
                    }, $superpowers);
                    echo implode(', ', $powerNames);
                    ?>
                </td>
            </tr>
            <?php endif; ?>
        </table>
    </div>
</page>

<style>
    .hero-details {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    
    .hero-details td {
        padding: 12px;
        border-bottom: 1px solid #dee2e6;
    }
    
    .hero-details .label {
        width: 40%;
        background-color: #e9ecef;
        font-weight: bold;
        color: #495057;
    }
    
    .hero-details .value {
        width: 60%;
        background-color: white;
        color: #212529;
    }
    
    .info {
        text-align: right;
        margin-bottom: 20px;
        font-style: italic;
        color: #6c757d;
    }
    
    .pie {
        text-align: center;
        font-size: 12px;
        color: #6c757d;
    }
</style>