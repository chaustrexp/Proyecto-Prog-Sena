<!-- Estadísticas del Dashboard (Premium Redesign) -->
<?php 
$rol = $_SESSION['usuario_rol'] ?? $_SESSION['rol'] ?? 'Instructor';
?>

<style>
    .stats-container-premium {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 20px;
        padding: 0 40px;
        margin-top: -30px;
        margin-bottom: 40px;
    }

    .stat-card-premium {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(10px);
        padding: 24px;
        border-radius: 24px;
        border: 1px solid rgba(255, 255, 255, 0.4);
        box-shadow: 0 10px 25px rgba(0,0,0,0.03);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .stat-card-premium:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.06);
        border-color: var(--sena-green);
    }

    .stat-label-mini {
        font-size: 10px;
        font-weight: 800;
        color: var(--slate-500);
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 12px;
    }

    .stat-value-large {
        font-size: 28px;
        font-weight: 900;
        color: var(--slate-800);
        line-height: 1;
    }

    .stat-trend {
        margin-top: 12px;
        font-size: 11px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .trend-up { color: #10b981; }
    .trend-neutral { color: #94a3b8; }
</style>

<div class="stats-container-premium">
    <?php 
    $delay = 0.4;
    ?>
    <?php if ($rol === 'Instructor'): ?>
        <?php include __DIR__ . '/roles/instructor_stats.php'; ?>
    <?php elseif ($rol === 'Coordinador'): ?>
        <?php include __DIR__ . '/roles/coordinator_stats.php'; ?>
    <?php else: ?>
        <!-- Vista Administrador -->
        <div class="stat-card-premium animate-up" style="animation-delay: <?php echo $delay; $delay += 0.1; ?>s;">
            <span class="stat-label-mini">Programas</span>
            <div class="stat-value-large"><?php echo $totalProgramas ?? 0; ?></div>
            <div class="stat-trend trend-up"><i data-lucide="trending-up" style="width:12px;"></i> Activos</div>
        </div>

        <div class="stat-card-premium animate-up" style="animation-delay: <?php echo $delay; $delay += 0.1; ?>s;">
            <span class="stat-label-mini">Fichas</span>
            <div class="stat-value-large"><?php echo $totalFichas ?? 0; ?></div>
            <div class="stat-trend trend-neutral">Registradas</div>
        </div>

        <div class="stat-card-premium animate-up" style="animation-delay: <?php echo $delay; $delay += 0.1; ?>s;">
            <span class="stat-label-mini">Instructores</span>
            <div class="stat-value-large"><?php echo $totalInstructores ?? 0; ?></div>
            <div class="stat-trend trend-up"><i data-lucide="users" style="width:12px;"></i> Personal</div>
        </div>

        <div class="stat-card-premium animate-up" style="animation-delay: <?php echo $delay; $delay += 0.1; ?>s;">
            <span class="stat-label-mini">Ambientes</span>
            <div class="stat-value-large"><?php echo $totalAmbientes ?? 0; ?></div>
            <div class="stat-trend trend-neutral">Disponibles</div>
        </div>

        <div class="stat-card-premium animate-up" style="animation-delay: <?php echo $delay; $delay += 0.1; ?>s;">
            <span class="stat-label-mini">Asignaciones</span>
            <div class="stat-value-large"><?php echo $totalAsignaciones ?? 0; ?></div>
            <div class="stat-trend trend-neutral">Totales</div>
        </div>

        <div class="stat-card-premium" style="background: #f0fdf4; border-color: #dcfce7;">
            <span class="stat-label-mini" style="color: #166534;">Activas</span>
            <div class="stat-value-large" style="color: var(--sena-green);"><?php echo $asignacionesActivas ?? 0; ?></div>
            <div class="stat-trend trend-up">En proceso</div>
        </div>

        <div class="stat-card-premium animate-up" style="animation-delay: <?php echo $delay; $delay += 0.1; ?>s;">
            <span class="stat-label-mini">Finalizadas</span>
            <div class="stat-value-large"><?php echo $asignacionesFinalizadas ?? 0; ?></div>
            <div class="stat-trend trend-neutral">Histórico</div>
        </div>

        <div class="stat-card-premium" style="background: #fffbeb; border-color: #fef3c7;">
            <span class="stat-label-mini" style="color: #92400e;">Pendientes</span>
            <div class="stat-value-large" style="color: #f59e0b;"><?php echo $asignacionesNoActivas ?? 0; ?></div>
            <div class="stat-trend" style="color: #b45309;">Por iniciar</div>
        </div>
    <?php endif; ?>
</div>

<script>
    if (typeof lucide !== 'undefined') lucide.createIcons();
</script>
