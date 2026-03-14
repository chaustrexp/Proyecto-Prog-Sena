<?php
// Vista: Detalle de Asignaciones (Premium List View)
$registros = $registros ?? [];
$totalDetalles = count($registros);
$hoy = date('Y-m-d');
$totalHoy = count(array_filter($registros, function($r) use ($hoy) {
    $fecha_r = isset($r['detasig_hora_ini']) ? date('Y-m-d', strtotime($r['detasig_hora_ini'])) : '';
    return $fecha_r == $hoy;
}));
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

    .premium-list-wrapper {
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 60px;
    }

    /* Hero */
    .hero-premium {
        background-color: #064e3b;
        background-image: 
            radial-gradient(at 0% 0%, rgba(57, 169, 0, 0.4) 0px, transparent 50%),
            radial-gradient(at 100% 0%, rgba(6, 78, 59, 0.7) 0px, transparent 50%),
            radial-gradient(at 100% 100%, rgba(57, 169, 0, 0.3) 0px, transparent 50%),
            radial-gradient(at 0% 100%, rgba(6, 78, 59, 0.9) 0px, transparent 50%);
        padding: 40px 40px 65px;
        color: white;
        border-radius: 0 0 50px 50px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        margin-bottom: 25px;
        position: relative;
        overflow: hidden;
    }

    .hero-premium::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        opacity: 0.4;
        pointer-events: none;
    }

    .hero-info h1 {
        font-size: 48px;
        font-weight: 950;
        margin: 0;
        letter-spacing: -2px;
        color: white !important;
    }

    .hero-info p { color: rgba(255,255,255,0.8); margin: 12px auto 0; font-size: 16px; font-weight: 500; max-width: 600px; }

    .btn-create-premium {
        background: white;
        color: var(--sena-dark-green);
        padding: 14px 32px;
        border-radius: 18px;
        font-weight: 800;
        text-decoration: none;
        display: inline-flex;
        align-items: center; gap: 12px;
        border: none;
        transition: all 0.3s ease;
        margin-top: 20px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }

    .btn-create-premium:hover {
        background: white;
        color: var(--sena-dark-green);
        transform: translateY(-3px);
    }

    /* Stats */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 24px;
        max-width: 900px;
        margin: -35px auto 30px;
        position: relative;
        z-index: 10;
    }

    .stat-premium-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        padding: 24px;
        border-radius: 24px;
        border: 1px solid white;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }

    .stat-icon {
        width: 48px; height: 48px;
        display: flex; align-items: center; justify-content: center;
        border-radius: 14px;
        background: #f8fafc;
        color: var(--sena-green);
    }

    /* Table container */
    .table-container {
        max-width: 1200px;
        margin: 0 auto;
        background: white;
        border-radius: 32px;
        border: 1px solid #eef2f6;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
    }

    .premium-table { width: 100%; border-collapse: collapse; }
    .premium-table th {
        background: #f8fafc;
        padding: 20px 24px;
        text-align: left;
        font-size: 11px;
        font-weight: 800;
        color: #94a3b8;
        text-transform: uppercase;
        border-bottom: 2px solid #f1f5f9;
    }

    .premium-table td {
        padding: 20px 24px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .ficha-badge {
        background: #f0fdf4;
        color: var(--sena-green);
        padding: 6px 12px;
        border-radius: 10px;
        font-weight: 800;
        font-size: 13px;
    }

    .inst-name { font-weight: 700; color: var(--slate-800); font-size: 14px; }
    .time-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 100px;
        font-size: 12px;
        font-weight: 700;
    }
    .start-time { background: #eff6ff; color: #3b82f6; }
    .end-time { background: #fdf2f8; color: #db2777; }

    .action-circle-btn {
        width: 36px; height: 36px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center; justify-content: center;
        color: #94a3b8;
        background: white;
        border: 1px solid #f1f5f9;
        transition: all 0.2s;
        text-decoration: none;
    }

    .action-circle-btn:hover { background: #f8fafc; color: var(--sena-green); border-color: var(--sena-green); transform: translateY(-2px); }
    .action-circle-btn.delete:hover { border-color: #fca5a5; color: #ef4444; background: #fef2f2; }
</style>

<div class="main-content premium-list-wrapper">
    <!-- Hero -->
    <div class="hero-premium fade-in">
        <div class="hero-info animate-up" style="animation-delay: 0.1s;">
            <h1>Detalle de Sesiones</h1>
            <p>Monitoreo específico de franjas horarias y cumplimiento académico.</p>
        </div>
        <div class="animate-up" style="animation-delay: 0.2s;">
            <a href="<?php echo BASE_PATH; ?>detalle_asignacion/crear" class="btn-create-premium">
                <i data-lucide="plus"></i> Nuevo Registro
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-row">
        <div class="stat-premium-card animate-up" style="animation-delay: 0.3s;">
            <div class="stat-icon"><i data-lucide="clipboard-list"></i></div>
            <div>
                <div style="font-size: 26px; font-weight: 950; color: var(--slate-800);"><?php echo $totalDetalles; ?></div>
                <div style="font-size: 11px; font-weight: 800; color: #94a3b8; letter-spacing: 0.5px;">REGISTROS TOTALES</div>
            </div>
        </div>
        <div class="stat-premium-card animate-up" style="animation-delay: 0.4s;">
            <div class="stat-icon" style="color: #3b82f6; background: #eff6ff;"><i data-lucide="calendar"></i></div>
            <div>
                <div style="font-size: 26px; font-weight: 950; color: var(--slate-800);"><?php echo $totalHoy; ?></div>
                <div style="font-size: 11px; font-weight: 800; color: #94a3b8; letter-spacing: 0.5px;">PROGRAMADOS HOY</div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="table-container animate-up" style="animation-delay: 0.5s;">
        <table class="premium-table">
            <thead>
                <tr>
                    <th>Ficha de Formación</th>
                    <th>Instructor Responsable</th>
                    <th>Fecha de Sesión</th>
                    <th>Hora Inicio</th>
                    <th>Hora Fin</th>
                    <th style="text-align: right;">Operaciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($registros)): ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 80px; color: #94a3b8;">
                            <i data-lucide="inbox" style="width: 48px; height: 48px; margin-bottom: 20px; opacity: 0.3;"></i>
                            <div style="font-weight: 800;">No se han registrado sesiones específicas</div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($registros as $it): ?>
                        <tr class="premium-row">
                            <td>
                                <span class="ficha-badge"><?php echo htmlspecialchars($it['ficha_numero'] ?? 'N/A'); ?></span>
                            </td>
                            <td>
                                <div class="inst-name"><?php echo htmlspecialchars($it['instructor_nombre'] ?? 'N/A'); ?></div>
                            </td>
                            <td>
                                <div style="font-weight: 700; color: var(--slate-700);">
                                    <?php echo isset($it['detasig_hora_ini']) ? date('d / m / Y', strtotime($it['detasig_hora_ini'])) : 'N/A'; ?>
                                </div>
                            </td>
                            <td>
                                <span class="time-pill start-time">
                                    <i data-lucide="clock" style="width: 14px;"></i>
                                    <?php echo isset($it['detasig_hora_ini']) ? date('H:i', strtotime($it['detasig_hora_ini'])) : '00:00'; ?>
                                </span>
                            </td>
                            <td>
                                <span class="time-pill end-time">
                                    <i data-lucide="clock-4" style="width: 14px;"></i>
                                    <?php echo isset($it['detasig_hora_fin']) ? date('H:i', strtotime($it['detasig_hora_fin'])) : '00:00'; ?>
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                    <a href="<?php echo BASE_PATH; ?>detalle_asignacion/ver/<?php echo $it['detasig_id']; ?>" class="action-circle-btn" title="Ver Detalle"><i data-lucide="eye" style="width: 16px;"></i></a>
                                    <a href="<?php echo BASE_PATH; ?>detalle_asignacion/editar/<?php echo $it['detasig_id']; ?>" class="action-circle-btn" title="Editar"><i data-lucide="edit-3" style="width: 16px;"></i></a>
                                    <a href="javascript:void(0)" onclick="confirmarEliminacion(<?php echo $it['detasig_id']; ?>, 'detalle_asignacion')" class="action-circle-btn delete" title="Eliminar"><i data-lucide="trash-2" style="width: 16px;"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    if (typeof lucide !== 'undefined') lucide.createIcons();
</script>
