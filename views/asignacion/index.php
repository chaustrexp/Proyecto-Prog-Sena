<?php
// Vista de index asignacion (Dashboard de Programación Premium)
$registros = $data['registros'] ?? [];
$fichas = $data['fichas'] ?? [];
$instructores = $data['instructores'] ?? [];
$ambientes = $data['ambientes'] ?? [];
$competencias = $data['competencias'] ?? [];
$totalAsignaciones = $data['totalAsignaciones'] ?? 0;
$asignacionesActivas = $data['asignacionesActivas'] ?? 0;
?>

<style>
    :root {
        --sena-green: #39A900;
        --sena-dark-green: #064e3b;
        --slate-900: #0f172a;
        --slate-800: #1e293b;
        --slate-700: #334155;
        --slate-600: #475569;
        --slate-500: #64748b;
        --white: #ffffff;
        --premium-shadow: 0 20px 50px rgba(0,0,0,0.04);
    }

    .premium-dashboard-container {
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 60px;
    }

    /* Coordinator Compact Design Overrides */
    <?php if (($_SESSION['usuario_rol'] ?? $_SESSION['rol'] ?? '') === 'Coordinador'): ?>
    .premium-dashboard-container { background: #f8fafc; padding-top: 120px; }
    
    .coordinator-banner-wrapper {
        padding: 0 20px;
        margin-bottom: 40px;
        max-width: 1240px; /* 1200 + 40 padding */
        margin-left: auto;
        margin-right: auto;
    }

    .coordinator-small-banner {
        background: linear-gradient(135deg, #064e3b 0%, #15803d 100%);
        border-radius: 24px;
        padding: 32px 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 15px 35px rgba(21, 128, 61, 0.2);
        position: relative;
        overflow: hidden;
    }

    .coordinator-small-banner::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 60%);
        border-radius: 50%;
        pointer-events: none;
    }

    .coordinator-banner-text {
        position: relative;
        z-index: 10;
        color: white;
    }

    .coordinator-banner-text h1 {
        font-size: 32px;
        font-weight: 950;
        margin: 0 0 8px 0;
        letter-spacing: -1px;
    }

    .coordinator-banner-text p {
        font-size: 15px;
        opacity: 0.9;
        margin: 0;
        font-weight: 500;
    }

    .btn-create-coordinator-banner {
        position: relative;
        z-index: 10;
        background: white;
        color: #064e3b;
        padding: 14px 28px;
        border-radius: 16px;
        font-weight: 800;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }

    .btn-create-coordinator-banner:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        color: #15803d;
    }

    .stats-grid-coordinator {
        max-width: 100%;
        margin: 0 auto 40px;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
    }

    .stat-card-premium-v2 {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 24px;
        padding: 28px 28px;
        display: flex;
        align-items: center;
        gap: 24px;
        box-shadow: 0 12px 35px rgba(0,0,0,0.04);
        border: 1px solid rgba(226, 232, 240, 0.8);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
    }
    .stat-card-premium-v2:hover {
        transform: translateY(-6px) scale(1.02);
        box-shadow: 0 20px 45px rgba(57, 169, 0, 0.1);
        border-color: rgba(57, 169, 0, 0.3);
    }
    .stat-card-premium-v2::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; height: 4px;
        background: linear-gradient(90deg, #39A900, #4ade80);
        opacity: 0;
        transition: all 0.3s ease;
    }
    .stat-card-premium-v2:hover::before { opacity: 1; }

    .stat-icon-wrapper {
        width: 64px;
        height: 64px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8fafc;
        transition: all 0.3s;
    }
    .stat-card-premium-v2:hover .stat-icon-wrapper {
        transform: rotate(5deg) scale(1.1);
    }

    .filters-card-clean {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(15px);
        border-radius: 28px;
        padding: 32px;
        max-width: 100%;
        margin: 0 auto 30px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.03);
        border: 1px solid rgba(241, 245, 249, 0.8);
        transition: box-shadow 0.3s ease;
    }
    .filters-card-clean:hover {
        box-shadow: 0 20px 45px rgba(0,0,0,0.06);
    }

    .clean-input {
        background: #f8fafc !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 16px !important;
        padding: 14px 18px !important;
        font-size: 14px !important;
        font-weight: 500;
        color: #1e293b;
        transition: all 0.3s ease !important;
    }
    .clean-input:focus {
        background: #ffffff !important;
        border-color: #39A900 !important;
        box-shadow: 0 0 0 4px rgba(57, 169, 0, 0.1) !important;
        outline: none !important;
    }

    .view-switcher-clean {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(10px);
        padding: 6px;
        border-radius: 20px;
        display: inline-flex;
        margin: 0 auto 40px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.04);
        border: 1px solid rgba(241, 245, 249, 0.8);
    }

    .switcher-btn {
        padding: 12px 28px;
        border-radius: 16px;
        font-size: 14px;
        font-weight: 800;
        cursor: pointer;
        border: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        align-items: center;
        gap: 10px;
        background: transparent;
        color: #64748b;
    }
    .switcher-btn:hover:not(.active) {
        background: rgba(241, 245, 249, 0.5);
        color: #1e293b;
    }
    .switcher-btn.active {
        background: linear-gradient(135deg, #064e3b 0%, #15803d 100%);
        color: white;
        box-shadow: 0 8px 20px rgba(21, 128, 61, 0.25);
        transform: translateY(-2px);
    }

    /* Redesigned Table Header */
    .premium-data-table.coordinator-style th {
        color: #475569;
        font-size: 12px;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e2e8f0;
        background: #f8fafc;
        padding: 20px 24px;
        font-weight: 800;
        text-transform: uppercase;
        border: none;
        text-align: left;
    }
    .premium-data-table.coordinator-style th:first-child { border-top-left-radius: 24px; }
    .premium-data-table.coordinator-style th:last-child { border-top-right-radius: 24px; }
    
    .premium-data-table.coordinator-style tbody tr {
        transition: all 0.3s ease;
    }
    .premium-data-table.coordinator-style tbody tr:hover {
        background: #f8fafc;
        transform: scale(1.002);
        box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        z-index: 10;
        position: relative;
    }

    .table-card-coordinator, .calendar-card-coordinator {
        border-radius: 28px;
        overflow: hidden;
        max-width: 100%;
        margin: 0 auto 40px;
        box-shadow: 0 15px 45px rgba(0,0,0,0.04);
        border: 1px solid rgba(226, 232, 240, 0.6);
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
    }

    .cal-grid-clean {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 16px;
        padding: 32px;
    }

    .cal-day-clean {
        min-height: 140px;
        background: white;
        border: 1px solid #f1f5f9;
        border-radius: 20px;
        padding: 16px;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }
    .cal-day-clean:hover { 
        transform: translateY(-5px); 
        box-shadow: 0 12px 25px rgba(0,0,0,0.06); 
        border-color: #cbd5e1;
    }
    .cal-day-clean.today { 
        border: 2px solid #39A900; 
        background: #f0fdf4; 
    }
    .cal-day-clean.today::after {
        content: '';
        position: absolute;
        top: -10px; right: -10px;
        width: 30px; height: 30px;
        background: #39A900;
        border-radius: 50%;
        opacity: 0.1;
    }
    
    .cal-event-tag {
        background: linear-gradient(135deg, #39A900 0%, #16a34a 100%);
        color: white;
        font-size: 11px;
        font-weight: 700;
        padding: 6px 10px;
        border-radius: 8px;
        margin-top: 6px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        box-shadow: 0 2px 8px rgba(57, 169, 0, 0.2);
        transition: all 0.2s ease;
    }
    .cal-event-tag:hover {
        transform: translateX(3px);
    }
    <?php else: ?>
    /* Admin/Instructor Styles */
    .dashboard-hero {
        background-color: #064e3b;
        background-image: 
            radial-gradient(at 0% 0%, rgba(57, 169, 0, 0.5) 0px, transparent 50%),
            radial-gradient(at 100% 0%, rgba(6, 78, 59, 0.8) 0px, transparent 50%),
            radial-gradient(at 100% 100%, rgba(57, 169, 0, 0.4) 0px, transparent 50%),
            radial-gradient(at 0% 100%, rgba(6, 78, 59, 1) 0px, transparent 50%),
            radial-gradient(at 50% 50%, rgba(57, 169, 0, 0.3) 0px, transparent 50%);
        padding: 45px 40px 75px;
        border-radius: 0 0 60px 60px;
        color: white;
        margin-bottom: -50px;
        position: relative;
        overflow: hidden;
        box-shadow: inset 0 -20px 40px rgba(0,0,0,0.1);
    }
    .stats-grid-floating {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
        padding: 0 20px;
        position: relative;
        z-index: 10;
    }
    .stat-premium-box {
        background: white; border-radius: 28px; padding: 24px; display: flex; align-items: center; gap: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }
    .filters-section-premium { max-width: 1200px; margin: 40px auto 0; padding: 0 20px; }
    .filters-card-premium { background: white; border-radius: 32px; padding: 32px; box-shadow: var-premium-shadow; border: 1px solid #eef2f6; }
    .view-switcher-premium { max-width: 1200px; margin: 40px auto 24px; padding: 0 20px; display: flex; justify-content: center; gap: 12px; }
    .tab-btn-premium { padding: 14px 28px; border-radius: 16px; font-weight: 800; cursor: pointer; display: flex; align-items: center; gap: 10px; transition: all 0.3s ease; border: none; background: #f1f5f9; color: var(--slate-500); }
    .tab-btn-premium.active { background: var(--slate-900); color: white; }
    .table-view-container { max-width: 1400px; margin: 0 auto; padding: 0 40px; }
    .table-card-premium { background: white; border-radius: 32px; overflow: hidden; box-shadow: var-premium-shadow; border: 1px solid #eef2f6; }
    .calendar-view-container { max-width: 1400px; margin: 0 auto; padding: 0 40px; }
    .calendar-card { background: white; border-radius: 32px; padding: 40px; box-shadow: var-premium-shadow; border: 1px solid #eef2f6; }
    <?php endif; ?>

    .premium-data-table { width: 100%; border-collapse: collapse; }
    .premium-data-table th { padding: 24px; background: #f8fafc; font-size: 11px; font-weight: 800; color: var(--slate-500); text-transform: uppercase; border-bottom: 2px solid #f1f5f9; }
    .premium-data-table td { padding: 20px 24px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
    .badge-ficha { font-family: 'Inter', system-ui, sans-serif; background: #f1f5f9; padding: 6px 14px; border-radius: 8px; font-weight: 800; color: var(--slate-800); font-size: 13px; letter-spacing: 0.5px; border: 1px solid #e2e8f0; }
    .status-capsule { padding: 6px 14px; border-radius: 100px; font-size: 11px; font-weight: 800; text-transform: uppercase; display: inline-flex; align-items: center; gap: 6px; border: 1px solid transparent; }
    .status-activa { background: #f0fdf4; color: #166534; border-color: #bbf7d0; }
    .status-pendiente { background: #fff1f2; color: #9f1239; border-color: #fecdd3; }
    .status-finalizada { background: #f8fafc; color: var(--slate-500); border-color: #e2e8f0; }
    .modal-premium { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.4); backdrop-filter: blur(8px); }
    .modal-content-premium { position: relative; background: #ffffff; margin: 8vh auto; padding: 0; width: 500px; border-radius: 28px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); border: 1px solid rgba(226, 232, 240, 0.8); overflow: hidden; animation: modalSlideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1); }
    @keyframes modalSlideUp { from { opacity: 0; transform: translateY(30px) scale(0.95); } to { opacity: 1; transform: translateY(0) scale(1); } }
    .action-circle-btn { width: 38px; height: 38px; border-radius: 12px; display: flex; align-items: center; justify-content: center; transition: all 0.3s; text-decoration: none; }
    .btn-view { background: #f0fdf4; color: var(--sena-green); }
    .btn-edit { background: #eff6ff; color: #2563eb; }
    .btn-delete { background: #fff1f2; color: #e11d48; }
    
    .modal-header-v2 { padding: 32px 32px 24px; border-bottom: 1px solid #f1f5f9; background: #ffffff; display: flex; justify-content: space-between; align-items: flex-start; }
    .modal-body-v2 { padding: 32px; background: #f8fafc; display: flex; flex-direction: column; gap: 20px; }
    .modal-footer-v2 { padding: 24px 32px; background: #ffffff; border-top: 1px solid #f1f5f9; display: flex; gap: 16px; justify-content: flex-end; }
    
    .modal-btn-primary { background: linear-gradient(135deg, #064e3b 0%, #15803d 100%); color: white; padding: 12px 24px; border-radius: 12px; font-weight: 700; font-size: 14px; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; transition: all 0.2s; border: none; cursor: pointer; box-shadow: 0 4px 12px rgba(21, 128, 61, 0.2); }
    .modal-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(21, 128, 61, 0.3); color: white; }
    
    .modal-btn-secondary { background: white; color: #475569; padding: 12px 24px; border-radius: 12px; font-weight: 700; font-size: 14px; border: 1px solid #e2e8f0; cursor: pointer; transition: all 0.2s; display: inline-flex; align-items: center; justify-content: center; }
    .modal-btn-secondary:hover { background: #f8fafc; color: #0f172a; border-color: #cbd5e1; }
    
    .modal-info-card { background: white; border-radius: 16px; padding: 20px; border: 1px solid #e2e8f0; display: flex; flex-direction: column; gap: 6px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
    .modal-info-label { font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; }
    .modal-info-value { font-size: 16px; font-weight: 700; color: #0f172a; }
    
    .day-event-list-item { background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px 16px; margin-bottom: 8px; display: flex; justify-content: space-between; align-items: center; transition: all 0.2s; cursor: pointer; }
    .day-event-list-item:hover { border-color: #39A900; box-shadow: 0 4px 12px rgba(57, 169, 0, 0.1); transform: translateY(-2px); }
    .day-event-list-title { font-weight: 700; color: #0f172a; font-size: 14px; display: flex; align-items: center; gap: 8px; }
    .day-event-list-subtitle { font-size: 12px; color: #64748b; font-weight: 500; margin-top: 4px; }
</style>

<div class="premium-dashboard-container">
    <?php if (($_SESSION['usuario_rol'] ?? $_SESSION['rol'] ?? '') === 'Coordinador'): ?>
        <div style="max-width: 1200px; margin: 0 auto; width: 100%; padding: 0 20px; box-sizing: content-box;">
            <div class="coordinator-banner-wrapper animate-up" style="max-width: 100%; padding: 0; margin-left: 0; margin-right: 0;">
                <div class="coordinator-small-banner">
                    <div class="coordinator-banner-text">
                        <h1>Gestión de Asignaciones</h1>
                        <p>Sistema Central de Programación y Asignación Académica.</p>
                    </div>
                    <a href="<?php echo BASE_PATH; ?>asignacion/crear" class="btn-create-coordinator-banner">
                        <i data-lucide="plus" style="width: 18px;"></i> Nueva Asignación
                    </a>
                </div>
            </div>

            <!-- Redesigned Stats -->
            <div class="stats-grid-coordinator" style="max-width: 100%; padding: 0;">
                <div class="stat-card-premium-v2 animate-up" style="animation-delay: 0.1s;">
                    <div class="stat-icon-wrapper" style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); color: #166534;"><i data-lucide="package" style="width: 28px; height: 28px;"></i></div>
                    <div style="display: flex; flex-direction: column;">
                        <span style="font-size: 28px; font-weight: 950; color: #0f172a; line-height: 1; letter-spacing: -0.5px;"><?php echo $totalAsignaciones; ?></span>
                        <span style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-top: 6px; letter-spacing: 0.5px;">Totales</span>
                    </div>
                </div>
                <div class="stat-card-premium-v2 animate-up" style="animation-delay: 0.2s;">
                    <div class="stat-icon-wrapper" style="background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); color: #1e40af;"><i data-lucide="zap" style="width: 28px; height: 28px;"></i></div>
                    <div style="display: flex; flex-direction: column;">
                        <span style="font-size: 28px; font-weight: 950; color: #0f172a; line-height: 1; letter-spacing: -0.5px;"><?php echo $asignacionesActivas; ?></span>
                        <span style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-top: 6px; letter-spacing: 0.5px;">En Curso</span>
                    </div>
                </div>
                <div class="stat-card-premium-v2 animate-up" style="animation-delay: 0.3s;">
                    <div class="stat-icon-wrapper" style="background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%); color: #9a3412;"><i data-lucide="clock" style="width: 28px; height: 28px;"></i></div>
                    <div style="display: flex; flex-direction: column;">
                        <span style="font-size: 28px; font-weight: 950; color: #0f172a; line-height: 1; letter-spacing: -0.5px;">Próximas</span>
                        <span style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-top: 6px; letter-spacing: 0.5px;">En Cola</span>
                    </div>
                </div>
                <div class="stat-card-premium-v2 animate-up" style="animation-delay: 0.4s;">
                    <div class="stat-icon-wrapper" style="background: linear-gradient(135deg, #fdf2f8 0%, #fce7f3 100%); color: #9d174d;"><i data-lucide="calendar" style="width: 28px; height: 28px;"></i></div>
                    <div style="display: flex; flex-direction: column;">
                        <span style="font-size: 28px; font-weight: 950; color: #0f172a; line-height: 1; letter-spacing: -0.5px;"><?php echo count($fichas); ?></span>
                        <span style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-top: 6px; letter-spacing: 0.5px;">Fichas</span>
                    </div>
                </div>
            </div>

            <!-- Redesigned Filters -->
            <div class="filters-card-clean animate-up" style="animation-delay: 0.5s; max-width: 100%; margin-left: 0; margin-right: 0;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px;">
                    <h3 style="font-size: 18px; font-weight: 900; margin: 0; display: flex; align-items: center; gap: 10px; color: #0f172a; letter-spacing: -0.5px;">
                        <div style="background: #f1f5f9; width: 36px; height: 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #475569;">
                            <i data-lucide="filter" style="width: 18px;"></i>
                        </div>
                        Filtros Avanzados
                    </h3>
                    <button onclick="limpiarFiltrosPremium()" style="background: white; border: 1px solid #e2e8f0; padding: 10px 20px; border-radius: 12px; font-size: 13px; font-weight: 700; color: #475569; cursor: pointer; transition: all 0.2s; box-shadow: 0 2px 5px rgba(0,0,0,0.02);" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">Limpiar Búsqueda</button>
                </div>
                <form id="form-filtros-premium">
                    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px;">
                        <div class="filter-input-group">
                            <label style="font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; margin-bottom: 6px;">Número de Ficha</label>
                            <input type="text" id="filtro-ficha" class="clean-input" placeholder="Ej: 2673231" style="width: 100%; outline: none; box-sizing: border-box;">
                        </div>
                        <div class="filter-input-group">
                            <label style="font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; margin-bottom: 6px;">Instructor</label>
                            <select id="filtro-instructor" class="clean-input" style="width: 100%; outline: none; box-sizing: border-box;">
                                <option value="">Cualquiera</option>
                                <?php foreach ($instructores as $i): ?>
                                    <option value="<?php echo htmlspecialchars($i['inst_nombres'] . ' ' . $i['inst_apellidos']); ?>"><?php echo htmlspecialchars($i['inst_nombres'] . ' ' . $i['inst_apellidos']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="filter-input-group">
                            <label style="font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; margin-bottom: 6px;">Ambiente</label>
                            <select id="filtro-ambiente" class="clean-input" style="width: 100%; outline: none; box-sizing: border-box;">
                                <option value="">Todos los ambientes</option>
                                <?php foreach ($ambientes as $a): ?>
                                    <option value="<?php echo htmlspecialchars($a['amb_nombre']); ?>"><?php echo htmlspecialchars($a['amb_nombre']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="filter-input-group">
                            <label style="font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; margin-bottom: 6px;">Estado</label>
                            <select id="filtro-estado" class="clean-input" style="width: 100%; outline: none; box-sizing: border-box;">
                                <option value="">Ver Todo</option>
                                <option value="Activa">Activa</option>
                                <option value="Pendiente">Pendiente</option>
                                <option value="Finalizada">Finalizada</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Centered View Switcher -->
            <div style="text-align: center; margin-bottom: 30px;" class="animate-up">
                <div class="view-switcher-clean">
                    <button class="switcher-btn active" id="btn-table-view" onclick="switchView('table', this)">
                        <i data-lucide="menu" style="width: 14px;"></i> Vista de Tabla
                    </button>
                    <button class="switcher-btn" id="btn-calendar-view" onclick="switchView('calendar', this)">
                        <i data-lucide="calendar" style="width: 14px;"></i> Visualización Temporal
                    </button>
                </div>
            </div>

            <div id="table-view" class="table-view-container animate-up" style="max-width: 100%; padding: 0;">
                <div class="table-card-coordinator" style="max-width: 100%; margin-left: 0; margin-right: 0;">
                    <table class="premium-data-table coordinator-style" id="tabla-asignaciones">
                        <thead>
                            <tr>
                                <th>IDENTIFICACIÓN</th>
                                <th>INSTRUCTOR</th>
                                <th>PROGRAMA</th>
                                <th>AMBIENTE</th>
                                <th>VIGENCIA</th>
                                <th>ESTADO</th>
                                <th style="text-align: right;">OPERACIONES</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($registros)): ?>
                                <tr><td colspan="7" style="text-align: center; padding: 100px; color: var(--slate-400);">No se encontraron asignaciones.</td></tr>
                            <?php else: ?>
                                <?php foreach ($registros as $it): ?>
                                    <tr data-ficha="<?php echo htmlspecialchars($it['ficha_numero'] ?? ''); ?>" data-instructor="<?php echo htmlspecialchars($it['instructor_nombre'] ?? ''); ?>" data-ambiente="<?php echo htmlspecialchars($it['ambiente_nombre'] ?? ''); ?>" data-inicio="<?php echo $it['asig_fecha_inicio']; ?>" data-fin="<?php echo $it['asig_fecha_fin']; ?>">
                                        <td><span class="badge-ficha"><?php echo htmlspecialchars($it['ficha_numero'] ?? 'N/A'); ?></span></td>
                                        <td><div style="font-weight: 700; color: var(--slate-900);"><?php echo htmlspecialchars($it['instructor_nombre'] ?? ''); ?></div></td>
                                        <td><div style="font-size: 13px; color: var(--slate-500); max-width: 250px; font-weight: 600;"><?php echo htmlspecialchars($it['programa_nombre'] ?? 'N/A'); ?></div></td>
                                        <td><div style="display: flex; align-items: center; gap: 8px; font-weight: 600;"><i data-lucide="map-pin" style="width: 14px; color: var(--sena-green);"></i><?php echo htmlspecialchars($it['ambiente_nombre'] ?? 'N/A'); ?></div></td>
                                        <td><div style="font-size: 12px; font-weight: 700; color: var(--slate-600);"><?php echo date('d/m', strtotime($it['asig_fecha_inicio'])); ?> - <?php echo date('d/m', strtotime($it['asig_fecha_fin'])); ?></div></td>
                                        <td><?php $hoy = date('Y-m-d'); $status = 'Activa'; if ($it['asig_fecha_fin'] < $hoy) $status = 'Finalizada'; elseif ($it['asig_fecha_inicio'] > $hoy) $status = 'Pendiente'; ?>
                                            <span class="status-capsule status-<?php echo strtolower($status); ?>"><?php echo $status; ?></span>
                                        </td>
                                        <td><div style="display: flex; gap: 8px; justify-content: flex-end;"><a href="<?php echo BASE_PATH; ?>asignacion/ver/<?php echo $it['asig_id']; ?>" class="action-circle-btn btn-view"><i data-lucide="eye" style="width: 16px;"></i></a><a href="<?php echo BASE_PATH; ?>asignacion/editar/<?php echo $it['asig_id']; ?>" class="action-circle-btn btn-edit"><i data-lucide="edit-3" style="width: 16px;"></i></a><a href="<?php echo BASE_PATH; ?>asignacion/eliminar/<?php echo $it['asig_id']; ?>" onclick="return confirm('¿Eliminar?')" class="action-circle-btn btn-delete"><i data-lucide="trash-2" style="width: 16px;"></i></a></div></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="calendar-view" class="calendar-view-container" style="display: none; max-width: 100%; padding: 0;">
                <div class="calendar-card-coordinator" style="max-width: 100%; margin-left: 0; margin-right: 0; border: 1px solid #e5e7eb; border-radius: 20px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); overflow: hidden; background: white;">
                    
                    <!-- Header del calendario estilo Dashboard -->
                    <div style="padding: 24px 32px; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center; background: white;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 40px; height: 40px; background: #f3f4f6; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                <i data-lucide="calendar" style="width: 20px; height: 20px; color: #374151;"></i>
                            </div>
                            <div>
                                <h2 style="font-size: 18px; font-weight: 700; color: #1f2937; margin: 0;">Calendario de Asignaciones</h2>
                                <p style="font-size: 13px; color: #6b7280; margin: 4px 0 0;">Visualización mensual de asignaciones programadas</p>
                            </div>
                        </div>
                        <div style="display: flex; gap: 24px; align-items: center;">
                            <!-- Selector de Vista -->
                            <div style="display: flex; gap: 4px; background: #f3f4f6; padding: 4px; border-radius: 10px;">
                                <button class="btn-vista active" onclick="cambiarVistaCalendario('mes', this)" style="padding: 8px 16px; border: none; background: white; color: #39A900; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; transition: all 0.2s; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                                    Mes
                                </button>
                                <button class="btn-vista" onclick="cambiarVistaCalendario('semana', this)" style="padding: 8px 16px; border: none; background: transparent; color: #6b7280; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s;">
                                    Semana
                                </button>
                                <button class="btn-vista" onclick="cambiarVistaCalendario('dia', this)" style="padding: 8px 16px; border: none; background: transparent; color: #6b7280; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s;">
                                    Día
                                </button>
                            </div>
                            
                            <!-- Navegación -->
                            <div style="display: flex; gap: 12px; align-items: center;">
                                <button onclick="navCalendar(-1)" style="background: none; border: none; color: #9ca3af; cursor: pointer; padding: 4px; transition: color 0.2s;" onmouseover="this.style.color='#1f2937'" onmouseout="this.style.color='#9ca3af'">
                                    <i data-lucide="chevron-left" style="width: 20px; height: 20px;"></i>
                                </button>
                                <span id="mes-titulo" style="font-size: 15px; font-weight: 700; color: #1f2937; min-width: 140px; text-align: center;">Enero 2026</span>
                                <button onclick="navCalendar(1)" style="background: none; border: none; color: #9ca3af; cursor: pointer; padding: 4px; transition: color 0.2s;" onmouseover="this.style.color='#1f2937'" onmouseout="this.style.color='#9ca3af'">
                                    <i data-lucide="chevron-right" style="width: 20px; height: 20px;"></i>
                                </button>
                                <button onclick="navCalendar(0)" style="margin-left: 8px; background: #39A900; color: white; border: none; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.background='#2d8500'" onmouseout="this.style.background='#39A900'">
                                    Hoy
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Calendario -->
                    <div id="calendar-grid" class="cal-grid-clean" style="padding: 32px; background: #fdfdfd; gap: 16px; grid-template-columns: repeat(5, 1fr);"></div>
                </div>
            </div>
        </div>

    <?php else: ?>
        <!-- Admin/Instructor Hero -->
        <div class="dashboard-hero fade-in">
            <div class="hero-wrapper" style="display: flex; flex-direction: column; align-items: center; text-align: center; max-width: 1200px; margin: 0 auto;">
                <h1 style="font-size: 56px; font-weight: 950; margin: 0 0 16px; color: white;">Dashboard Institucional</h1>
                <p style="font-size: 18px; opacity: 0.9; max-width: 750px; margin: 0 auto 40px;">Sistema Central de Programación Académica SENA.</p>
                <div style="display: flex; flex-direction: column; align-items: center; gap: 24px;">
                    <div class="glass-premium" style="padding: 14px 28px; border-radius: 100px; display: flex; align-items: center; gap: 14px; width: 100%; max-width: 500px; background: rgba(255,255,255,0.1); backdrop-filter: blur(10px);">
                        <i data-lucide="search" style="width: 20px; color: white;"></i>
                        <input type="text" placeholder="Buscar por ficha..." style="background: transparent; border: none; color: white; width: 100%; outline: none; font-size: 15px;">
                    </div>
                    <a href="<?php echo BASE_PATH; ?>asignacion/crear" class="tab-btn-premium active" style="background: white; color: var(--sena-dark-green); padding: 16px 36px; border-radius: 20px;"><i data-lucide="plus-circle"></i> Nueva Asignación</a>
                </div>
            </div>
        </div>

        <div class="stats-grid-floating">
            <div class="stat-premium-box"><div class="val-text"><?php echo $totalAsignaciones; ?></div><div class="label-text">Totales</div></div>
            <div class="stat-premium-box"><div class="val-text"><?php echo $asignacionesActivas; ?></div><div class="label-text">Activas</div></div>
            <div class="stat-premium-box"><div class="val-text">Próximas</div><div class="label-text">En Cola</div></div>
            <div class="stat-premium-box"><div class="val-text"><?php echo count($fichas); ?></div><div class="label-text">Fichas</div></div>
        </div>

        <div class="filters-section-premium">
            <div class="filters-card-premium">
                <h3 style="margin-bottom: 24px;"><i data-lucide="filter"></i> Filtros Avanzados</h3>
                <form id="form-filtros-premium-alt">
                    <div class="filter-grid-layout">
                        <input type="text" class="premium-input" placeholder="Número de Ficha">
                        <select class="premium-select"><option value="">Instructor</option></select>
                        <select class="premium-select"><option value="">Ambiente</option></select>
                        <select class="premium-select"><option value="">Estado</option></select>
                    </div>
                </form>
            </div>
        </div>

        <div class="view-switcher-premium">
            <button class="tab-btn-premium active" onclick="switchView('table', this)"><i data-lucide="list"></i> Tabla</button>
            <button class="tab-btn-premium" onclick="switchView('calendar', this)"><i data-lucide="calendar"></i> Calendario</button>
        </div>

        <div id="table-view" class="table-view-container">
            <div class="table-card-premium">
                <table class="premium-data-table">
                    <thead><tr><th>IDENTIFICACIÓN</th><th>INSTRUCTOR</th><th>PROGRAMA</th><th>AMBIENTE</th><th>OPERACIONES</th></tr></thead>
                    <tbody><!-- Similar content --></tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Modal de Lista de Eventos por Día -->
<div id="modal-lista-eventos" class="modal-premium">
    <div class="modal-content-premium">
        <div class="modal-header-v2">
            <div style="display: flex; align-items: center; gap: 16px;">
                <div style="width: 48px; height: 48px; background: #eff6ff; border-radius: 16px; display: flex; align-items: center; justify-content: center; color: #3b82f6;">
                    <i data-lucide="calendar-days" style="width: 24px; height: 24px;"></i>
                </div>
                <div>
                    <h2 style="margin: 0 0 4px 0; font-size: 20px; font-weight: 800; color: #0f172a;">Asignaciones del Día</h2>
                    <div id="modal-lista-fecha" style="color: #64748b; font-weight: 600; font-size: 14px;">Fecha</div>
                </div>
            </div>
            <button onclick="closeModalLista()" style="background: white; border: 1px solid #e2e8f0; color: #64748b; width: 36px; height: 36px; border-radius: 10px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s;" onmouseover="this.style.background='#f1f5f9'; this.style.color='#0f172a'" onmouseout="this.style.background='white'; this.style.color='#64748b'"><i data-lucide="x" style="width: 18px;"></i></button>
        </div>
        
        <div id="modal-lista-body" class="modal-body-v2" style="max-height: 400px; overflow-y: auto;">
            <!-- Content injected by JS -->
        </div>
    </div>
</div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
    function switchView(view, btn) {
        document.querySelectorAll('.tab-btn-premium, .switcher-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('table-view').style.display = view === 'table' ? 'block' : 'none';
        document.getElementById('calendar-view').style.display = view === 'calendar' ? 'block' : 'none';
        if (view === 'calendar') renderPremiumCalendar();
    }

    const filters = {
        ficha: document.getElementById('filtro-ficha'),
        instructor: document.getElementById('filtro-instructor'),
        ambiente: document.getElementById('filtro-ambiente'),
        estado: document.getElementById('filtro-estado')
    };

    if (filters.ficha) {
        Object.values(filters).forEach(input => input.addEventListener('input', runFilters));
    }

    function runFilters() {
        const f_val = filters.ficha ? filters.ficha.value.toLowerCase() : '';
        const i_val = filters.instructor ? filters.instructor.value : '';
        const a_val = filters.ambiente ? filters.ambiente.value : '';
        const e_val = filters.estado ? filters.estado.value : '';

        document.querySelectorAll('#tabla-asignaciones tbody tr').forEach(tr => {
            if (tr.cells.length <= 1) return;
            let show = true;
            if (f_val && !tr.dataset.ficha.toLowerCase().includes(f_val)) show = false;
            if (i_val && tr.dataset.instructor !== i_val) show = false;
            if (a_val && tr.dataset.ambiente !== a_val) show = false;
            if (e_val) {
                const status = tr.querySelector('.status-capsule').textContent.trim();
                if (status !== e_val) show = false;
            }
            tr.style.display = show ? '' : 'none';
        });
    }

    function limpiarFiltrosPremium() {
        Object.values(filters).forEach(f => { if(f) f.value = ''; });
        runFilters();
    }

    let curDate = new Date();
    let currentCalView = 'mes'; // 'mes', 'semana', 'dia'
    const meshNoms = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
    const userRole = '<?php echo ($_SESSION['usuario_rol'] ?? $_SESSION['rol'] ?? ''); ?>';
    const mainDays = ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];
    
    function cambiarVistaCalendario(viewTarget, element) {
        // Actualizar UI de botones
        document.querySelectorAll('.btn-vista').forEach(b => {
            b.classList.remove('active');
            b.style.background = 'transparent';
            b.style.color = '#6b7280';
            b.style.boxShadow = 'none';
        });
        element.classList.add('active');
        element.style.background = 'white';
        element.style.color = '#39A900';
        element.style.boxShadow = '0 1px 2px rgba(0,0,0,0.05)';
        
        currentCalView = viewTarget;
        renderPremiumCalendar();
    }

    function navCalendar(dir) {
        if (dir === 0) {
            curDate = new Date();
        } else {
            if (currentCalView === 'mes') {
                curDate.setMonth(curDate.getMonth() + dir);
            } else if (currentCalView === 'semana') {
                curDate.setDate(curDate.getDate() + (dir * 7));
            } else if (currentCalView === 'dia') {
                curDate.setDate(curDate.getDate() + dir);
                // Si es coordinador saltar fines de semana en navegación diaria
                if (userRole === 'Coordinador') {
                    if (curDate.getDay() === 6) curDate.setDate(curDate.getDate() + (dir > 0 ? 2 : -1));
                    if (curDate.getDay() === 0) curDate.setDate(curDate.getDate() + (dir > 0 ? 1 : -2));
                }
            }
        }
        renderPremiumCalendar();
    }

    function renderPremiumCalendar() {
        if (currentCalView === 'mes') renderCalMes();
        else if (currentCalView === 'semana') renderCalSemana();
        else if (currentCalView === 'dia') renderCalDia();
        
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }
    
    function getStartOfWeek(date) {
        const d = new Date(date);
        const day = d.getDay();
        const diff = d.getDate() - day; // DOMINGO como inicio de semana
        return new Date(d.setDate(diff));
    }

    function renderCalDia() {
        const grid = document.getElementById('calendar-grid');
        const title = document.getElementById('mes-titulo');
        const dataArr = <?php echo json_encode($registros); ?>;
        
        // Formatear título (Ej: 14 Marzo 2026)
        title.textContent = `${curDate.getDate()} ${meshNoms[curDate.getMonth()]} ${curDate.getFullYear()}`;
        
        // Single column grid
        grid.style.gridTemplateColumns = '1fr';
        grid.innerHTML = '';
        
        // Day Label
        const dayName = mainDays[curDate.getDay()];
        const h = document.createElement('div');
        h.style.textAlign = 'center'; h.style.fontWeight = '800'; h.style.fontSize = '14px'; h.style.color = '#39A900';
        h.style.padding = '8px 0'; h.style.textTransform = 'uppercase'; h.textContent = `${dayName} ${curDate.getDate()}`;
        grid.appendChild(h);
        
        // Event List or Empty State
        const cellDateDateStr = curDate.toDateString();
        const dayEvents = dataArr.filter(ev => {
            const s = new Date(ev.asig_fecha_inicio);
            const e = new Date(ev.asig_fecha_fin);
            const targetDate = new Date(curDate);
            // Reset times for accurate comparison
            s.setHours(0,0,0,0);
            e.setHours(23,59,59,999);
            targetDate.setHours(12,0,0,0);
            return targetDate >= s && targetDate <= e;
        });
        
        const cell = document.createElement('div');
        cell.className = 'cal-day-box';
        cell.style.cssText = 'min-height: 400px; padding: 24px; background: white; border: 1px solid #e5e7eb; border-radius: 16px; display: flex; flex-direction: column; gap: 12px;';
        
        if (dayEvents.length === 0) {
            cell.innerHTML = `
                <div style="height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #94a3b8; gap: 12px;">
                    <i data-lucide="coffee" style="width: 48px; height: 48px; opacity: 0.5;"></i>
                    <div style="font-weight: 600;">No hay asignaciones para este día</div>
                </div>`;
        } else {
            dayEvents.forEach(ev => {
                const item = document.createElement('div');
                item.className = 'day-event-list-item';
                item.innerHTML = `
                    <div style="display: flex; gap: 16px; align-items: center;">
                        <div style="background: #f0fdf4; color: #16a34a; width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i data-lucide="book" style="width: 24px;"></i>
                        </div>
                        <div>
                            <div class="day-event-list-title">
                                Ficha: ${ev.ficha_numero || ev.fich_numero}
                            </div>
                            <div class="day-event-list-subtitle">Instructor: ${ev.instructor_nombre}</div>
                            <div class="day-event-list-subtitle" style="color: #94a3b8; font-size: 11px;">${ev.programa_nombre}</div>
                            <div class="day-event-list-subtitle" style="color: #64748b; font-size: 11px;"><i data-lucide="map-pin" style="width:10px;display:inline;"></i> Ambiente: ${ev.ambiente_nombre}</div>
                        </div>
                    </div>
                    <div style="background: white; border: 1px solid #e2e8f0; padding: 10px; border-radius: 10px; color: #39A900; transition: all 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                        <i data-lucide="arrow-right" style="width: 18px;"></i>
                    </div>
                `;
                item.onclick = function() { openDetail(ev); };
                cell.appendChild(item);
            });
        }
        grid.appendChild(cell);
    }
    
    function renderCalSemana() {
        const grid = document.getElementById('calendar-grid');
        const title = document.getElementById('mes-titulo');
        const dataArr = <?php echo json_encode($registros); ?>;
        const today = new Date();
        
        const startOfWeek = getStartOfWeek(curDate);
        let endOfWeek = new Date(startOfWeek);
        endOfWeek.setDate(startOfWeek.getDate() + 6);
        
        // Define displayed days based on role
        let dispDays = 7;
        let startIndex = 0;
        if (userRole === 'Coordinador') {
            dispDays = 5;
            startIndex = 1; // start on Lunes
            startOfWeek.setDate(startOfWeek.getDate() + 1); // move start object to Mon
            endOfWeek.setDate(endOfWeek.getDate() - 1); // move end object to Fri
        }
        
        // Formatear título (Ej: 2 - 8 Marzo 2026)
        let monthStr = meshNoms[startOfWeek.getMonth()] === meshNoms[endOfWeek.getMonth()] ? 
            meshNoms[startOfWeek.getMonth()] : 
            `${meshNoms[startOfWeek.getMonth()]} - ${meshNoms[endOfWeek.getMonth()]}`;
            
        title.textContent = `${startOfWeek.getDate()} al ${endOfWeek.getDate()} de ${monthStr} ${startOfWeek.getFullYear()}`;
        
        grid.style.gridTemplateColumns = `repeat(${dispDays}, 1fr)`;
        grid.innerHTML = '';
        
        const workDays = userRole === 'Coordinador' ? ['Lun', 'Mar', 'Mié', 'Jue', 'Vie'] : mainDays;
        
        // Headers
        for(let i = 0; i < dispDays; i++) {
            const tempDate = new Date(startOfWeek);
            tempDate.setDate(startOfWeek.getDate() + i);
            
            const isToday = tempDate.toDateString() === today.toDateString();
            
            const h = document.createElement('div');
            h.style.textAlign = 'center'; h.style.fontWeight = '600'; h.style.fontSize = '12px'; h.style.color = isToday ? '#39A900' : '#6b7280';
            h.style.padding = '8px 0'; h.style.textTransform = 'uppercase'; 
            h.innerHTML = `${workDays[i]} <br><span style="font-size:18px; font-weight:800; color:${isToday ? '#39A900' : '#0f172a'}">${tempDate.getDate()}</span>`;
            grid.appendChild(h);
        }
        
        // Cells
        for(let i = 0; i < dispDays; i++) {
            const cellDate = new Date(startOfWeek);
            cellDate.setDate(startOfWeek.getDate() + i);
            
            const isToday = cellDate.toDateString() === today.toDateString();
            
            const cell = document.createElement('div');
            cell.className = 'cal-day-box';
            let dayStyle = 'min-height: 400px; padding: 12px; background: white; border: 1px solid #e5e7eb; border-radius: 16px; transition: all 0.2s; position: relative; overflow-y: auto; display: flex; flex-direction: column; gap: 8px;';
            if (isToday) {
                dayStyle = 'min-height: 400px; padding: 12px; background: #f0fdf4; border: 2px solid #39A900; border-radius: 16px; transition: all 0.2s; position: relative; overflow-y: auto; display: flex; flex-direction: column; gap: 8px;';
            }
            cell.style.cssText = dayStyle;
            
            const dayEvents = dataArr.filter(ev => {
                const s = new Date(ev.asig_fecha_inicio);
                const e = new Date(ev.asig_fecha_fin);
                // Reset times
                s.setHours(0,0,0,0);
                e.setHours(23,59,59,999);
                const target = new Date(cellDate);
                target.setHours(12,0,0,0);
                return target >= s && target <= e;
            });
            
            if (dayEvents.length === 0) {
                 cell.innerHTML = `<div style="text-align: center; color: #cbd5e1; font-size: 11px; margin-top: 20px;">Sin asignaciones</div>`;
            } else {
                dayEvents.forEach(asig => {
                    const eTag = document.createElement('div');
                    eTag.style.cssText = 'background: white; border: 1px solid #e2e8f0; border-left: 4px solid #39A900; color: #0f172a; padding: 10px; border-radius: 8px; font-size: 11px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); cursor: pointer; transition: all 0.2s;';
                    eTag.onmouseover = function() { this.style.transform = 'translateY(-2px)'; this.style.boxShadow = '0 6px 12px rgba(0,0,0,0.05)'; };
                    eTag.onmouseout = function() { this.style.transform = 'translateY(0)'; this.style.boxShadow = '0 2px 4px rgba(0,0,0,0.02)'; };
                    
                    eTag.innerHTML = `
                        <div style="font-weight: 800; margin-bottom: 4px;">Ficha: ${asig.ficha_numero || asig.fich_numero}</div>
                        <div style="color: #64748b;">${asig.instructor_nombre.split(' ')[0]}</div>
                    `;
                    eTag.onclick = (e) => { e.stopPropagation(); openDetail(asig); };
                    cell.appendChild(eTag);
                });
            }
            
            grid.appendChild(cell);
        }
    }

    function renderCalMes() {
        const grid = document.getElementById('calendar-grid');
        const title = document.getElementById('mes-titulo');
        const y = curDate.getFullYear();
        const m = curDate.getMonth();
        title.textContent = `${meshNoms[m]} ${y}`;
        grid.innerHTML = '';

        const days = userRole === 'Coordinador' ? ['Lun', 'Mar', 'Mié', 'Jue', 'Vie'] : ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];
        days.forEach(d => {
            const h = document.createElement('div');
            h.style.textAlign = 'center'; h.style.fontWeight = '600'; h.style.fontSize = '12px'; h.style.color = '#6b7280';
            h.style.padding = '8px 0'; h.style.textTransform = 'uppercase'; h.textContent = d;
            grid.appendChild(h);
        });

        const first = new Date(y, m, 1).getDay();
        const last = new Date(y, m + 1, 0).getDate();
        const prevLast = new Date(y, m, 0).getDate();

        let emptyCells = 0;
        if (userRole === 'Coordinador') {
            emptyCells = (first === 0 || first === 6) ? 0 : first - 1; 
        } else {
            emptyCells = first;
        }

        for (let i = emptyCells; i > 0; i--) {
            const di = document.createElement('div');
            di.style.cssText = 'min-height: 120px; padding: 12px; background: white; border: 1px solid #e5e7eb; border-radius: 8px; opacity: 0.5; overflow: hidden; display: flex; flex-direction: column;';
            di.innerHTML = `<div style="font-size: 13px; color: #9ca3af; font-weight: 600; margin-bottom: 8px; text-align: left;">${prevLast - i + 1}</div>`;
            grid.appendChild(di);
        }

        const dataArr = <?php echo json_encode($registros); ?>;
        const today = new Date();

        for (let d = 1; d <= last; d++) {
            const cellDate = new Date(y, m, d);
            const isToday = cellDate.toDateString() === today.toDateString();
            const dayOfWeek = cellDate.getDay();
            if (userRole === 'Coordinador' && (dayOfWeek === 0 || dayOfWeek === 6)) continue;
            
            const cell = document.createElement('div');
            cell.className = 'cal-day-box';
            let dayStyle = 'min-height: 140px; padding: 12px; background: white; border: 1px solid #e5e7eb; border-radius: 16px; transition: all 0.2s; cursor: pointer; position: relative; overflow: hidden;';
            if (isToday) {
                dayStyle = 'min-height: 140px; padding: 12px; background: #f0fdf4; border: 2px solid #39A900; border-radius: 16px; transition: all 0.2s; cursor: pointer; position: relative; overflow: hidden;';
            }
            cell.style.cssText = dayStyle;
            
            cell.innerHTML = `<div style="font-size: 14px; color: ${isToday ? '#39A900' : '#1f2937'}; font-weight: ${isToday ? '700' : '500'}; margin-bottom: 4px;">${d}</div>`;
            
            // Hover effect
            cell.onmouseenter = function() { if (!isToday) this.style.background = '#f9fafb'; };
            cell.onmouseleave = function() { if (!isToday) this.style.background = 'white'; };
            
            const dayEvents = dataArr.filter(ev => {
                const s = new Date(ev.asig_fecha_inicio);
                const e = new Date(ev.asig_fecha_fin);
                return cellDate >= s && cellDate <= e;
            });

            if (dayEvents.length > 0) {
                const wrap = document.createElement('div');
                wrap.style.display = 'flex'; wrap.style.flexDirection = 'column'; wrap.style.gap = '2px';
                
                dayEvents.slice(0, 2).forEach(asig => {
                    const eTag = document.createElement('div');
                    eTag.style.cssText = 'background: #39A900; color: white; padding: 4px 6px; border-radius: 4px; font-size: 10px; margin-bottom: 2px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; cursor: pointer; font-weight: 500;';
                    eTag.title = `${asig.instructor_nombre} - Ficha ${asig.ficha_numero}`;
                    eTag.innerHTML = `📚 ${asig.ficha_numero || asig.fich_numero}`;
                    eTag.onclick = (e) => { e.stopPropagation(); openDetail(asig); };
                    wrap.appendChild(eTag);
                });
                
                if (dayEvents.length > 2) {
                    const moreTag = document.createElement('div');
                    moreTag.style.cssText = 'font-size: 10px; color: #6b7280; margin-top: 4px; font-weight: 700; cursor: pointer; padding: 2px 4px; border-radius: 4px; display: inline-block;';
                    moreTag.textContent = `+${dayEvents.length - 2} más`;
                    moreTag.onmouseover = function() { this.style.background = '#f1f5f9'; this.style.color = '#0f172a'; };
                    moreTag.onmouseout = function() { this.style.background = 'transparent'; this.style.color = '#6b7280'; };
                    moreTag.onclick = (e) => { 
                        e.stopPropagation(); 
                        showAllEventsForDay(cellDate, dayEvents); 
                    };
                    wrap.appendChild(moreTag);
                }
                
                cell.appendChild(wrap);
            }
            cell.onclick = () => { if(dayEvents.length === 1) openDetail(dayEvents[0]); else if(dayEvents.length > 1) showAllEventsForDay(cellDate, dayEvents); };
            grid.appendChild(cell);
        }
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }
    
    function showAllEventsForDay(date, events) {
        document.getElementById('modal-lista-fecha').textContent = `${date.getDate()} de ${meshNoms[date.getMonth()]} del ${date.getFullYear()}`;
        const bodyObj = document.getElementById('modal-lista-body');
        bodyObj.innerHTML = '';
        
        events.forEach(ev => {
            const item = document.createElement('div');
            item.className = 'day-event-list-item';
            item.innerHTML = `
                <div>
                    <div class="day-event-list-title">
                        <span style="display:inline-block; width:8px; height:8px; border-radius:50%; background:#39A900;"></span> 
                        Ficha: ${ev.ficha_numero || ev.fich_numero}
                    </div>
                    <div class="day-event-list-subtitle">Inst: ${ev.instructor_nombre}</div>
                    <div class="day-event-list-subtitle" style="color: #94a3b8; font-size: 11px;">${ev.programa_nombre}</div>
                </div>
                <div style="background: #f8fafc; padding: 8px; border-radius: 8px; color: #39A900; box-shadow: 0 2px 4px rgba(0,0,0,0.02)">
                    <i data-lucide="chevron-right" style="width: 16px;"></i>
                </div>
            `;
            item.onclick = function() { 
                closeModalLista();
                openDetail(ev); 
            };
            bodyObj.appendChild(item);
        });
        
        document.getElementById('modal-lista-eventos').style.display = 'block';
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }
    
    function closeModalLista() { document.getElementById('modal-lista-eventos').style.display = 'none'; }

    function openDetail(ev) {
        document.getElementById('modal-ficha-num').textContent = `${ev.ficha_numero || ev.fich_numero}`;
        document.getElementById('modal-body').innerHTML = `
            <div class="modal-info-card">
                <span class="modal-info-label"><i data-lucide="user" style="width: 12px; display: inline-block; vertical-align: middle; margin-right: 4px;"></i> Instructor Asignado</span>
                <span class="modal-info-value">${ev.instructor_nombre}</span>
            </div>
            <div class="modal-info-card">
                <span class="modal-info-label"><i data-lucide="book-open" style="width: 12px; display: inline-block; vertical-align: middle; margin-right: 4px;"></i> Programa de Formación</span>
                <span class="modal-info-value">${ev.programa_nombre}</span>
            </div>
        `;
        document.getElementById('modal-btn-edit').href = `<?php echo BASE_PATH; ?>asignacion/editar/${ev.asig_id}`;
        document.getElementById('modal-detalle').style.display = 'block';
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    function closeModal() { document.getElementById('modal-detalle').style.display = 'none'; }
    window.onclick = function(event) { 
        if (event.target == document.getElementById('modal-detalle')) closeModal(); 
        if (event.target == document.getElementById('modal-lista-eventos')) closeModalLista();
    }
    if (typeof lucide !== 'undefined') lucide.createIcons();
    
    // Auto-init for Coordinator
    if (userRole === 'Coordinador') {
        const btn = document.getElementById('btn-table-view');
        if (btn) btn.classList.add('active');
    }
</script>

<!-- Modal Detalle (moved to match flow and layer index) -->
<div id="modal-detalle" class="modal-premium" style="z-index: 1010;">
    <div class="modal-content-premium">
        <div class="modal-header-v2">
            <div style="display: flex; align-items: center; gap: 16px;">
                <div style="width: 48px; height: 48px; background: #f0fdf4; border-radius: 16px; display: flex; align-items: center; justify-content: center; color: #16a34a;">
                    <i data-lucide="info" style="width: 24px; height: 24px;"></i>
                </div>
                <div>
                    <h2 id="modal-title" style="margin: 0 0 4px 0; font-size: 20px; font-weight: 800; color: #0f172a;">Detalles de Asignación</h2>
                    <div id="modal-subtitle" style="color: #64748b; font-weight: 600; font-size: 13px; display: flex; align-items: center; gap: 6px;">
                        <span style="display: inline-block; width: 6px; height: 6px; border-radius: 50%; background: #39A900;"></span> 
                        FICHA #<span id="modal-ficha-num">0000000</span>
                    </div>
                </div>
            </div>
            <button onclick="closeModal()" style="background: white; border: 1px solid #e2e8f0; color: #64748b; width: 36px; height: 36px; border-radius: 10px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s;" onmouseover="this.style.background='#f1f5f9'; this.style.color='#0f172a'" onmouseout="this.style.background='white'; this.style.color='#64748b'"><i data-lucide="x" style="width: 18px;"></i></button>
        </div>
        
        <div id="modal-body" class="modal-body-v2">
            <!-- Content injected by JS -->
        </div>
        
        <div class="modal-footer-v2">
            <button onclick="closeModal()" class="modal-btn-secondary">Cerrar</button>
            <a id="modal-btn-edit" href="#" class="modal-btn-primary">
                <i data-lucide="edit-2" style="width: 16px; margin-right: 8px;"></i> Modificar
            </a>
        </div>
    </div>
</div>
