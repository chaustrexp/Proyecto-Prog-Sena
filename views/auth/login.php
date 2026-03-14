<?php
/**
 * Vista de Login - Rediseño Premium v2
 * Se mantiene toda la lógica funcional de PHP y los atributos del formulario.
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SENA - Inicio de Sesión</title>
    <!-- Fuentes Modernas -->
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Iconos Lucide -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --sena-green: #39A900;
            --sena-green-dark: #2d8500;
            --sena-blue: #00324D;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --bg-light: #f8fafc;
            --bg-input: rgba(248, 250, 252, 0.8);
            --border-color: #e2e8f0;
            --shadow-premium: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            --shadow-soft: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Public Sans', 'Inter', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-main);
            min-height: 100vh;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* --- Fondo Dinámico --- */
        .login-bg-pattern {
            position: fixed;
            top: 0; left: 0; width: 100vw; height: 100vh;
            background-image: url('<?php echo BASE_PATH; ?>assets/images/ImagenFachada111124SENA.jpg');
            background-size: cover;
            background-position: center;
            z-index: -2;
            filter: blur(8px) brightness(0.9);
            transform: scale(1.05);
        }

        .login-bg-overlay {
            position: fixed;
            top: 0; left: 0; width: 100vw; height: 100vh;
            background: linear-gradient(135deg, rgba(0, 50, 77, 0.7) 0%, rgba(57, 169, 0, 0.5) 100%);
            z-index: -1;
        }

        .login-wrapper {
            display: flex;
            width: 100%;
            max-width: 1200px;
            height: clamp(600px, 85vh, 800px);
            background: rgba(255, 255, 255, 0.98);
            border-radius: 32px;
            box-shadow: var(--shadow-premium), 0 0 0 1px rgba(0,0,0,0.05);
            overflow: hidden;
            margin: 20px;
            animation: modalSlideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes modalSlideUp { 
            from { opacity: 0; transform: translateY(40px) scale(0.98); } 
            to { opacity: 1; transform: translateY(0) scale(1); } 
        }

        /* --- Lado del Formulario (Izquierda) --- */
        .form-side {
            flex: 0 0 45%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px 60px;
            background: #ffffff;
            position: relative;
        }

        .form-container {
            width: 100%;
            max-width: 380px;
        }

        /* Contenedor del Logo Estilo Premium */
        .logo-box {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 32px;
            border-radius: 20px;
            padding: 16px;
            box-shadow: 0 8px 20px rgba(57, 169, 0, 0.15);
            border: 1px solid rgba(57, 169, 0, 0.1);
        }

        .logo-box img {
            width: 100%;
            height: auto;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
        }

        .brand-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .brand-header h1 {
            font-size: 32px;
            font-weight: 900;
            color: #0f172a;
            letter-spacing: -1px;
            margin-bottom: 6px;
        }

        .brand-header span {
            display: inline-block;
            font-size: 11px;
            font-weight: 800;
            color: var(--sena-green);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            background: #f0fdf4;
            padding: 6px 14px;
            border-radius: 100px;
            border: 1px solid #bbf7d0;
        }

        .login-intro {
            text-align: center;
            margin-bottom: 32px;
        }

        .login-intro h2 {
            font-size: 20px;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 8px;
        }

        .login-intro p {
            font-size: 14px;
            color: #64748b;
            line-height: 1.5;
            font-weight: 500;
        }

        /* --- Estilos de Inputs --- */
        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 700;
            color: #475569;
            margin-bottom: 8px;
        }

        .form-group label i {
            width: 16px;
            height: 16px;
            color: #94a3b8;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .form-control {
            width: 100%;
            padding: 14px 18px;
            background: var(--bg-input);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            font-size: 14px;
            font-family: inherit;
            color: #1e293b;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--sena-green);
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(57, 169, 0, 0.1);
        }

        .form-control::placeholder {
            color: #cbd5e1;
            font-weight: 400;
        }

        .forgot-password {
            display: block;
            text-align: right;
            font-size: 13px;
            font-weight: 700;
            color: var(--sena-green);
            text-decoration: none;
            margin-bottom: 32px;
            transition: color 0.2s;
        }

        .forgot-password:hover {
            color: var(--sena-green-dark);
            text-decoration: underline;
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #064e3b 0%, #15803d 100%);
            color: white;
            border: none;
            border-radius: 16px;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            box-shadow: 0 10px 25px rgba(21, 128, 61, 0.3);
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(21, 128, 61, 0.4);
            background: linear-gradient(135deg, #064e3b 0%, #16a34a 100%);
        }

        /* --- Alertas --- */
        .alert {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-size: 13px;
            font-weight: 600;
            background-color: #fff1f2;
            border: 1px solid #fecdd3;
            color: #be123c;
            animation: shake 0.5s cubic-bezier(.36,.07,.19,.97) both;
        }

        @keyframes shake {
            10%, 90% { transform: translate3d(-1px, 0, 0); }
            20%, 80% { transform: translate3d(2px, 0, 0); }
            30%, 50%, 70% { transform: translate3d(-3px, 0, 0); }
            40%, 60% { transform: translate3d(3px, 0, 0); }
        }

        /* --- Lado de Bienvenida (Derecha) --- */
        .image-side {
            flex: 1;
            position: relative;
            background-image: url('<?php echo BASE_PATH; ?>assets/images/ImagenFachada111124SENA.jpg');
            background-size: cover;
            background-position: center;
        }

        .image-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(2, 44, 34, 0.85) 0%, rgba(34, 133, 49, 0.8) 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px 80px;
        }

        .overlay-content {
            color: white;
            position: relative;
            z-index: 10;
        }

        .overlay-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 100px;
            padding: 8px 20px;
            margin-bottom: 32px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .overlay-content h2 {
            font-size: 56px;
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 24px;
            letter-spacing: -1.5px;
            background: linear-gradient(180deg, #ffffff 0%, rgba(255,255,255,0.8) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .overlay-divider {
            width: 60px;
            height: 6px;
            background: #4ade80;
            border-radius: 3px;
            margin-bottom: 32px;
            box-shadow: 0 0 20px rgba(74, 222, 128, 0.5);
        }

        .overlay-content p {
            font-size: 18px;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.85);
            font-weight: 400;
            max-width: 90%;
            margin-bottom: 48px;
        }

        /* Estadísticas Inferiores */
        .overlay-footer {
            margin-top: auto;
            display: flex;
            gap: 40px;
            padding-top: 40px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }

        .stat-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .stat-header {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 32px;
            font-weight: 900;
            color: #ffffff;
            letter-spacing: -1px;
        }

        .stat-label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(255, 255, 255, 0.6);
        }

        /* --- Footer --- */
        .login-footer {
            margin-top: 40px;
            text-align: center;
            font-size: 11px;
            color: #94a3b8;
            font-weight: 600;
        }

        /* --- Responsive --- */
        @media (max-width: 1100px) {
            .form-side { flex: 0 0 50%; padding: 40px; }
            .image-side { padding: 40px; }
            .overlay-content h2 { font-size: 42px; }
        }

        @media (max-width: 900px) {
            .login-wrapper { flex-direction: column; height: auto; max-width: 480px; margin: 20px auto; overflow-y: auto;}
            .image-side { display: none; }
            .form-side { flex: 1; border-radius: 32px; padding: 40px 20px;}
        }
    </style>
