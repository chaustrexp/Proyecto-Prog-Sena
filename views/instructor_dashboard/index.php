<?php
require_once __DIR__ . '/../../auth/check_auth.php';
require_once __DIR__ . '/../../helpers/page_titles.php';

$pageTitle = 'Mi Dashboard - Instructor';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_PATH; ?>assets/css/styles.css">
    <link rel="stylesheet" href="<?php echo BASE_PATH; ?>assets/css/theme-enhanced.css">
    <style>
        /* Rediseño Horizontal Premium */
        .dashboard-top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 20px 30px;
            border-radius: 16px;
            margin-top: 200px;
            margin-bottom: 24px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid #f1f5f9;
        }

        .welcome-section h1 {
            font-size: 22px;
            font-weight: 800;
            color: #1e293b;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .welcome-section p {
            font-size: 13px;
            color: #64748b;
            margin: 4px 0 0 0;
        }

        .filter-section {
            background: #f8fafc;
            padding: 10px 20px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .filter-label {
            font-size: 14px;
            font-weight: 700;
            color: #1e293b;
            white-space: nowrap;
        }

        .filter-select {
            background: white;
            border: 1px solid #cbd5e1;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            color: #475569;
            cursor: pointer;
            outline: none;
            transition: all 0.2s;
            min-width: 250px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }

        .filter-select:focus {
            border-color: #39A900;
            box-shadow: 0 0 0 3px rgba(57, 169, 0, 0.1);
        }

        /* Stats Premium */
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 16px;
            border: 1px solid #f1f5f9;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            background: rgba(57, 169, 0, 0.1);
            color: #39A900;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }
    </style>

    <div class="main-content">
        <div class="dashboard-top-bar">
                <div>
                    <h1>👋 ¡Hola, <?php echo htmlspecialchars($_SESSION['usuario_nombre'] ?? $_SESSION['nombre']); ?>!</h1>
                    <p>Bienvenido a tu panel de gestión académica.</p>
                </div>
            </div>
        </div>
        
        <!-- Estadísticas -->
        <div class="stats-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px;">
            <div class="stat-card">
                <div class="stat-icon"><i data-lucide="file-text"></i></div>
                <h3 style="color: #64748b; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Mis Fichas</h3>
                <p style="font-size: 28px; font-weight: 800; color: #1e293b; margin: 0;"><?php echo $estadisticas['total_fichas']; ?></p>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon"><i data-lucide="calendar"></i></div>
                <h3 style="color: #64748b; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Total Asignaciones</h3>
                <p style="font-size: 28px; font-weight: 800; color: #1e293b; margin: 0;"><?php echo $estadisticas['total_asignaciones']; ?></p>
            </div>
            
            <div class="stat-card" style="border-bottom: 4px solid #39A900;">
                <div class="stat-icon" style="background: rgba(57, 169, 0, 0.2);"><i data-lucide="clock"></i></div>
                <h3 style="color: #64748b; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Asignaciones Hoy</h3>
                <p style="font-size: 28px; font-weight: 800; color: #39A900; margin: 0;"><?php echo $estadisticas['asignaciones_hoy']; ?></p>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon"><i data-lucide="layout"></i></div>
                <h3 style="color: #64748b; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Esta Semana</h3>
                <p style="font-size: 28px; font-weight: 800; color: #1e293b; margin: 0;"><?php echo $estadisticas['asignaciones_semana']; ?></p>
            </div>
        </div>
        
        <!-- Mis Fichas -->
        <div class="section-card">
            <h2>📚 Mis Fichas Asignadas</h2>
            
            <?php if (count($fichas) > 0): ?>
                <?php foreach (array_slice($fichas, 0, 5) as $ficha): ?>
                    <div class="ficha-item">
                        <h4>Ficha <?php echo htmlspecialchars($ficha['fich_numero']); ?></h4>
                        <p><strong>Programa:</strong> <?php echo htmlspecialchars($ficha['prog_denominacion']); ?></p>
                        <p>
                            <span class="badge badge-primary"><?php echo htmlspecialchars($ficha['fich_jornada']); ?></span>
                            <span class="badge badge-success"><?php echo htmlspecialchars($ficha['prog_tipo']); ?></span>
                        </p>
                        <p><strong>Coordinación:</strong> <?php echo htmlspecialchars($ficha['coord_nombre']); ?></p>
                        <p><strong>Asignaciones:</strong> <?php echo $ficha['total_asignaciones']; ?></p>
                    </div>
                <?php endforeach; ?>
                
                <?php if (count($fichas) > 5): ?>
                    <a href="<?php echo BASE_PATH; ?>?controller=instructor_dashboard&action=misFichas&view_instructor_id=<?php echo $view_instructor_id; ?>" class="btn-ver-mas">
                        Ver todas mis fichas (<?php echo count($fichas); ?>)
                    </a>
                <?php endif; ?>
            <?php else: ?>
                <div class="empty-state">
                    <p>No tienes fichas asignadas actualmente.</p>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Próximas Asignaciones -->
        <div class="section-card">
            <h2>📅 Próximas Asignaciones</h2>
            
            <?php if (count($asignaciones) > 0): ?>
                <?php foreach ($asignaciones as $asig): ?>
                    <div class="asignacion-item">
                        <div class="fecha">
                            <?php 
                            $fecha = new DateTime($asig['asig_fecha_ini']);
                            echo $fecha->format('d/m/Y H:i'); 
                            ?> - 
                            <?php 
                            $fechaFin = new DateTime($asig['asig_fecha_fin']);
                            echo $fechaFin->format('H:i'); 
                            ?>
                        </div>
                        <div class="detalles">
                            <strong>Ficha:</strong> <?php echo htmlspecialchars($asig['fich_numero']); ?> | 
                            <strong>Ambiente:</strong> <?php echo htmlspecialchars($asig['amb_nombre']); ?> | 
                            <strong>Competencia:</strong> <?php echo htmlspecialchars($asig['comp_nombre_corto']); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <a href="<?php echo BASE_PATH; ?>?controller=instructor_dashboard&action=misAsignaciones&view_instructor_id=<?php echo $view_instructor_id; ?>" class="btn-ver-mas">
                    Ver todas mis asignaciones
                </a>
            <?php else: ?>
                <div class="empty-state">
                    <p>No tienes asignaciones próximas.</p>
                </div>
            <?php endif; ?>
        </div>
        <!-- Mi Calendario de Asignaciones -->
        <div class="calendar-container">
            <div class="calendar-header">
                <h2>📅 Mi Calendario de Asignaciones</h2>
                <div class="calendar-nav">
                    <button class="btn-nav" id="prevMonth"><i data-lucide="chevron-left"></i></button>
                    <span id="currentMonth" style="font-weight: bold; min-width: 150px; text-align: center;"></span>
                    <button class="btn-nav" id="nextMonth"><i data-lucide="chevron-right"></i></button>
                    <button class="btn-nav" id="todayBtn">Hoy</button>
                </div>
            </div>
            <div id="calendar"></div>
        </div>
    </div>
    
    <?php include __DIR__ . '/../layout/footer.php'; ?>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        // Datos de asignaciones desde PHP
        const asignaciones = <?php echo json_encode($asignacionesCalendario); ?>;
        const BASE_PATH = '<?php echo BASE_PATH; ?>';
        
        let currentDate = new Date();
        let currentMonth = currentDate.getMonth();
        let currentYear = currentDate.getFullYear();
        
        const monthNames = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                            'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
        const workDayNames = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie'];
        
        function renderCalendar() {
            const lastDayDate = new Date(currentYear, currentMonth + 1, 0).getDate();
            
            document.getElementById('currentMonth').textContent = `${monthNames[currentMonth]} ${currentYear}`;
            
            let calendarHTML = '<div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 12px; margin-top: 16px;">';
            
            workDayNames.forEach(day => {
                calendarHTML += `<div style="text-align: center; font-weight: 800; color: #64748b; font-size: 13px; padding: 12px 0; text-transform: uppercase; letter-spacing: 1px;">${day}</div>`;
            });
            
            // Generate all days in month
            let currentDayOfWeek = new Date(currentYear, currentMonth, 1).getDay(); // 0 = Sun, 1 = Mon...
            
            // Add padding for the first week until we hit the 1st of the month
            let paddings = 0;
            if (currentDayOfWeek > 0 && currentDayOfWeek < 6) {
                 paddings = currentDayOfWeek - 1; // Mon=1 -> 0 padding, Tue=2 -> 1 padding...
            }
            
            for (let i = 0; i < paddings; i++) {
                 calendarHTML += `<div style="min-height: 120px; padding: 12px; background: #f8fafc; border-radius: 16px; border: 1px dashed #e2e8f0; opacity: 0.6;"></div>`;
            }
            
            const today = new Date();
            
            for (let day = 1; day <= lastDayDate; day++) {
                const dateObj = new Date(currentYear, currentMonth, day);
                const dayOfWeek = dateObj.getDay();
                
                // Skip weekends
                if (dayOfWeek === 0 || dayOfWeek === 6) continue;
                
                const isToday = day === today.getDate() && currentMonth === today.getMonth() && currentYear === today.getFullYear();
                
                const dayAssignments = asignaciones.filter(a => {
                    const inicio = new Date(a.fecha_inicio);
                    const fin = new Date(a.fecha_fin);
                    const d = new Date(currentYear, currentMonth, day);
                    // Reset time for safe comparison
                    inicio.setHours(0,0,0,0);
                    fin.setHours(23,59,59,999);
                    d.setHours(12,0,0,0);
                    return d >= inicio && d <= fin;
                });
                
                let dayStyle = 'min-height: 120px; padding: 14px; border: 1px solid #e2e8f0; border-radius: 16px; background: white; transition: all 0.2s; display: flex; flex-direction: column; gap: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.02);';
                let dayNumberStyle = 'font-size: 15px; font-weight: 800; color: #1e293b; margin-bottom: 4px; display: inline-block; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 10px;';
                
                if (isToday) {
                     dayStyle = 'min-height: 120px; padding: 14px; border: 2px solid #39A900; border-radius: 16px; background: #f0fdf4; transition: all 0.2s; display: flex; flex-direction: column; gap: 8px; box-shadow: 0 8px 16px rgba(57, 169, 0, 0.08);';
                     dayNumberStyle = 'font-size: 15px; font-weight: 900; color: white; background: #39A900; margin-bottom: 4px; display: inline-block; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 10px; box-shadow: 0 4px 8px rgba(57, 169, 0, 0.2);';
                }
                
                calendarHTML += `<div style="${dayStyle}">
                    <span style="${dayNumberStyle}">${day}</span>`;
                
                if (dayAssignments.length === 0) {
                     // Empty state for clarity
                     calendarHTML += `<span style="font-size: 12px; color: #cbd5e1; font-weight: 600; text-align: center; margin: auto;">Libre</span>`;
                } else {
                    dayAssignments.forEach(asig => {
                        calendarHTML += `
                        <div style="background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%); border-left: 4px solid #39A900; border-radius: 8px; padding: 8px 10px; font-size: 12px; box-shadow: 0 2px 5px rgba(0,0,0,0.04); color: #0f172a; cursor: pointer; transition: all 0.2s; border-top: 1px solid #f1f5f9; border-right: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9;" 
                             onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 12px rgba(0,0,0,0.08)';" 
                             onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 5px rgba(0,0,0,0.04)';"
                             onclick="window.location.href='${BASE_PATH}asignacion/ver/${asig.id}'"
                             title="Ficha ${asig.ficha_numero} | Programa: ${asig.programa_nombre}">
                            <div style="font-weight: 900; color: #1e293b; margin-bottom: 3px; letter-spacing: -0.2px;">Ficha ${asig.ficha_numero}</div>
                            <div style="color: #64748b; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 100%;"><i data-lucide="map-pin" style="width: 12px; height: 12px; display: inline-block; margin-right: 4px; vertical-align: middle;"></i>${asig.ambiente_nombre}</div>
                        </div>`;
                    });
                }
                
                calendarHTML += '</div>';
            }
            
            calendarHTML += '</div>';
            document.getElementById('calendar').innerHTML = calendarHTML;
            if (typeof lucide !== 'undefined') lucide.createIcons();
        }
        
        document.getElementById('prevMonth').addEventListener('click', () => {
            currentMonth--;
            if (currentMonth < 0) { currentMonth = 11; currentYear--; }
            fetchFilteredCalendar();
        });
        
        document.getElementById('nextMonth').addEventListener('click', () => {
            currentMonth++;
            if (currentMonth > 11) { currentMonth = 0; currentYear++; }
            fetchFilteredCalendar();
        });
        
        document.getElementById('todayBtn').addEventListener('click', () => {
            const today = new Date();
            currentMonth = today.getMonth();
            currentYear = today.getFullYear();
            fetchFilteredCalendar();
        });

        function fetchFilteredCalendar() {
            fetch(`${BASE_PATH}?controller=asignacion&action=getCalendar&month=${currentMonth + 1}&year=${currentYear}&instructor_id=<?php echo $view_instructor_id; ?>`)
                .then(res => res.json())
                .then(data => {
                    asignaciones.length = 0;
                    asignaciones.push(...data);
                    renderCalendar();
                });
        }
        
        renderCalendar();
    </script>
