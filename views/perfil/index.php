<?php
// Vista de perfil de usuario (Premium Redesign)
$usuario = $usuario ?? [];
$mensaje = $_SESSION['success'] ?? ($mensaje ?? null);
$error = $_SESSION['error'] ?? ($error ?? null);
unset($_SESSION['success'], $_SESSION['error']);

$userRole = $_SESSION['usuario_rol'] ?? $_SESSION['rol'] ?? '';
$isInstructor = ($userRole === 'Instructor');

$heroGradient = $isInstructor ? 'linear-gradient(135deg, #14532d 0%, #22c55e 100%)' : 'linear-gradient(135deg, #064e3b 0%, #39A900 100%)';
$cardPadding = $isInstructor ? '50px' : '40px';
$formGap = $isInstructor ? '32px' : '24px';
$inputPadding = $isInstructor ? '18px' : '16px';
$inputBg = $isInstructor ? '#ffffff' : '#f8fafc';
$inputBorder = $isInstructor ? '2px solid #e2e8f0' : '2px solid #f1f5f9';
$inputShadow = $isInstructor ? '0 2px 4px rgba(0,0,0,0.02)' : 'none';
$cardShadow = $isInstructor ? '0 10px 30px rgba(0,0,0,0.03)' : '0 20px 50px rgba(0,0,0,0.04)';
?>

