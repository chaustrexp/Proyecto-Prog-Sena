<?php
require_once __DIR__ . '/../../auth/check_auth.php';
$pageTitle = 'Mis Fichas - Instructor';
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
                    📚 Mis Fichas
                </h1>
                <p style="font-size: 16px; color: #2e7d32; font-weight: 500; margin: 0;">
                    Listado de tus grupos y programas vinculados.
                </p>
            </div>

            <!-- Elemento decorativo -->
            <div style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: rgba(255, 255, 255, 0.4); border-radius: 50%;"></div>
        </div>
        
        <div class="content-card">
            <?php if (count($fichas) > 0): ?>
                <div class="fichas-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 24px;">
                    <?php foreach ($fichas as $ficha): ?>
                        <div class="ficha-card-premium" style="background: white; border-radius: 20px; border: 1px solid #e2e8f0; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05); transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); display: flex; flex-direction: column; gap: 16px; cursor: default;"
                             onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04)'; this.style.borderColor='#39A900';"
                             onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 25px -5px rgba(0, 0, 0, 0.05)'; this.style.borderColor='#e2e8f0';">
                            
                            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                                <div>
                                    <span style="font-size: 11px; font-weight: 800; color: #39A900; background: #f0fdf4; padding: 4px 10px; border-radius: 8px; text-transform: uppercase;">Ficha Asignada</span>
                                    <h3 style="font-size: 24px; font-weight: 900; color: #0f172a; margin: 8px 0 4px; letter-spacing: -0.5px;">#<?php echo htmlspecialchars($ficha['fich_numero']); ?></h3>
                                </div>
                                <div style="background: #f8fafc; color: #64748b; padding: 12px; border-radius: 12px;">
                                    <i data-lucide="book-open" style="width: 24px; height: 24px;"></i>
                                </div>
                            </div>
                            
                            <div style="border-bottom: 1px dashed #e2e8f0; padding-bottom: 16px;">
                                <h4 style="font-size: 15px; font-weight: 700; color: #334155; margin: 0 0 8px; line-height: 1.4;"><?php echo htmlspecialchars($ficha['prog_denominacion']); ?></h4>
                                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                    <span style="background: #f1f5f9; color: #64748b; font-size: 11px; font-weight: 700; padding: 4px 8px; border-radius: 6px;"><i data-lucide="sun" style="width: 12px; display: inline; margin-right: 4px; vertical-align: middle;"></i><?php echo htmlspecialchars($ficha['fich_jornada']); ?></span>
                                    <span style="background: #fef2f2; color: #ef4444; font-size: 11px; font-weight: 700; padding: 4px 8px; border-radius: 6px;"><i data-lucide="tag" style="width: 12px; display: inline; margin-right: 4px; vertical-align: middle;"></i><?php echo htmlspecialchars($ficha['prog_tipo']); ?></span>
                                </div>
                            </div>
                            
                            <div style="display: flex; flex-direction: column; gap: 10px; margin-top: auto;">
                                <div style="display: flex; justify-content: space-between; align-items: center; font-size: 13px;">
                                    <span style="color: #64748b; font-weight: 600;"><i data-lucide="users" style="width: 14px; display: inline; margin-right: 6px; vertical-align: middle;"></i>Coordinación:</span>
                                    <span style="color: #1e293b; font-weight: 700; text-align: right; max-width: 160px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?php echo htmlspecialchars($ficha['coord_nombre']); ?>"><?php echo htmlspecialchars($ficha['coord_nombre']); ?></span>
                                </div>
                                <div style="display: flex; justify-content: space-between; align-items: center; font-size: 13px;">
                                    <span style="color: #64748b; font-weight: 600;"><i data-lucide="calendar" style="width: 14px; display: inline; margin-right: 6px; vertical-align: middle;"></i>Asignaciones:</span>
                                    <span style="color: #39A900; font-weight: 800; background: #f0fdf4; border: 1px solid #bbf7d0; padding: 2px 8px; border-radius: 6px;"><?php echo $ficha['total_asignaciones']; ?> bloques</span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <p>No tienes fichas asignadas actualmente.</p>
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
