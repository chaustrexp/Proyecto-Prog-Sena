<?php
// Vista de estadísticas específica para Instructores (Premium Redesign)
$rol = $_SESSION['usuario_rol'] ?? $_SESSION['rol'] ?? 'Instructor';
?>

<!-- Próxima Clase (Tarjeta Destacada) -->
<div class="stat-card-premium animate-up" style="animation-delay: 0.4s; grid-column: span 2; background: linear-gradient(135deg, rgba(57, 169, 0, 0.95) 0%, rgba(6, 78, 59, 0.95) 100%); color: white; border: 1px solid rgba(255,255,255,0.2); position: relative; overflow: hidden;">
    <span style="font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; color: rgba(255, 255, 255, 0.8); margin-bottom: 12px; display: block; position: relative; z-index: 2;">PRÓXIMA CLASE</span>
    
    <div style="position: relative; z-index: 2; flex-grow: 1; display: flex; flex-direction: column; justify-content: center;">
        <?php if (isset($proximaClase) && $proximaClase): ?>
            <div style="font-size: 24px; font-weight: 800; line-height: 1.2; letter-spacing: -0.5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-bottom: 8px;">
                <?php echo htmlspecialchars($proximaClase['programa_nombre'] ?? 'Programa no especificado'); ?>
            </div>
            <div style="font-size: 13px; color: rgba(255, 255, 255, 0.9); font-weight: 600;">
                Ficha: <?php echo htmlspecialchars($proximaClase['ficha_numero'] ?? 'N/A'); ?> | Ambiente: <?php echo htmlspecialchars($proximaClase['ambiente_nombre'] ?? 'N/A'); ?>
            </div>
        <?php else: ?>
            <div style="font-size: 24px; font-weight: 800; margin-bottom: 8px;">Sin clases próximas</div>
            <div style="font-size: 13px; color: rgba(255, 255, 255, 0.7); font-weight: 500;">Disfruta de tu tiempo libre</div>
        <?php endif; ?>
    </div>
    
    <div style="position: relative; z-index: 2; margin-top: 16px;">
        <a href="<?php echo BASE_PATH; ?>instructor_dashboard/misAsignaciones" style="display: inline-flex; align-items: center; background: rgba(255,255,255,0.15); color: white; padding: 8px 16px; border-radius: 12px; font-size: 12px; font-weight: 700; text-decoration: none; border: 1px solid rgba(255,255,255,0.3); transition: all 0.2s;" onmouseover="this.style.background='white'; this.style.color='#064e3b';" onmouseout="this.style.background='rgba(255,255,255,0.15)'; this.style.color='white';">
            Ver Agenda Completa
        </a>
    </div>

    <!-- Decorative Icon -->
    <i data-lucide="clock" style="position: absolute; right: -20px; bottom: -20px; width: 140px; height: 140px; color: white; opacity: 0.1; transform: rotate(-10deg); pointer-events: none; z-index: 1;"></i>
</div>

<!-- Estadísticas Básicas -->
<div class="stat-card-premium animate-up" style="animation-delay: 0.5s;">
    <span class="stat-label-mini">MIS LABORES</span>
    <div class="stat-value-large"><?php echo $totalAsignaciones ?? 0; ?></div>
    <div class="stat-trend trend-neutral">Asignaciones en total</div>
</div>

<div class="stat-card-premium animate-up" style="animation-delay: 0.6s;">
    <span class="stat-label-mini">MIS GRUPOS</span>
    <div class="stat-value-large"><?php echo $totalFichas ?? 0; ?></div>
    <div class="stat-trend trend-up"><i data-lucide="users" style="width:12px;"></i> Fichas asignadas</div>
</div>

<div class="stat-card-premium animate-up" style="background: #f0fdf4; border-color: #dcfce7; animation-delay: 0.7s;">
    <span class="stat-label-mini" style="color: #166534;">CLASES ACTIVAS</span>
    <div class="stat-value-large" style="color: var(--sena-green);"><?php echo $asignacionesActivas ?? 0; ?></div>
    <div class="stat-trend trend-up">En proceso hoy</div>
</div>

<div class="stat-card-premium animate-up" style="animation-delay: 0.8s;">
    <span class="stat-label-mini">FINALIZADAS</span>
    <div class="stat-value-large"><?php echo $asignacionesFinalizadas ?? 0; ?></div>
    <div class="stat-trend trend-neutral"><i data-lucide="check-circle" style="width:12px;"></i> Histórico completado</div>
</div>

<div class="stat-card-premium animate-up" style="background: #fffbeb; border-color: #fef3c7; animation-delay: 0.9s;">
    <span class="stat-label-mini" style="color: #92400e;">PENDIENTES</span>
    <div class="stat-value-large" style="color: #f59e0b;"><?php echo $asignacionesNoActivas ?? 0; ?></div>
    <div class="stat-trend" style="color: #b45309;"><i data-lucide="clock-4" style="width:12px;"></i> Por iniciar</div>
</div>
