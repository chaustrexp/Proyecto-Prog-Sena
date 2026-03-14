<?php
// Vista: Dashboard Principal (Premium Redesign)
$rol = $_SESSION['usuario_rol'] ?? $_SESSION['rol'] ?? 'Instructor';
$nombre = $_SESSION['usuario_nombre'] ?? $_SESSION['nombre'] ?? 'Usuario';
?>

<style>
    :root {
        --sena-green: #39A900;
        --sena-dark-green: #064e3b;
        --premium-gradient: linear-gradient(135deg, #064e3b 0%, #39A900 100%);
        --slate-900: #0f172a;
        --slate-800: #1e293b;
        --slate-700: #334155;
        --slate-500: #64748b;
        --bg-light: #f8fafc;
    }

    .dashboard-wrapper {
        background: var(--bg-light);
        min-height: 100vh;
        padding-bottom: 60px;
    }

    /* Hero Section */
    .dashboard-hero {
        background: var(--premium-gradient);
        padding: 60px 40px 100px;
        border-radius: 0 0 50px 50px;
        color: white;
        margin-bottom: -60px;
        position: relative;
        overflow: hidden;
    }

    .hero-container {
        max-width: 1400px;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        z-index: 2;
    }

    .hero-text-wrap h1 {
        font-size: 38px;
        font-weight: 950;
        margin: 0;
        letter-spacing: -1.5px;
        color: white !important;
        text-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .hero-text-wrap p {
        font-size: 16px;
        opacity: 0.9;
        margin-top: 10px;
        font-weight: 500;
        color: rgba(255,255,255,0.9) !important;
    }

    .hero-badge {
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(10px);
        padding: 6px 16px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 16px;
        display: inline-block;
        border: 1px solid rgba(255,255,255,0.1);
    }

    .btn-hero-action {
        background: white;
        color: var(--sena-dark-green);
        padding: 14px 28px;
        border-radius: 16px;
        font-weight: 800;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    .btn-hero-action:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }

    /* Content Layout */
    .dashboard-content-grid {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px;
        display: grid;
        grid-template-columns: 1fr;
        gap: 32px;
    }

    .section-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        padding: 0 10px;
    }

    .section-header i {
        color: var(--sena-green);
        background: white;
        padding: 8px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.03);
    }

    .section-header h2 {
        font-size: 20px;
        font-weight: 800;
        color: var(--slate-800);
        margin: 0;
    }
</style>

