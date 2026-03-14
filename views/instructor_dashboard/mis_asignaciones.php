<?php
require_once __DIR__ . '/../../auth/check_auth.php';
$pageTitle = 'Mis Asignaciones - Instructor';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_PATH; ?>assets/css/styles.css">
    <link rel="stylesheet" href="<?php echo BASE_PATH; ?>assets/css/theme-enhanced.css">
</head>
<body>
    <?php include __DIR__ . '/../layout/header.php'; ?>
    <?php include __DIR__ . '/../layout/sidebar.php'; ?>
    
    <div class="main-content sena-enhanced-theme">
        <!-- Header Premium con Filtro -->
        <div style="background: linear-gradient(135deg, #e8f5e9 0%, #c3e6cb 100%); padding: 32px; border-radius: 24px; border: 1px solid #a5d6a7; margin-bottom: 32px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; position: relative; overflow: hidden;">
            <div style="position: relative; z-index: 2;">
                <h1 style="font-size: 32px; font-weight: 800; color: #1b5e20; margin: 0 0 8px; letter-spacing: -1px;">
                    📅 Mis Asignaciones
                </h1>
                <p style="font-size: 16px; color: #2e7d32; font-weight: 500; margin: 0;">
                    Cronograma completo y seguimiento de tus labores académicas.
                </p>
            </div>

            <!-- Elemento decorativo -->
            <div style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: rgba(255, 255, 255, 0.4); border-radius: 50%;"></div>
        </div>
        
        <div class="content-card">
            <?php if (count($asignaciones) > 0): ?>
                <div class="asignaciones-list" style="display: flex; flex-direction: column; gap: 16px;">
                    <?php foreach ($asignaciones as $asig): ?>
                        <div class="asignacion-card-premium" style="background: white; border-radius: 20px; border: 1px solid #e2e8f0; padding: 24px; box-shadow: 0 4px 15px -3px rgba(0, 0, 0, 0.05); display: flex; align-items: stretch; gap: 24px; transition: all 0.3s ease;"
                             onmouseover="this.style.transform='translateX(6px)'; this.style.borderColor='#39A900'; this.style.boxShadow='0 10px 25px -5px rgba(57, 169, 0, 0.1)';"
                             onmouseout="this.style.transform='translateX(0)'; this.style.borderColor='#e2e8f0'; this.style.boxShadow='0 4px 15px -3px rgba(0, 0, 0, 0.05)';">
                            
                            <div style="min-width: 140px; border-right: 1px dashed #cbd5e1; padding-right: 24px; display: flex; flex-direction: column; justify-content: center; text-align: center;">
                                <?php 
                                $fecha = new DateTime($asig['asig_fecha_ini']);
                                $fechaFin = new DateTime($asig['asig_fecha_fin']);
                                ?>
                                <span style="font-size: 13px; font-weight: 800; color: #39A900; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;"><?php echo $fecha->format('M'); ?></span>
                                <span style="font-size: 32px; font-weight: 900; color: #0f172a; line-height: 1;"><?php echo $fecha->format('d'); ?></span>
                                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-top: 8px; background: #f1f5f9; padding: 4px 8px; border-radius: 6px;"><?php echo $fecha->format('H:i'); ?> - <?php echo $fechaFin->format('H:i'); ?></span>
                            </div>

                            <div style="flex-grow: 1; display: flex; flex-direction: column; justify-content: center;">
                                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                                    <h3 style="font-size: 18px; font-weight: 800; color: #1e293b; margin: 0;">Ficha <?php echo htmlspecialchars($asig['fich_numero']); ?></h3>
                                    <span style="background: #f0fdf4; color: #166534; font-size: 11px; font-weight: 800; padding: 4px 12px; border-radius: 12px; border: 1px solid #dcfce7;">Asignado</span>
                                </div>
                                <p style="font-size: 14px; color: #475569; margin: 0 0 12px; font-weight: 600;"><?php echo htmlspecialchars($asig['prog_denominacion']); ?></p>
                                
                                <div style="display: flex; gap: 16px; flex-wrap: wrap;">
                                    <div style="display: flex; align-items: center; gap: 6px; font-size: 13px; color: #64748b;">
                                        <i data-lucide="book-open" style="width: 16px; color: #39A900;"></i>
                                        <span title="<?php echo htmlspecialchars($asig['comp_nombre_unidad_competencia']); ?>" style="max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?php echo htmlspecialchars($asig['comp_nombre_corto']); ?></span>
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 6px; font-size: 13px; color: #64748b;">
                                        <i data-lucide="map-pin" style="width: 16px; color: #ef4444;"></i>
                                        <span><?php echo htmlspecialchars($asig['amb_nombre']); ?> (<?php echo htmlspecialchars($asig['sede_nombre']); ?>)</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div style="display: flex; align-items: center; padding-left: 16px;">
                                <a href="<?php echo BASE_PATH; ?>asignacion/ver/<?php echo $asig['id']; ?>" style="width: 44px; height: 44px; border-radius: 12px; background: #f8fafc; border: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: center; color: #39A900; transition: all 0.2s; text-decoration: none;" title="Ver Detalles"
                                   onmouseover="this.style.background='#39A900'; this.style.color='white'; this.style.borderColor='#39A900';"
                                   onmouseout="this.style.background='#f8fafc'; this.style.color='#39A900'; this.style.borderColor='#e2e8f0';">
                                   <i data-lucide="chevron-right"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <p>No tienes asignaciones registradas.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include __DIR__ . '/../layout/footer.php'; ?>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        if (typeof lucide !== 'undefined') lucide.createIcons();
    </script>
</body>
</html>
