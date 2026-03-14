<?php
/**
 * Vista Premium: Editar Instructor (Vista Administrativa)
 * Rediseño con estética moderna, formularios optimizados y componentes premium.
 */
?>

<style>
    :root {
        --sena-green: #39A900;
        --sena-dark-green: #2e8600;
        --sena-light-green: #e8f5e9;
        --slate-900: #0f172a;
        --slate-800: #1e293b;
        --slate-700: #334155;
        --slate-600: #475569;
        --slate-400: #94a3b8;
        --slate-200: #e2e8f0;
        --slate-100: #f1f5f9;
        --white: #ffffff;
    }

    /* Container */
    .premium-form-container {
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 60px;
    }

    /* Hero Section */
    .form-hero {
        background: linear-gradient(135deg, #064e3b 0%, #39A900 100%);
        border-radius: 32px;
        padding: 50px 40px;
        color: #ffffff !important;
        margin: 20px auto 40px;
        max-width: 1200px;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.1);
        display: flex;
        align-items: center;
        gap: 40px;
        overflow: hidden;
    }

    /* Forzar texto blanco en el hero de edición */
    .edit-hero h1,
    .edit-hero p,
    .edit-hero div {
        color: #ffffff !important;
    }

    .edit-hero::before {
        content: '';
        position: absolute;
        bottom: -50px;
        left: -50px;
        width: 250px;
        height: 250px;
        background: rgba(255, 255, 255, 0.03);
        border-radius: 50%;
    }

    .hero-avatar-edit {
        width: 140px;
        height: 140px;
        border-radius: 32px;
        background: rgba(255, 255, 255, 0.1);
        border: 2px solid rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 2;
    }

    .hero-avatar-edit img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 30px;
    }

    .hero-text-edit {
        z-index: 2;
    }

    .edit-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 14px;
        background: var(--sena-green);
        border-radius: 100px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 12px;
    }

    .hero-title-edit {
        font-size: 36px;
        font-weight: 800;
        margin: 0;
        letter-spacing: -1px;
        color: #ffffff !important; /* Forza el color blanco */
        text-shadow: 0 2px 10px rgba(0,0,0,0.2);
    }

    /* Main Grid */
    .edit-form-container {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 30px;
        padding-bottom: 60px;
    }

    .premium-form-card {
        background: white;
        border-radius: 28px;
        padding: 40px;
        border: 1px solid var(--slate-200);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03);
    }

    .form-section-title {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 18px;
        font-weight: 800;
        color: var(--slate-800);
        margin-bottom: 30px;
    }

    .form-section-title i {
        color: var(--sena-green);
        background: var(--sena-light-green);
        padding: 10px;
        border-radius: 12px;
    }

    /* Fields */
    .premium-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
    }

    .premium-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .premium-label {
        font-size: 12px;
        font-weight: 700;
        color: var(--slate-600);
        margin-left: 4px;
    }

    .premium-input {
        width: 100%;
        padding: 14px 18px;
        background: var(--slate-100);
        border: 1px solid var(--slate-200);
        border-radius: 16px;
        font-size: 14px;
        color: var(--slate-800);
        font-weight: 500;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .premium-input:focus {
        background: white;
        border-color: var(--sena-green);
        outline: none;
        box-shadow: 0 0 0 4px rgba(57, 169, 0, 0.1);
        transform: translateY(-2px);
    }

    .premium-input:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        background: #f8fafc;
    }

    .premium-select {
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2339A900' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 18px center;
        background-size: 18px;
        padding-right: 48px;
    }

    /* Side actions */
    .save-actions-card {
        position: sticky;
        top: 20px;
    }

    .premium-btn {
        width: 100%;
        padding: 18px;
        border-radius: 18px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 15px;
    }

    .btn-submit-premium {
        background: var(--sena-green);
        color: white;
        box-shadow: 0 10px 20px rgba(57, 169, 0, 0.2);
        margin-bottom: 12px;
    }

    .btn-submit-premium:hover {
        background: var(--sena-dark-green);
        transform: translateY(-2px);
        box-shadow: 0 15px 30px rgba(57, 169, 0, 0.3);
    }

    .btn-cancel-premium {
        background: #f1f5f9;
        color: var(--slate-600);
        text-decoration: none;
    }

    .btn-cancel-premium:hover {
        background: #e2e8f0;
        color: var(--slate-800);
    }

    .alert-premium {
        padding: 20px;
        border-radius: 18px;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 14px;
        font-weight: 600;
        border: 1px solid;
    }

    .alert-error-premium { background: #fef2f2; color: #991b1b; border-color: #fecaca; }

    /* Responsividad */
    @media (max-width: 950px) {
        .edit-form-container { grid-template-columns: 1fr; }
        .premium-form-grid { grid-template-columns: 1fr; }
        .edit-hero { flex-direction: column; text-align: center; }
    }
</style>

<div class="main-content sena-enhanced-theme premium-edit-header">
    <div class="container-fluid">
        <!-- Breadcrumbs -->
        <nav style="margin-bottom: 20px; max-width: 1200px; margin: 0 auto 20px;">
            <div style="display: flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 600;">
                <a href="<?php echo BASE_PATH; ?>" style="color: var(--slate-400); text-decoration: none;">Dashboard</a>
                <span style="color: var(--slate-400);">/</span>
                <a href="<?php echo BASE_PATH; ?>instructor" style="color: var(--slate-400); text-decoration: none;">Instructores</a>
                <span style="color: var(--slate-400);">/</span>
                <span style="color: var(--sena-green);">Editar Perfil</span>
            </div>
        </nav>

        <!-- Hero Form -->
        <div class="form-hero edit-hero">
            <div class="hero-avatar-edit">
                <img src="<?php echo BASE_PATH; ?>assets/images/foto-perfil.jpg" alt="Avatar">
            </div>
            <div class="hero-text-edit">
                <div class="edit-badge">Modo Administración</div>
                <h1 class="hero-title-edit"><?php echo htmlspecialchars($registro['inst_nombres'] . ' ' . $registro['inst_apellidos']); ?></h1>
                <p style="margin: 8px 0 0; opacity: 0.7; font-weight: 500;">
                    Actualice la información profesional y los permisos de acceso del instructor.
                </p>
            </div>
        </div>

        <form method="POST" action="<?php echo BASE_PATH; ?>instructor/editar?id=<?php echo htmlspecialchars($registro['inst_id']); ?>" class="edit-form-container">
            <!-- Left: Form Fields -->
            <div class="edit-main-fields">
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert-premium alert-error-premium">
                        <i data-lucide="alert-circle"></i>
                        <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>

                <div class="premium-form-card">
                    <div class="form-section-title">
                        <i data-lucide="user-plus"></i>
                        Información Personal
                    </div>

                    <div class="premium-form-grid">
                        <div class="premium-group">
                            <label class="premium-label">Número de Identificación (ID)</label>
                            <input type="text" value="<?php echo htmlspecialchars($registro['inst_id']); ?>" disabled class="premium-input">
                        </div>
                        <div class="premium-group">
                            <label class="premium-label">Estado de la Cuenta</label>
                            <?php $estadoActual = $registro['inst_estado'] ?? 'Activo'; ?>
                            <select name="inst_estado" required class="premium-input premium-select">
                                <option value="Activo" <?= $estadoActual === 'Activo' ? 'selected' : '' ?>>Cuenta Activa</option>
                                <option value="Inactivo" <?= $estadoActual === 'Inactivo' ? 'selected' : '' ?>>Cuenta Inactiva</option>
                            </select>
                        </div>
                        <div class="premium-group">
                            <label class="premium-label">Nombres</label>
                            <input type="text" name="inst_nombres" required class="premium-input" value="<?php echo htmlspecialchars($registro['inst_nombres']); ?>" placeholder="Ej: Juan Camilo">
                        </div>
                        <div class="premium-group">
                            <label class="premium-label">Apellidos</label>
                            <input type="text" name="inst_apellidos" required class="premium-input" value="<?php echo htmlspecialchars($registro['inst_apellidos']); ?>" placeholder="Ej: Perez Rodriguez">
                        </div>
                        <div class="premium-group">
                            <label class="premium-label">Correo Electrónico de Contacto</label>
                            <div style="position: relative;">
                                <i data-lucide="mail" style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: var(--slate-400);"></i>
                                <input type="email" name="inst_correo" required class="premium-input" value="<?php echo htmlspecialchars($registro['inst_correo']); ?>" style="padding-left: 45px;">
                            </div>
                        </div>
                        <div class="premium-group">
                            <label class="premium-label">Teléfono / Celular</label>
                            <div style="position: relative;">
                                <i data-lucide="phone" style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: var(--slate-400);"></i>
                                <input type="text" name="inst_telefono" class="premium-input" value="<?php echo htmlspecialchars($registro['inst_telefono']); ?>" placeholder="300 000 0000" style="padding-left: 45px;">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="premium-form-card" style="margin-top: 30px;">
                    <div class="form-section-title">
                        <i data-lucide="building"></i>
                        Vinculación Institucional
                    </div>
                    
                    <div class="premium-group">
                        <label class="premium-label">Centro de Formación Asociado</label>
                        <select name="centro_formacion_cent_id" required class="premium-input premium-select">
                            <option value="">Seleccionar centro operativo...</option>
                            <?php foreach ($centros as $centro): ?>
                                <option value="<?php echo $centro['cent_id']; ?>" <?= ($registro['centro_formacion_cent_id'] == $centro['cent_id']) ? 'selected' : '' ?>>
                                    <?php echo htmlspecialchars($centro['cent_nombre']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="premium-form-card" style="margin-top: 30px; border-left: 4px solid var(--sena-green);">
                    <div class="form-section-title">
                        <i data-lucide="lock"></i>
                        Seguridad de la Cuenta
                    </div>
                    <div class="premium-group">
                        <label class="premium-label">Nueva Contraseña (Dejar en blanco para no cambiar)</label>
                        <input type="password" name="inst_password" class="premium-input" placeholder="••••••••">
                        <p style="font-size: 12px; color: var(--slate-400); margin-top: 8px;">
                            <i data-lucide="info" style="width: 14px; height: 14px; vertical-align: middle;"></i>
                            Use al menos 8 caracteres con una combinación de letras y números para mayor seguridad.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right: Actions Sticky -->
            <div class="edit-actions-sidebar">
                <div class="premium-form-card save-actions-card">
                    <h3 style="font-size: 16px; font-weight: 800; color: var(--slate-800); margin: 0 0 20px;">Acciones</h3>
                    
                    <button type="submit" class="premium-btn btn-submit-premium">
                        <i data-lucide="save"></i>
                        Guardar Cambios
                    </button>
                    
                    <a href="<?php echo BASE_PATH; ?>instructor" class="premium-btn btn-cancel-premium">
                        <i data-lucide="x-circle"></i>
                        Descartar
                    </a>

                    <div style="margin-top: 30px; padding-top: 24px; border-top: 1px solid var(--slate-100); text-align: center;">
                        <p style="font-size: 12px; color: var(--slate-400); line-height: 1.5;">
                            Al guardar, los cambios se reflejarán inmediatamente en el perfil del instructor.
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>

