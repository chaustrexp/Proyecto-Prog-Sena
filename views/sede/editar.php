<?php
// Vista de editar sede (Vista Administrativa Premium)
// Los datos vienen del controlador: $registro
$it = $registro ?? null;
?>

<style>
    :root {
        --sena-green: #39A900;
        --sena-dark-green: #064e3b;
        --slate-900: #0f172a;
        --slate-800: #1e293b;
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
        padding: 60px 40px;
        border-radius: 0 0 40px 40px;
        color: white;
        margin-bottom: 40px;
        position: relative;
        overflow: hidden;
    }

    .hero-container {
        max-width: 1000px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        gap: 32px;
        position: relative;
        z-index: 2;
    }

    .hero-icon-box {
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.05);
        border: 2px dashed rgba(255, 255, 255, 0.2);
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--sena-green);
    }

    .hero-text h1 {
        font-size: 32px;
        font-weight: 900;
        margin: 0;
        color: white !important;
    }

    /* Form Layout */
    .form-content-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .premium-card {
        background: white;
        border-radius: 32px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        border: 1px solid #eef2f6;
    }

    .field-group {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .field-label {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .input-premium {
        width: 100%;
        padding: 16px;
        background: #f8fafc;
        border: 2px solid #f1f5f9;
        border-radius: 16px;
        font-size: 16px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .input-premium:focus {
        background: white;
        border-color: var(--sena-green);
        outline: none;
        box-shadow: 0 0 0 4px rgba(57, 169, 0, 0.05);
    }

    .btn-save {
        background: var(--sena-green);
        color: white;
        padding: 20px 40px;
        border-radius: 20px;
        font-weight: 800;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 12px;
        transition: all 0.3s ease;
    }

    .btn-save:hover {
        background: var(--sena-dark-green);
        transform: translateY(-2px);
    }
</style>

<div class="main-content premium-edit-wrapper">
    <div class="edit-hero fade-in">
        <div class="hero-container">
            <div class="hero-icon-box animate-up" style="animation-delay: 0.1s;">
                <i data-lucide="edit-3" style="width: 36px; height: 36px;"></i>
            </div>
            <div class="hero-text animate-up" style="animation-delay: 0.2s;">
                <h1>Editar Sede</h1>
                <p>Modifique el nombre de la sede física en el sistema central.</p>
            </div>
        </div>
    </div>

    <div class="form-content-container">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="animate-up" style="background: #fee2e2; color: #991b1b; padding: 20px 24px; border-radius: 20px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; font-weight: 700; border: 1px solid #fecaca; animation-delay: 0.3s;">
                <i data-lucide="alert-circle"></i>
                <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo BASE_PATH; ?>sede/editar/<?php echo $it['sede_id']; ?>">
            <div class="premium-card animate-up" style="animation-delay: 0.4s;">
                <div class="field-group">
                    <label class="field-label">Nombre de la Sede</label>
                    <input type="text" name="sede_nombre" required class="input-premium" value="<?php echo htmlspecialchars($it['sede_nombre']); ?>">
                </div>

                <div class="animate-up" style="display: flex; justify-content: flex-end; gap: 16px; margin-top: 40px; padding-top: 32px; border-top: 1px solid #f1f5f9; animation-delay: 0.5s;">
                    <a href="<?php echo BASE_PATH; ?>sede" style="text-decoration: none; color: #64748b; font-weight: 700; padding: 18px 32px; border-radius: 18px; background: #f1f5f9;">
                        Descartar
                    </a>
                    <button type="submit" class="btn-save">
                        <i data-lucide="save"></i>
                        Actualizar Cambios
                    </button>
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