</head>
<body>
    <!-- Fondos Fijos -->
    <div class="login-bg-pattern"></div>
    <div class="login-bg-overlay"></div>

    <div class="login-wrapper">
        <!-- Lado del Formulario -->
        <main class="form-side">
            <div class="form-container">
                <!-- Logo Estilo Premium -->
                <div class="logo-box">
                    <img src="<?php echo BASE_PATH; ?>assets/images/sena-logo.png" alt="SENA Logo" style="filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));">
                </div>

                <!-- Marca -->
                <div class="brand-header">
                    <h1>ProgSENA</h1>
                    <span>Gestión Académica de Exportación</span>
                </div>

                <!-- Bienvenida -->
                <div class="login-intro">
                    <h2>¡Bienvenido de nuevo!</h2>
                    <p>Ingresa tus credenciales institucionales para continuar.</p>
                </div>

                <!-- Alertas -->
                <?php if (isset($error) && !empty($error)): ?>
                    <div class="alert">
                        <i data-lucide="alert-circle"></i>
                        <span><?php echo htmlspecialchars($error); ?></span>
                    </div>
                <?php endif; ?>

                <!-- Formulario -->
                <form action="<?php echo BASE_PATH; ?>auth/login" method="POST">

                    <div class="form-group">
                        <label for="email">
                            <i data-lucide="mail"></i>
                            Correo Institucional
                        </label>
                        <input type="email" id="email" name="email" class="form-control" 
                               placeholder="usuario@sena.edu.co" required autofocus>
                    </div>

                    <div class="form-group">
                        <label for="password">
                            <i data-lucide="lock"></i>
                            Contraseña
                        </label>
                        <input type="password" id="password" name="password" class="form-control" 
                               placeholder="••••••••" required>
                    </div>

                    <a href="#" class="forgot-password">¿Olvidó su contraseña?</a>

                    <button type="submit" class="submit-btn" id="loginBtn">
                        Entrar al Sistema
                        <i data-lucide="arrow-right"></i>
                    </button>
                </form>

                <footer class="login-footer">
                    <p>© <?php echo date('Y'); ?> SERVICIO NACIONAL DE APRENDIZAJE SENA<br>TODOS LOS DERECHOS RESERVADOS.</p>
                </footer>
            </div>
        </main>

        <!-- Lado de la Imagen -->
        <section class="image-side">
            <div class="image-overlay">
                <div class="overlay-content">
                    <div class="overlay-badge">
                        <i data-lucide="sparkles" style="width: 14px;"></i>
                        Ecosistema Digital 2026
                    </div>
                    <h2>Bienvenido a la<br>Excelencia Académica</h2>
                    <div class="overlay-divider"></div>
                    <p>Optimice la gestión de sus procesos educativos con nuestra plataforma integral diseñada exclusivamente para la comunidad SENA.</p>
                </div>

                <div class="overlay-footer">
                    <div class="stat-item">
                        <div class="stat-header">100%</div>
                        <div class="stat-label">Digitalizado</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-header">
                            <i data-lucide="zap" style="width: 24px; color: #fde047;"></i>
                        </div>
                        <div class="stat-label">Rápido y Fluido</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-header">
                            <i data-lucide="shield-check" style="width: 24px;"></i>
                        </div>
                        <div class="stat-label">Seguro</div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        // Inicializar iconos de Lucide
        lucide.createIcons();

        // Feedback al enviar
        document.querySelector('form').addEventListener('submit', function() {
            const btn = document.getElementById('loginBtn');
            btn.innerHTML = 'Verificando... <i data-lucide="loader-2" style="animation: spin 1s linear infinite;"></i>';
            lucide.createIcons();
            btn.style.opacity = '0.8';
            btn.style.pointerEvents = 'none';
        });

        // Definir animación de spin si no existe en CSS
        const style = document.createElement('style');
        style.innerHTML = '@keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }';
        document.head.appendChild(style);
    </script>
</body>
</html>
