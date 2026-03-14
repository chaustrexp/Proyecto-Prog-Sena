<?php
// La vista ahora es manejada por AsignacionController
// Los datos ($registro, $fichas, etc.) ya están disponibles en el scope

$userRole = $_SESSION['usuario_rol'] ?? $_SESSION['rol'] ?? '';
$isInstructor = ($userRole === 'Instructor');
$isCoordinator = ($userRole === 'Coordinador');

// Variables dinámicas para el diseño según el rol
$cardPadding = $isCoordinator ? '60px' : ($isInstructor ? '45px 60px' : '50px');
$gridGap = $isCoordinator ? '50px' : ($isInstructor ? '45px' : '40px');
$headerMargin = $isCoordinator ? '35px' : ($isInstructor ? '25px' : '30px');
$titleColor = $isInstructor ? '#1b5e20' : 'var(--slate-800)';
$iconBg = $isInstructor ? '#e8f5e9' : '#f0fdf4';
$cardShadow = $isInstructor ? '0 15px 40px rgba(0,0,0,0.04)' : '0 20px 50px rgba(0,0,0,0.06)';
$labelColor = $isInstructor ? '#64748b' : '#94a3b8';
?>

<style>
    :root {
        --sena-green: #39A900;
        --sena-dark-green: #064e3b;
        --slate-900: #0f172a;
        --slate-800: #1e293b;
        --slate-700: #334155;
        --slate-500: #64748b;
        --white: #ffffff;
    }

    .premium-detail-wrapper {
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 80px;
    }

    /* Hero */
    .detail-hero {
        background: linear-gradient(135deg, #064e3b 0%, #39A900 100%);
        padding: 80px 40px;
        color: white;
        border-radius: 0 0 50px 50px;
        position: relative;
        overflow: hidden;
    }

    .hero-container {
        max-width: 1000px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        gap: 32px;
    }

    .hero-icon-box {
        width: 100px;
        height: 100px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 2px dashed rgba(255, 255, 255, 0.3);
        border-radius: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }

    .hero-text h1 {
        font-size: 38px;
        font-weight: 950;
        margin: 0;
        letter-spacing: -1.5px;
        color: white !important;
    }

    .hero-text p { color: rgba(255,255,255,0.8); margin: 8px 0 0; font-size: 16px; font-weight: 500; }

    /* Detail card */
    .detail-card-premium {
        max-width: 1000px;
        margin: -40px auto 0;
        padding: 0 20px;
        position: relative;
        z-index: 10;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 40px;
        padding: <?php echo $cardPadding; ?>;
        box-shadow: <?php echo $cardShadow; ?>;
        border: 1px solid white;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: <?php echo $gridGap; ?>;
        margin-bottom: 40px;
    }

    .info-item { display: flex; flex-direction: column; gap: 8px; }
    .info-label { font-size: 11px; font-weight: 850; color: <?php echo $labelColor; ?>; text-transform: uppercase; letter-spacing: 1px; }
    .info-value { font-size: 17px; font-weight: 700; color: var(--slate-800); }

    .badge-premium {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 800;
        background: #f0fdf4;
        color: var(--sena-green);
    }

    .btn-group-premium {
        display: flex;
        gap: 16px;
        border-top: 1px solid #f1f5f9;
        padding-top: 40px;
    }

    .btn-premium {
        padding: 16px 32px;
        border-radius: 18px;
        font-weight: 850;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .btn-edit-premium { background: var(--slate-900); color: white; box-shadow: 0 10px 20px rgba(15, 23, 42, 0.1); }
    .btn-edit-premium:hover { transform: translateY(-3px); background: black; }

    .btn-back-premium { background: #f1f5f9; color: var(--slate-600); }
    .btn-back-premium:hover { background: #e2e8f0; }

    .section-header {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 18px;
        font-weight: 900;
        color: <?php echo $titleColor; ?>;
        margin-bottom: <?php echo $headerMargin; ?>;
    }

    .section-header i { color: var(--sena-green); background: <?php echo $iconBg; ?>; padding: 10px; border-radius: 14px; }
</style>

<div class="main-content premium-detail-wrapper">
    <div class="detail-hero fade-in">
        <div class="hero-container">
            <div class="hero-icon-box animate-up" style="animation-delay: 0.1s;">
                <i data-lucide="calendar-check" style="width: 48px; height: 48px;"></i>
            </div>
            <div class="hero-text animate-up" style="animation-delay: 0.2s;">
                <h1>Hoja de Asignación</h1>
                <p>Detalles técnicos y cronograma de la programación académica seleccionada.</p>
            </div>
        </div>
    </div>

    <div class="detail-card-premium">
        <div class="glass-card animate-up" style="animation-delay: 0.3s;">
            <?php if (registroValido($registro)): ?>
                <div class="section-header">
                    <i data-lucide="info"></i> Información General
                </div>
                
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">ID de Registro</span>
                        <span class="info-value">#<?php echo e(safe($registro, 'asig_id', safe($registro, 'ASIG_ID', safe($registro, 'id')))); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Ficha de Formación</span>
                        <div class="info-value">
                            <span class="badge-premium"><i data-lucide="hash"></i> <?php echo safeHtml($registro, 'ficha_numero'); ?></span>
                        </div>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Programa Académico</span>
                        <span class="info-value" style="color: var(--sena-green);"><?php echo safeHtml($registro, 'programa_nombre'); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Competencia a Desarrollar</span>
                        <span class="info-value"><?php echo safeHtml($registro, 'competencia_nombre'); ?></span>
                    </div>
                </div>

                <div class="section-header" style="margin-top: 20px;">
                    <i data-lucide="users"></i> Recursos y Ubicación
                </div>

                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Instructor Responsable</span>
                        <span class="info-value"><?php echo safeHtml($registro, 'instructor_nombre'); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Ambiente Asignado</span>
                        <span class="info-value"><?php echo safeHtml($registro, 'ambiente_nombre'); ?></span>
                    </div>
                </div>

                <div class="section-header" style="margin-top: 20px;">
                    <i data-lucide="clock"></i> Franja de Ejecución
                </div>

                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Fecha de Inicio</span>
                        <span class="info-value"><?php echo date('d M, Y', strtotime(safe($registro, 'asig_fecha_inicio', safe($registro, 'fecha_inicio')))); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Fecha de Finalización</span>
                        <span class="info-value"><?php echo date('d M, Y', strtotime(safe($registro, 'asig_fecha_fin', safe($registro, 'fecha_fin')))); ?></span>
                    </div>
                </div>

                <div class="btn-group-premium">
                    <a href="<?php echo BASE_PATH; ?>asignacion/index" class="btn-premium btn-back-premium">
                        <i data-lucide="arrow-left"></i> Volver
                    </a>
                    <a href="<?php echo BASE_PATH; ?>asignacion/editar/<?php echo e(safe($registro, 'asig_id', safe($registro, 'ASIG_ID', safe($registro, 'id')))); ?>" class="btn-premium btn-edit-premium">
                        <i data-lucide="edit-3"></i> Modificar Programación
                    </a>
                </div>

            <?php else: ?>
                <div style="text-align: center; padding: 40px;">
                    <i data-lucide="search-x" style="width: 64px; height: 64px; color: #94a3b8; margin-bottom: 20px;"></i>
                    <h2 style="font-weight: 900; color: var(--slate-800);">Registro no encontrado</h2>
                    <p style="color: #64748b; margin-bottom: 30px;">No se encontraron datos para la asignación solicitada.</p>
                    <a href="<?php echo BASE_PATH; ?>asignacion/index" class="btn-premium btn-back-premium">
                        <i data-lucide="arrow-left"></i> Volver al Listado
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    if(typeof lucide !== 'undefined') lucide.createIcons();
</script>

<?php // Footer incluido por BaseController ?>
