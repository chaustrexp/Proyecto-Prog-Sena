<?php
/**
 * Perfil del Instructor - Rediseño Horizontal Split
 */
?>

<style>
    /* Layout Base */
    .profile-page-wrapper {
        display: flex;
        gap: 30px;
        max-width: 1200px;
        margin: 200px auto;
        padding-bottom: 50px;
    }

    /* Columna Izquierda: Resumen (Verde) */
    .profile-sidebar {
        flex: 0 0 350px;
        background: linear-gradient(135deg, #39A900 0%, #2e8600 100%);
        border-radius: 30px;
        padding: 40px 30px;
        color: white;
        height: fit-content;
        position: sticky;
        top: 20px;
        box-shadow: 0 10px 30px rgba(57, 169, 0, 0.15);
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .sidebar-avatar {
        width: 130px;
        height: 130px;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border: 4px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 25px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .sidebar-avatar svg {
        width: 60px;
        height: 60px;
        color: white;
    }

    .sidebar-name {
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 25px;
        letter-spacing: -0.5px;
        line-height: 1.2;
    }

    .sidebar-badges {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .info-badge {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(5px);
        padding: 12px 15px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
        text-align: left;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .info-badge i {
        width: 18px;
        height: 18px;
        opacity: 0.9;
    }

    /* Columna Derecha: Formularios */
    .profile-content {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 25px;
    }

    .profile-section-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        border: 1px solid #f1f5f9;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 25px;
    }

    .section-title span {
        width: 4px;
        height: 24px;
        background: #39A900;
        border-radius: 2px;
    }

    .section-title h2 {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    /* Grilla de Formulario */
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .form-group {
        margin-bottom: 0;
    }

    .form-group label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }

    .form-input {
        width: 100%;
        padding: 12px 16px;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        font-size: 14px;
        color: #1e293b;
        transition: all 0.2s;
    }

    .form-input:focus {
        outline: none;
        border-color: #39A900;
        background: white;
        box-shadow: 0 0 0 4px rgba(57, 169, 0, 0.1);
    }

    /* Botones de Acción */
    .action-footer {
        display: flex;
        justify-content: flex-end;
        gap: 15px;
        margin-top: 10px;
    }

    .btn-cancel {
        background: #f1f5f9;
        color: #64748b;
        border: none;
        padding: 14px 30px;
        border-radius: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-save {
        background: #39A900;
        color: white;
        border: none;
        padding: 14px 40px;
        border-radius: 14px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(57, 169, 0, 0.2);
        display: flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s;
    }

    .btn-save:hover {
        background: #2e8600;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(57, 169, 0, 0.3);
    }

    /* Alertas */
    .alert {
        padding: 15px 20px;
        border-radius: 14px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 14px;
    }

    .alert-success { background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; }
    .alert-danger { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

    /* Responsive */
    @media (max-width: 950px) {
        .profile-page-wrapper { flex-direction: column; }
        .profile-sidebar { flex: 1; position: relative; top: 0; }
        .form-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="main-content sena-enhanced-theme">
    <!-- Header Premium con Filtro -->
    <div style="background: linear-gradient(135deg, #064e3b 0%, #39A900 100%); padding: 60px 40px; border-radius: 32px; margin-bottom: 40px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; position: relative; overflow: hidden; box-shadow: 0 20px 50px rgba(57, 169, 0, 0.15); color: white;">
        <div style="position: relative; z-index: 2;">
            <h1 style="font-size: 38px; font-weight: 950; color: white !important; margin: 0 0 8px; letter-spacing: -1.5px; text-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                👤 Perfil: <?php echo htmlspecialchars($registro['inst_nombres']); ?>
            </h1>
            <p style="font-size: 16px; color: rgba(255,255,255,0.8) !important; font-weight: 500; margin: 0;">
                <?php echo $is_owner ? 'Gestiona tu información personal y de seguridad.' : 'Visualizando información de este instructor.'; ?>
            </p>
        </div>
        
        <!-- No selector: el instructor solo ve su propio perfil -->

        <!-- Elemento decorativo -->
        <div style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: rgba(255, 255, 255, 0.4); border-radius: 50%;"></div>
    </div>

    <div class="profile-page-wrapper" style="margin-top: 0;">
        <!-- Columna Izquierda: Perfil Visual -->
        <div class="profile-sidebar">
            <div class="sidebar-avatar">
                <img src="<?php echo BASE_PATH; ?>assets/images/foto-perfil.jpg" alt="Perfil" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
            </div>
            <h2 class="sidebar-name"><?php echo htmlspecialchars($registro['inst_nombres'] . ' ' . $registro['inst_apellidos']); ?></h2>
            
            <div class="sidebar-badges">
                <div class="info-badge">
                    <i data-lucide="mail"></i>
                    <span style="overflow: hidden; text-overflow: ellipsis;"><?php echo htmlspecialchars($usuario['email'] ?? 'Sin correo'); ?></span>
                </div>
                <div class="info-badge">
                    <i data-lucide="hash"></i>
                    <span>ID: <?php echo htmlspecialchars($registro['inst_id']); ?></span>
                </div>
                <div class="info-badge">
                    <i data-lucide="phone"></i>
                    <span><?php echo htmlspecialchars($registro['inst_telefono'] ?? 'Sin teléfono'); ?></span>
                </div>
                <div class="info-badge">
                    <i data-lucide="shield-check"></i>
                    <span>Rol: Instructor</span>
                </div>
            </div>
        </div>

        <!-- Columna Derecha: Formularios -->
        <div class="profile-content">
            <!-- Mensajes -->
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><i data-lucide="check-circle"></i> <?php echo $success; ?></div>
            <?php endif; ?>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><i data-lucide="alert-circle"></i> <?php echo $error; ?></div>
            <?php endif; ?>

            <?php 
            // Definir permiso de edición: Dueño del perfil o Administrador
            $can_edit = $is_owner || ($_SESSION['usuario_rol'] === 'Administrador'); 
            ?>

            <form action="<?php echo BASE_PATH; ?>instructor/profile" method="POST">
                <input type="hidden" name="centro_formacion_cent_id" value="<?php echo $registro['centro_formacion_cent_id']; ?>">
                <input type="hidden" name="target_instructor_id" value="<?php echo $view_instructor_id; ?>">
                
                <!-- Datos Personales -->
                <div class="profile-section-card">
                    <div class="section-title">
                        <span></span>
                        <h2>Información Personal</h2>
                    </div>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Nombres</label>
                            <input type="text" name="inst_nombres" class="form-input" value="<?php echo htmlspecialchars($registro['inst_nombres']); ?>" <?php echo $can_edit ? 'required' : 'readonly'; ?>>
                        </div>
                        <div class="form-group">
                            <label>Apellidos</label>
                            <input type="text" name="inst_apellidos" class="form-input" value="<?php echo htmlspecialchars($registro['inst_apellidos']); ?>" <?php echo $can_edit ? 'required' : 'readonly'; ?>>
                        </div>
                        <div class="form-group">
                            <label>Correo Electrónico</label>
                            <input type="email" name="inst_correo" class="form-input" value="<?php echo htmlspecialchars($registro['inst_correo']); ?>" <?php echo $can_edit ? 'required' : 'readonly'; ?>>
                        </div>
                        <div class="form-group">
                            <label>Teléfono</label>
                            <input type="text" name="inst_telefono" class="form-input" value="<?php echo htmlspecialchars($registro['inst_telefono']); ?>" <?php echo $can_edit ? 'required' : 'readonly'; ?>>
                        </div>
                    </div>
                </div>

                <!-- Seguridad -->
                <div class="profile-section-card">
                    <div class="section-title">
                        <span></span>
                        <h2>Seguridad y Contraseña</h2>
                    </div>
                    
                    <div class="form-grid">
                        <?php if ($is_owner): ?>
                        <div class="form-group" style="grid-column: span 2;">
                            <label>Contraseña Actual</label>
                            <input type="password" name="password_actual" class="form-input" placeholder="Confirmar contraseña actual para aplicar cambios">
                        </div>
                        <?php endif; ?>
                        
                        <div class="form-group" <?php echo !$is_owner ? 'style="grid-column: span 2;"' : ''; ?>>
                            <label>Nueva Contraseña (Opcional)</label>
                            <input type="password" name="nueva_password" class="form-input" placeholder="Mínimo 6 caracteres" <?php echo $can_edit ? '' : 'readonly'; ?>>
                        </div>
                        <div class="form-group" <?php echo !$is_owner ? 'style="grid-column: span 2;"' : ''; ?>>
                            <label>Repetir Nueva Contraseña</label>
                            <input type="password" name="confirmar_password" class="form-input" placeholder="Repetir nueva contraseña" <?php echo $can_edit ? '' : 'readonly'; ?>>
                        </div>
                    </div>
                </div>

                <?php if ($can_edit): ?>
                <!-- Footer con Botones -->
                <div class="action-footer">
                    <button type="button" onclick="window.location.href='<?php echo BASE_PATH; ?>'" class="btn-cancel">Cancelar</button>
                    <button type="submit" class="btn-save">
                        <i data-lucide="save"></i>
                        Guardar Cambios
                    </button>
                </div>
                <?php else: ?>
                <div class="profile-section-card" style="background: #f8fafc; border: 1px dashed #cbd5e1; display: flex; align-items: center; justify-content: center; padding: 40px; text-align: center; color: #64748b;">
                    <div>
                        <i data-lucide="lock" style="width: 32px; height: 32px; margin-bottom: 15px; opacity: 0.5;"></i>
                        <p style="font-size: 14px; font-weight: 500; margin: 0;">Las opciones de edición y seguridad solo están disponibles para Administradores o en tu propio perfil.</p>
                    </div>
                </div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>

<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>