<style>
    :root {
        --sena-green: #39A900;
        --sena-dark-green: #064e3b;
        --slate-900: #0f172a;
        --slate-800: #1e293b;
        --slate-700: #334155;
        --slate-500: #64748b;
        --bg-light: #f8fafc;
    }

    .premium-profile-wrapper {
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 80px;
    }

    /* Hero Section */
    .hero-premium {
        background: <?php echo $heroGradient; ?>;
        padding: 80px 40px;
        border-radius: 0 0 60px 60px;
        color: white;
        margin-bottom: -60px;
        position: relative;
        overflow: hidden;
    }

    .hero-container {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        z-index: 2;
    }

    .hero-user-info {
        display: flex;
        align-items: center;
        gap: 32px;
    }

    .avatar-premium-wrapper {
        position: relative;
    }

    .avatar-large {
        width: 140px;
        height: 140px;
        border-radius: 40px;
        object-fit: cover;
        border: 4px solid rgba(255,255,255,0.1);
        background: #1e293b;
    }

    .role-badge-floating {
        position: absolute;
        bottom: -10px;
        right: -10px;
        background: var(--sena-green);
        color: white;
        padding: 8px 16px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .hero-text-content h1 {
        font-size: 38px;
        font-weight: 950;
        margin: 0;
        letter-spacing: -1.5px;
        color: #ffffff !important;
    }

    .hero-text-content p {
        font-size: 16px;
        opacity: 0.7;
        margin-top: 8px;
        color: rgba(255,255,255,0.7) !important;
    }

    /* Layout */
    .profile-grid {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 32px;
        position: relative;
        z-index: 10;
    }

    .premium-card {
        background: white;
        border-radius: 32px;
        padding: <?php echo $cardPadding; ?>;
        box-shadow: <?php echo $cardShadow; ?>;
        border: 1px solid #eef2f6;
    }

    .card-title-group {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 35px;
        padding-bottom: 20px;
        border-bottom: 1px solid #f1f5f9;
    }

    .card-title-group i {
        background: #f0fdf4;
        color: var(--sena-green);
        padding: 10px;
        border-radius: 12px;
    }

    .card-title-group h2 {
        font-size: 20px;
        font-weight: 800;
        color: var(--slate-800);
        margin: 0;
    }

    /* Form Styles */
    .form-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: <?php echo $formGap; ?>;
        margin-bottom: <?php echo $formGap; ?>;
    }

    .field-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .field-label {
        font-size: 11px;
        font-weight: 800;
        color: var(--slate-500);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .input-premium {
        padding: <?php echo $inputPadding; ?>;
        background: <?php echo $inputBg; ?>;
        border: <?php echo $inputBorder; ?>;
        border-radius: 16px;
        font-size: 15px;
        font-weight: 600;
        color: var(--slate-800);
        box-shadow: <?php echo $inputShadow; ?>;
        transition: all 0.3s ease;
    }

    .input-premium:focus {
        background: white;
        border-color: var(--sena-green);
        outline: none;
        box-shadow: 0 0 0 4px rgba(57, 169, 0, 0.05);
    }

    .input-premium:disabled {
        background: #f1f5f9;
        cursor: not-allowed;
        color: var(--slate-400);
    }

    .btn-save-profile {
        background: var(--sena-green);
        color: white;
        padding: 18px 36px;
        border-radius: 18px;
        font-weight: 800;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 10px 25px rgba(57, 169, 0, 0.2);
        transition: all 0.3s;
    }

    .btn-save-profile:hover {
        background: var(--sena-dark-green);
        transform: translateY(-2px);
    }

    /* Side Stats */
    .stat-mini-card {
        background: white;
        border-radius: 24px;
        padding: 24px;
        margin-bottom: 20px;
        border: 1px solid #eef2f6;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .stat-mini-icon {
        width: 44px; height: 44px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
    }

    .stat-mini-info span { display: block; font-size: 11px; font-weight: 800; color: var(--slate-500); text-transform: uppercase; }
    .stat-mini-info strong { font-size: 15px; color: var(--slate-800); font-weight: 700; }

    /* Alerts */
    .premium-alert {
        padding: 20px 24px;
        border-radius: 20px;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 15px;
        font-weight: 700;
    }
</style>

<div class="main-content premium-profile-page">
    <div class="hero-premium">
        <div class="hero-container">
            <div class="hero-user-info">
                <div class="avatar-premium-wrapper">
                    <img src="<?php echo BASE_PATH; ?>assets/images/foto-perfil.jpg" alt="Perfil" class="avatar-large">
                    <div class="role-badge-floating"><?php echo htmlspecialchars($usuario['rol'] ?? 'Usuario'); ?></div>
                </div>
                <div class="hero-text-content">
                    <h1>Configuración de Perfil</h1>
                    <p>Gestiona tu identidad digital y preferencias de seguridad.</p>
                </div>
            </div>
            <div class="hero-actions">
                <a href="<?php echo BASE_PATH; ?>" style="color: white; text-decoration: none; font-weight: 700; display: flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.1); padding: 12px 24px; border-radius: 14px;">
                    <i data-lucide="layout-dashboard" style="width: 18px;"></i>
                    Dashboard
                </a>
            </div>
        </div>
    </div>

    <div class="profile-grid">
        <div class="main-column">
            <?php if ($mensaje): ?>
                <div class="premium-alert" style="background: #f0fdf4; color: #166534; border: 1px solid #dcfce7;">
                    <i data-lucide="check-circle"></i> <?php echo $mensaje; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="premium-alert" style="background: #fef2f2; color: #991b1b; border: 1px solid #fee2e2;">
                    <i data-lucide="alert-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="premium-card">
                <div class="card-title-group">
                    <i data-lucide="user"></i>
                    <h2>Información Personal</h2>
                </div>

                <div class="form-grid-2">
                    <div class="field-group">
                        <label class="field-label">Nombre Completo</label>
                        <input type="text" name="nombre" class="input-premium" 
                               value="<?php echo htmlspecialchars($usuario['nombre'] ?? ''); ?>" required>
                    </div>
                    <div class="field-group">
                        <label class="field-label">Correo Institucional</label>
                        <input type="email" name="email" class="input-premium" 
                               value="<?php echo htmlspecialchars($usuario['email'] ?? ''); ?>" required>
                    </div>
                </div>

                <div class="field-group" style="margin-bottom: 40px;">
                    <label class="field-label">Rol Asignado</label>
                    <input type="text" class="input-premium" value="<?php echo htmlspecialchars($usuario['rol'] ?? ''); ?>" disabled>
                </div>

                <div class="card-title-group" style="margin-top: 20px;">
                    <i data-lucide="lock"></i>
                    <h2>Seguridad / Contraseña</h2>
                </div>
                
                <p style="font-size: 13px; color: var(--slate-500); margin-bottom: 24px; font-weight: 600;">Complete estos campos solo si desea actualizar sus credenciales de acceso.</p>

                <div class="field-group" style="margin-bottom: 20px;">
                    <label class="field-label">Contraseña Actual</label>
                    <input type="password" name="password_actual" class="input-premium" placeholder="••••••••">
                </div>

                <div class="form-grid-2">
                    <div class="field-group">
                        <label class="field-label">Nueva Contraseña</label>
                        <input type="password" name="password_nueva" class="input-premium" placeholder="Nueva clave">
                    </div>
                    <div class="field-group">
                        <label class="field-label">Confirmar Contraseña</label>
                        <input type="password" name="password_confirmar" class="input-premium" placeholder="Repetir clave">
                    </div>
                </div>

                <div style="margin-top: 40px; padding-top: 30px; border-top: 1px solid #f1f5f9; display: flex; justify-content: flex-end; gap: 16px;">
                    <button type="submit" class="btn-save-profile">
                        <i data-lucide="save"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>

        <div class="side-column">
            <div class="stat-mini-card">
                <div class="stat-mini-icon" style="background: #f0fdf4; color: var(--sena-green);">
                    <i data-lucide="calendar"></i>
                </div>
                <div class="stat-mini-info">
                    <span>Registro</span>
                    <strong><?php echo isset($usuario['fecha_registro']) ? date('d M, Y', strtotime($usuario['fecha_registro'])) : 'Reciente'; ?></strong>
                </div>
            </div>

            <div class="stat-mini-card">
                <div class="stat-mini-icon" style="background: #eff6ff; color: #3b82f6;">
                    <i data-lucide="clock"></i>
                </div>
                <div class="stat-mini-info">
                    <span>Último Acceso</span>
                    <strong><?php echo (isset($usuario['ultimo_acceso']) && $usuario['ultimo_acceso']) ? date('H:i d/m/y', strtotime($usuario['ultimo_acceso'])) : 'Hoy'; ?></strong>
                </div>
            </div>

            <div class="stat-mini-card">
                <div class="stat-mini-icon" style="background: #fffbeb; color: #f59e0b;">
                    <i data-lucide="shield-check"></i>
                </div>
                <div class="stat-mini-info">
                    <span>Estado</span>
                    <strong><?php echo $usuario['estado'] ?? 'Activo'; ?></strong>
                </div>
            </div>

            <div style="margin-top: 40px; background: linear-gradient(135deg, #39A900 0%, #007832 100%); color: white; padding: 32px; border-radius: 32px; box-shadow: 0 10px 30px rgba(57, 169, 0, 0.2);">
                <i data-lucide="info" style="margin-bottom: 16px;"></i>
                <h4 style="font-size: 16px; font-weight: 900; margin: 0 0 10px;">Soporte Técnico</h4>
                <p style="font-size: 13px; opacity: 0.9; line-height: 1.6; margin: 0;">
                    Para cambios de rol o desactivación de cuenta, por favor contacte al administrador del centro.
                </p>
            </div>
        </div>
    </div>
</div>

<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>
