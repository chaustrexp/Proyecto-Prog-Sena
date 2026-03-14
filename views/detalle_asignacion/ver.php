<?php
// Vista: Ver Detalle de Asignación (Premium Detail Card)
$it = $registro ?? [];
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
        background-color: #064e3b;
        background-image: 
            radial-gradient(at 0% 0%, rgba(57, 169, 0, 0.4) 0px, transparent 50%),
            radial-gradient(at 100% 0%, rgba(6, 78, 59, 0.7) 0px, transparent 50%),
            radial-gradient(at 50% 50%, rgba(57, 169, 0, 0.3) 0px, transparent 50%);
        padding: 50px 40px 80px;
        color: white;
        border-radius: 0 0 50px 50px;
        position: relative;
        text-align: center;
        overflow: hidden;
    }

    .detail-hero::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        opacity: 0.3;
        pointer-events: none;
    }

    /* Card */
    .detail-card-premium {
        max-width: 800px;
        margin: -50px auto 0;
        padding: 0 20px;
        position: relative;
        z-index: 10;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.98);
        border-radius: 40px;
        padding: 50px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.06);
        border: 1px solid white;
    }

    .section-header {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 20px;
        font-weight: 900;
        color: var(--slate-800);
        margin-bottom: 30px;
        border-bottom: 2px solid #f8fafc;
        padding-bottom: 15px;
    }

    .section-header i { color: var(--sena-green); }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 40px;
        margin-bottom: 40px;
    }

    .info-item { display: flex; flex-direction: column; gap: 8px; }
    .info-label { font-size: 11px; font-weight: 850; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; }
    .info-value { font-size: 18px; font-weight: 700; color: var(--slate-800); }

    .time-badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 24px;
        border-radius: 20px;
        font-size: 24px;
        font-weight: 950;
    }
    .badge-start { background: #f0fdf4; color: var(--sena-green); }
    .badge-end { background: #fdf2f8; color: #db2777; }

    .btn-group-premium {
        display: flex;
        gap: 16px;
        border-top: 1px solid #f1f5f9;
        padding-top: 40px;
        margin-top: 20px;
    }

    .btn-premium {
        padding: 16px 32px;
        border-radius: 18px;
        font-weight: 850;
        text-decoration: none;
        display: inline-flex;
        align-items: center; gap: 10px;
        transition: all 0.3s ease;
    }

    .btn-edit { background: var(--slate-900); color: white; }
    .btn-edit:hover { background: black; transform: translateY(-3px); }

    .btn-back { background: #f1f5f9; color: var(--slate-600); }
    .btn-back:hover { background: #e2e8f0; }
</style>

<div class="main-content premium-detail-wrapper">
    <!-- Hero -->
    <div class="detail-hero fade-in">
        <div class="hero-container">
            <div class="hero-text animate-up" style="animation-delay: 0.1s;">
                <h1>Detalle de Programación</h1>
                <p>Información específica de la franja horaria asignada.</p>
            </div>
        </div>
    </div>

    <!-- Card -->
    <div class="detail-card-premium">
        <div class="glass-card animate-up" style="animation-delay: 0.2s;">
            <?php if (isset($it) && $it): ?>
                <div class="section-header">
                    <i data-lucide="info"></i> Información de Sesión
                </div>

                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">ID Único de Detalle</span>
                        <span class="info-value">#<?php echo htmlspecialchars($it['detasig_id']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Asignación Principal</span>
                        <span class="info-value">Ref: <?php echo htmlspecialchars($it['ASIGNACION_ASIG_ID']); ?></span>
                    </div>
                </div>

                <div class="section-header">
                    <i data-lucide="clock"></i> Cronograma de Franja
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 40px;">
                    <div class="info-item">
                        <span class="info-label">Hora de Apertura / Inicio</span>
                        <div class="time-badge badge-start">
                            <i data-lucide="play" style="width: 20px; fill: currentColor;"></i>
                            <?php echo isset($it['detasig_hora_ini']) ? date('H:i', strtotime($it['detasig_hora_ini'])) : '00:00'; ?>
                        </div>
                        <span style="font-size: 13px; font-weight: 600; color: var(--slate-500); margin-top: 8px;">
                            Fecha: <?php echo date('d M, Y', strtotime($it['detasig_hora_ini'])); ?>
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Hora de Cierre / Fin</span>
                        <div class="time-badge badge-end">
                            <i data-lucide="square" style="width: 20px; fill: currentColor;"></i>
                            <?php echo isset($it['detasig_hora_fin']) ? date('H:i', strtotime($it['detasig_hora_fin'])) : '00:00'; ?>
                        </div>
                        <span style="font-size: 13px; font-weight: 600; color: var(--slate-500); margin-top: 8px;">
                            Fecha estimada de salida.
                        </span>
                    </div>
                </div>

                <div class="btn-group-premium">
                    <a href="<?php echo BASE_PATH; ?>detalle_asignacion" class="btn-premium btn-back">
                        <i data-lucide="arrow-left"></i> Volver al Listado
                    </a>
                    <a href="<?php echo BASE_PATH; ?>detalle_asignacion/editar/<?php echo $it['detasig_id']; ?>" class="btn-premium btn-edit">
                        <i data-lucide="edit-3"></i> Editar Información
                    </a>
                </div>

            <?php else: ?>
                <div style="text-align: center; padding: 60px;">
                    <i data-lucide="search-x" style="width: 64px; height: 64px; color: #94a3b8; margin-bottom: 20px;"></i>
                    <h2 style="font-weight: 950; color: var(--slate-800);">Registro No Encontrado</h2>
                    <p style="color: #64748b; margin-bottom: 40px;">No se encontraron datos válidos para este detalle de asignación.</p>
                    <a href="<?php echo BASE_PATH; ?>detalle_asignacion" class="btn-premium btn-back">Volver al Listado</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    if (typeof lucide !== 'undefined') lucide.createIcons();
</script>
