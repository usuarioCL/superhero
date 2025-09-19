<?php if (empty($superheroes)): ?>
    <div class="alert alert-info">
        <strong>No se encontraron resultados</strong><br>
        No se encontraron superhéroes que coincidan con "<strong><?= esc($searchTerm) ?></strong>".
    </div>
<?php else: ?>
    <div class="row">
        <?php foreach ($superheroes as $hero): ?>
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 border-0 shadow-lg" style="border-radius: 12px; border-left: 5px solid #4f46e5; transition: all 0.3s ease;">
                <div class="card-body p-4">
                    <!-- Hero Header -->
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-1 text-dark fw-bold"><?= esc($hero->superhero_name) ?></h5>
                        </div>
                        <div class="text-primary">
                            <i class="fas fa-mask fa-lg"></i>
                        </div>
                    </div>
                    
                    <!-- Divider -->
                    <hr class="my-3" style="border-color: #e5e7eb;">
                    
                    <!-- Hero Details -->
                    <div class="hero-details">
                        <?php if (!empty($hero->full_name)): ?>
                        <div class="detail-row mb-3">
                            <div class="d-flex align-items-center">
                                <div class="icon-wrapper me-3">
                                    <i class="fas fa-user text-muted"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="label text-muted small mb-1">Nombre Completo</div>
                                    <div class="value text-dark fw-medium"><?= esc($hero->full_name) ?></div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($hero->publisher_name)): ?>
                        <div class="detail-row mb-3">
                            <div class="d-flex align-items-center">
                                <div class="icon-wrapper me-3">
                                    <i class="fas fa-building text-muted"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="label text-muted small mb-1">Editorial</div>
                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25"><?= esc($hero->publisher_name) ?></span>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($hero->alignment)): ?>
                        <div class="detail-row mb-3">
                            <div class="d-flex align-items-center">
                                <div class="icon-wrapper me-3">
                                    <i class="fas fa-balance-scale text-muted"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="label text-muted small mb-1">Alineación</div>
                                    <?php 
                                    $alignmentClass = '';
                                    $alignmentBg = '';
                                    switch(strtolower($hero->alignment)) {
                                        case 'good':
                                            $alignmentClass = 'text-success';
                                            $alignmentBg = 'bg-success bg-opacity-10 border-success';
                                            break;
                                        case 'bad':
                                            $alignmentClass = 'text-danger';
                                            $alignmentBg = 'bg-danger bg-opacity-10 border-danger';
                                            break;
                                        case 'neutral':
                                            $alignmentClass = 'text-warning';
                                            $alignmentBg = 'bg-warning bg-opacity-10 border-warning';
                                            break;
                                        default:
                                            $alignmentClass = 'text-secondary';
                                            $alignmentBg = 'bg-secondary bg-opacity-10 border-secondary';
                                    }
                                    ?>
                                    <span class="badge <?= $alignmentBg ?> <?= $alignmentClass ?> border border-opacity-25">
                                        <?= esc(ucfirst($hero->alignment)) ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($hero->superpowers)): ?>
                        <div class="detail-row">
                            <div class="d-flex align-items-start">
                                <div class="icon-wrapper me-3">
                                    <i class="fas fa-magic text-muted"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="label text-muted small mb-1">Superpoderes</div>
                                    <div class="value">
                                        <?php 
                                        $powerNames = array_slice(array_map(function($power) {
                                            return esc($power->power_name);
                                        }, $hero->superpowers), 0, 3);
                                        ?>
                                        <?php foreach ($powerNames as $index => $powerName): ?>
                                            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 me-1 mb-1">
                                                <?= $powerName ?>
                                            </span>
                                        <?php endforeach; ?>
                                        <?php if (count($hero->superpowers) > 3): ?>
                                            <span class="text-muted small">+<?= count($hero->superpowers) - 3 ?> más</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Card Footer -->
                <div class="card-footer bg-transparent border-0 pt-0 pb-3 px-4">
                    <button class="btn btn-outline-primary btn-sm w-100 btn-generar-pdf" data-hero-id="<?= esc($hero->id) ?>" data-hero-name="<?= esc($hero->superhero_name) ?>"> 
                        <i class="fas fa-file-pdf"></i> Generar PDF
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    

<?php endif; ?>