<div class="main-content dashboard-wrapper">
    <!-- Hero Section -->
    <div class="dashboard-hero fade-in">
        <div class="hero-container">
            <div class="hero-text-wrap animate-up" style="animation-delay: 0.1s;">
                <span class="hero-badge">Portal de Gestión Académica</span>
                <h1>
                    <?php 
                        $primerNombre = explode(' ', trim($nombre))[0] ?? '';
                        $esFemenino = (strtolower(substr($primerNombre, -1)) === 'a');
                        $txtInstructor = $esFemenino ? 'Bienvenida <span style="font-weight: 300;">Instructora,</span><br>' : 'Bienvenido <span style="font-weight: 300;">Instructor,</span><br>';
                        
                        if ($rol === 'Coordinador') echo 'Bienvenido <span style="font-weight: 300;">Coordinador,</span><br>' . $nombre;
                        elseif ($rol === 'Instructor') echo $txtInstructor . $nombre;
                        else echo 'Panel de Administración'; 
                    ?>
                </h1>
                <p>
                    <?php 
                        if ($rol === 'Coordinador') echo 'Gestión estratégica y seguimiento de la formación profesional.';
                        elseif ($rol === 'Instructor') echo 'Mira tu agenda y actividades pedagógicas asignadas.';
                        else echo 'Supervisión global de la infraestructura y recursos del centro.'; 
                    ?>
                </p>
            </div>
            
            <?php if ($rol === 'Coordinador'): ?>
            <div class="hero-quick-actions glass-premium animate-up" style="animation-delay: 0.3s; padding: 24px; border-radius: 32px; min-width: 300px;">
                <h3 style="font-size: 14px; font-weight: 800; margin: 0 0 20px; text-transform: uppercase; letter-spacing: 1px; opacity: 0.8;">Acciones Rápidas</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <a href="<?php echo BASE_PATH; ?>asignacion/crear" style="background: white; color: var(--sena-dark-green); padding: 12px; border-radius: 16px; text-decoration: none; display: flex; flex-direction: column; align-items: center; gap: 8px; font-size: 11px; font-weight: 800; transition: all 0.3s;">
                        <i data-lucide="calendar-plus" style="width: 20px;"></i>
                        Asignación
                    </a>
                    <a href="<?php echo BASE_PATH; ?>ficha/crear" style="background: rgba(255,255,255,0.1); color: white; padding: 12px; border-radius: 16px; text-decoration: none; display: flex; flex-direction: column; align-items: center; gap: 8px; font-size: 11px; font-weight: 800; border: 1px solid rgba(255,255,255,0.2); transition: all 0.3s;">
                        <i data-lucide="file-plus" style="width: 20px;"></i>
                        Ficha
                    </a>
                    <a href="<?php echo BASE_PATH; ?>programa/crear" style="background: rgba(255,255,255,0.1); color: white; padding: 12px; border-radius: 16px; text-decoration: none; display: flex; flex-direction: column; align-items: center; gap: 8px; font-size: 11px; font-weight: 800; border: 1px solid rgba(255,255,255,0.2); transition: all 0.3s;">
                        <i data-lucide="book-open" style="width: 20px;"></i>
                        Programa
                    </a>
                    <a href="<?php echo BASE_PATH; ?>instructor/crear" style="background: rgba(255,255,255,0.1); color: white; padding: 12px; border-radius: 16px; text-decoration: none; display: flex; flex-direction: column; align-items: center; gap: 8px; font-size: 11px; font-weight: 800; border: 1px solid rgba(255,255,255,0.2); transition: all 0.3s;">
                        <i data-lucide="user-plus" style="width: 20px;"></i>
                        Instructor
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Decoration -->
        <div style="position: absolute; top: -100px; right: -100px; width: 400px; height: 400px; background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%); border-radius: 50%; z-index: 1;"></div>
    </div>

    <!-- Stats Section -->
    <div style="position: relative; z-index: 10;">
        <?php include __DIR__ . '/stats_cards.php'; ?>
    </div>

    <div class="dashboard-content-grid">
        <!-- Main Area -->
        <div class="main-dashboard-area">
            <?php if ($rol !== 'Administrador'): ?>
                <div class="section-header">
                    <i data-lucide="calendar"></i>
                    <h2><?php echo $rol === 'Instructor' ? 'Mi Horario Académico' : 'Calendario de Actividades'; ?></h2>
                </div>
                
                <div style="background: white; border-radius: 32px; padding: 30px; border: 1px solid #eef2f6; box-shadow: 0 15px 40px rgba(0,0,0,0.03); margin-bottom: 40px;">
                    <?php include __DIR__ . '/calendar.php'; ?>
                </div>
            <?php endif; ?>

                <i data-lucide="clipboard-list"></i>
                <h2><?php 
                    if ($rol === 'Instructor') echo 'Mis Clases Recientes';
                    elseif ($rol === 'Coordinador') echo 'Asignaciones';
                    else echo 'Programas de Formación'; 
                ?></h2>
            </div>
            
            <div style="background: white; border-radius: 32px; padding: 10px; border: 1px solid #eef2f6; box-shadow: 0 15px 40px rgba(0,0,0,0.03);">
                <?php 
                    if ($rol === 'Instructor' || $rol === 'Coordinador') {
                        include __DIR__ . '/recent_assignments.php';
                    } else {
                        include __DIR__ . '/recent_programs.php';
                    }
                ?>
            </div>
        </div>
    </div>
</div>

<!-- Scripts del Dashboard -->
<?php include __DIR__ . '/scripts.php'; ?>

<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>
