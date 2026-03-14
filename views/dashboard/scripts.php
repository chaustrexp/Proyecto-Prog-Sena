<script src="https://unpkg.com/lucide@latest"></script>
<script>
    const userRole = '<?php echo $rol; ?>';
    let rawAsignaciones = <?php echo json_encode($asignacionesCalendario); ?>;

    if (userRole === 'Coordinador' || userRole === 'Instructor') {
        rawAsignaciones = rawAsignaciones.filter(asig => {
            const day = new Date(asig.fecha_inicio).getDay();
            return day !== 0 && day !== 6;
        });
    }

    const asignaciones = rawAsignaciones;
    const BASE_PATH = '<?php echo BASE_PATH; ?>';

    let currentDate = new Date();
    let currentMonth = currentDate.getMonth();
    let currentYear = currentDate.getFullYear();
    let currentView = 'mes';

    const monthNames = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
    const dayNames = ['Dom','Lun','Mar','Mié','Jue','Vie','Sáb'];
    const dayNamesFull = ['Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','Sábado'];

    // ── Cambiar vista (Mes / Semana / Día) ──────────────────────────────────
    function cambiarVista(vista) {
        currentView = vista;
        document.querySelectorAll('.btn-vista').forEach(btn => {
            btn.style.background  = 'transparent';
            btn.style.color       = '#6b7280';
            btn.style.boxShadow   = 'none';
            btn.style.fontWeight  = '600';
        });
        const btnActivo = document.getElementById('btn' + vista.charAt(0).toUpperCase() + vista.slice(1));
        btnActivo.style.background = 'white';
        btnActivo.style.color      = '#39A900';
        btnActivo.style.boxShadow  = '0 2px 8px rgba(0,0,0,0.12)';
        btnActivo.style.fontWeight = '700';
        const textoVista = vista === 'mes' ? 'mensual' : vista === 'semana' ? 'semanal' : 'diaria';
        document.getElementById('vistaActual').textContent = textoVista;
        if (vista === 'mes')         renderCalendar();
        else if (vista === 'semana') renderWeekView();
        else                         renderDayView();
    }

    // ── Vista Mensual ────────────────────────────────────────────────────────
    function renderCalendar() {
        const firstDay     = new Date(currentYear, currentMonth, 1);
        const lastDay      = new Date(currentYear, currentMonth + 1, 0);
        const prevLastDay  = new Date(currentYear, currentMonth, 0);
        const firstDayIdx  = firstDay.getDay();
        const lastDayDate  = lastDay.getDate();
        const prevLastDate = prevLastDay.getDate();
        const today        = new Date();
        const cols         = (userRole === 'Coordinador' || userRole === 'Instructor') ? 5 : 7;

        document.getElementById('currentMonth').textContent = monthNames[currentMonth] + ' ' + currentYear;

        let html = `<div style="display:grid;grid-template-columns:repeat(${cols},1fr);gap:8px;">`;

        const visibleDays = (userRole === 'Coordinador' || userRole === 'Instructor') ? dayNames.slice(1,6) : dayNames;
        visibleDays.forEach(d => {
            html += `<div style="text-align:center;font-weight:600;color:#6b7280;font-size:12px;padding:8px 0;text-transform:uppercase;">${d}</div>`;
        });

        if (userRole !== 'Coordinador' && userRole !== 'Instructor') {
            for (let i = firstDayIdx; i > 0; i--) {
                html += `<div style="min-height:100px;padding:8px;background:#f9fafb;border-radius:8px;opacity:0.5;"><div style="font-size:14px;color:#9ca3af;">${prevLastDate - i + 1}</div></div>`;
            }
        }

        for (let day = 1; day <= lastDayDate; day++) {
            const dateStr    = `${currentYear}-${String(currentMonth+1).padStart(2,'0')}-${String(day).padStart(2,'0')}`;
            const dayObj     = new Date(currentYear, currentMonth, day);
            const dow        = dayObj.getDay();
            if ((userRole === 'Coordinador' || userRole === 'Instructor') && (dow === 0 || dow === 6)) continue;
            const isToday    = day === today.getDate() && currentMonth === today.getMonth() && currentYear === today.getFullYear();
            const dayAssigns = asignaciones.filter(a => dayObj >= new Date(a.fecha_inicio) && dayObj <= new Date(a.fecha_fin));
            const bg         = isToday ? '#E8F5E8' : 'white';
            const border     = isToday ? '2px solid #39A900' : '1px solid #e5e7eb';
            const cellStyle  = userRole === 'Instructor' ? `min-height:120px;padding:12px;display:flex;flex-direction:column;gap:6px;background:${bg};border:${border};border-radius:12px;cursor:pointer;transition:all 0.2s;box-shadow:0 2px 4px rgba(0,0,0,0.02);` : `min-height:100px;padding:8px;background:${bg};border:${border};border-radius:8px;cursor:pointer;transition:all 0.2s;`;
            
            html += `<div style="${cellStyle}" class="calendar-day" data-date="${dateStr}" onclick="verAsignacionesDia('${dateStr}',${JSON.stringify(dayAssigns).replace(/"/g,'&quot;')})">
                <div style="font-size:14px;color:${isToday?'#39A900':'#1f2937'};font-weight:${isToday?'800':'600'};margin-bottom:4px;">${day}</div>`;
            dayAssigns.slice(0,2).forEach(a => {
                if (userRole === 'Instructor') {
                    html += `<div style="background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%); border-left: 3px solid #39A900; border-radius: 6px; padding: 6px 8px; font-size: 11px; box-shadow: 0 2px 4px rgba(0,0,0,0.04); color: #0f172a; font-weight: 700; margin-bottom: 2px; border-top: 1px solid #f1f5f9; border-right: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; cursor: pointer; transition: transform 0.2s;" title="Ficha ${a.ficha_numero} - ${a.ambiente_nombre || 'Sin Ambiente'}" onclick="event.stopPropagation();verDetalleAsignacion(${a.id})" onmouseover="this.style.transform='translateX(2px)'" onmouseout="this.style.transform='translateX(0)'">
                        <div style="margin-bottom:2px;">Ficha ${a.ficha_numero}</div>
                        <div style="font-size:9px;color:#64748b;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">📍 ${a.ambiente_nombre || 'Ambiente N/A'}</div>
                    </div>`;
                } else {
                    html += `<div style="background:#39A900;color:white;padding:3px 6px;border-radius:4px;font-size:10px;margin-bottom:2px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="${a.instructor_nombre} - Ficha ${a.ficha_numero}" onclick="event.stopPropagation();verDetalleAsignacion(${a.id})">📚 ${a.ficha_numero}</div>`;
                }
            });
            if (dayAssigns.length > 2) html += `<div style="font-size:10px;color:#6b7280;">+${dayAssigns.length-2} más</div>`;
            html += '</div>';
        }

        if (userRole !== 'Coordinador' && userRole !== 'Instructor') {
            const rem = 7 - ((firstDayIdx + lastDayDate) % 7);
            if (rem < 7) for (let i = 1; i <= rem; i++) {
                html += `<div style="min-height:100px;padding:8px;background:#f9fafb;border-radius:8px;opacity:0.5;"><div style="font-size:14px;color:#9ca3af;">${i}</div></div>`;
            }
        }

        html += '</div>';
        document.getElementById('calendar').innerHTML = html;

        document.querySelectorAll('.calendar-day').forEach(el => {
            el.addEventListener('mouseenter', function() { if (!this.style.background.includes('#E8F5E8')) { this.style.background='#f9fafb'; this.style.transform='scale(1.02)'; } });
            el.addEventListener('mouseleave', function() { if (!this.style.background.includes('#E8F5E8')) { this.style.background='white'; this.style.transform='scale(1)'; } });
        });
        lucide.createIcons();
    }

    // ── Vista Semanal ────────────────────────────────────────────────────────
    function renderWeekView() {
        const startOfWeek = new Date(currentDate);
        startOfWeek.setDate(currentDate.getDate() - currentDate.getDay());
        const endOfWeek = new Date(startOfWeek);
        endOfWeek.setDate(startOfWeek.getDate() + 6);
        const today = new Date();
        const cols  = (userRole === 'Coordinador' || userRole === 'Instructor') ? 5 : 7;

        document.getElementById('currentMonth').textContent =
            `${startOfWeek.getDate()} ${monthNames[startOfWeek.getMonth()]} – ${endOfWeek.getDate()} ${monthNames[endOfWeek.getMonth()]} ${endOfWeek.getFullYear()}`;

        let html = `<div style="display:grid;grid-template-columns:repeat(${cols},1fr);gap:8px;">`;

        // Headers
        for (let i = 0; i < 7; i++) {
            if ((userRole === 'Coordinador' || userRole === 'Instructor') && (i === 0 || i === 6)) continue;
            const d = new Date(startOfWeek); d.setDate(startOfWeek.getDate() + i);
            const isToday = d.toDateString() === today.toDateString();
            html += `<div style="text-align:center;padding:8px 0;">
                <div style="font-size:11px;font-weight:700;color:${isToday?'#39A900':'#6b7280'};text-transform:uppercase;">${dayNames[i]}</div>
                <div style="font-size:22px;font-weight:800;color:${isToday?'#39A900':'#1f2937'};width:36px;height:36px;border-radius:50%;background:${isToday?'#E8F5E8':'transparent'};display:inline-flex;align-items:center;justify-content:center;margin-top:4px;">${d.getDate()}</div>
            </div>`;
        }

        // Celdas
        for (let i = 0; i < 7; i++) {
            if ((userRole === 'Coordinador' || userRole === 'Instructor') && (i === 0 || i === 6)) continue;
            const d = new Date(startOfWeek); d.setDate(startOfWeek.getDate() + i);
            const dateStr    = `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`;
            const isToday    = d.toDateString() === today.toDateString();
            const dayAssigns = asignaciones.filter(a => d >= new Date(a.fecha_inicio) && d <= new Date(a.fecha_fin));
            const bg         = isToday ? '#E8F5E8' : 'white';
            const border     = isToday ? '2px solid #39A900' : '1px solid #e5e7eb';

            html += `<div style="min-height:150px;padding:10px;background:${bg};border:${border};border-radius:8px;cursor:pointer;" class="calendar-day" onclick="verAsignacionesDia('${dateStr}',${JSON.stringify(dayAssigns).replace(/"/g,'&quot;')})">`;
            dayAssigns.forEach(a => {
                if (userRole === 'Instructor') {
                    html += `<div style="background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%); border-left: 4px solid #39A900; border-radius: 8px; padding: 10px; font-size: 11px; box-shadow: 0 4px 6px rgba(0,0,0,0.03); color: #0f172a; margin-bottom: 8px; border-top: 1px solid #f1f5f9; border-right: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; cursor: pointer; transition: transform 0.2s;" onclick="event.stopPropagation();verDetalleAsignacion(${a.id})" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                        <div style="font-weight:800;font-size:12px;margin-bottom:4px;">Ficha ${a.ficha_numero}</div>
                        <div style="font-size:10px;color:#64748b;font-weight:600;margin-bottom:2px;">📍 ${a.ambiente_nombre || 'Ambiente N/A'}</div>
                        <div style="font-size:10px;opacity:0.9;color:#39A900;font-weight:700;">⏰ ${a.hora_inicio || ''}</div>
                    </div>`;
                } else {
                    html += `<div style="background:#39A900;color:white;padding:6px 8px;border-radius:6px;font-size:11px;margin-bottom:4px;cursor:pointer;" onclick="event.stopPropagation();verDetalleAsignacion(${a.id})">
                        <div style="font-weight:700;">📚 ${a.ficha_numero}</div>
                        <div style="font-size:10px;opacity:0.9;">${a.hora_inicio || ''}</div>
                    </div>`;
                }
            });
            if (dayAssigns.length === 0) html += `<div style="font-size:11px;color:#d1d5db;text-align:center;margin-top:20px;">Sin clases</div>`;
            html += '</div>';
        }

        html += '</div>';
        document.getElementById('calendar').innerHTML = html;
        lucide.createIcons();
    }

    // ── Vista Diaria ─────────────────────────────────────────────────────────
    function renderDayView() {
        document.getElementById('currentMonth').textContent =
            `${dayNamesFull[currentDate.getDay()]}, ${currentDate.getDate()} de ${monthNames[currentMonth]} ${currentYear}`;

        const dayAssigns = asignaciones.filter(a => {
            const d = new Date(currentDate); d.setHours(0,0,0,0);
            const ini = new Date(a.fecha_inicio); ini.setHours(0,0,0,0);
            const fin = new Date(a.fecha_fin);   fin.setHours(0,0,0,0);
            return d >= ini && d <= fin;
        });

        let html = '<div style="max-width:800px;margin:0 auto;">';

        if (dayAssigns.length === 0) {
            html += `<div style="text-align:center;padding:60px 20px;color:#6b7280;">
                <div style="font-size:64px;margin-bottom:16px;">📅</div>
                <p style="font-size:18px;font-weight:600;margin:0 0 16px;">No hay asignaciones para este día</p>
            </div>`;
        } else {
            const porHora = {};
            dayAssigns.forEach(a => { const h = a.hora_inicio || 'Sin hora'; if (!porHora[h]) porHora[h]=[]; porHora[h].push(a); });
            Object.keys(porHora).sort().forEach(hora => {
                html += `<div style="margin-bottom:24px;">
                    <div style="font-size:13px;font-weight:700;color:#6b7280;margin-bottom:10px;display:flex;align-items:center;gap:6px;">
                        <i data-lucide="clock" style="width:14px;height:14px;"></i> ${hora}
                    </div>`;
                porHora[hora].forEach(a => {
                    html += `<div style="background:white;border:2px solid #e5e7eb;border-left:4px solid #39A900;border-radius:10px;padding:18px;margin-bottom:10px;cursor:pointer;transition:all 0.2s;"
                         onmouseover="this.style.borderColor='#39A900';this.style.transform='translateX(4px)';this.style.boxShadow='0 4px 12px rgba(57,169,0,0.15)'"
                         onmouseout="this.style.borderColor='#e5e7eb';this.style.borderLeftColor='#39A900';this.style.transform='translateX(0)';this.style.boxShadow='none'"
                         onclick="verDetalleAsignacion(${a.id})">
                        <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:10px;">
                            <div>
                                <div style="font-weight:700;color:#1f2937;font-size:17px;margin-bottom:3px;">📚 Ficha ${a.ficha_numero}</div>
                                <div style="font-size:13px;color:#6b7280;"><strong>Instructor:</strong> ${a.instructor_nombre}</div>
                            </div>
                            <span style="background:#E8F5E8;color:#39A900;padding:5px 12px;border-radius:12px;font-size:11px;font-weight:700;">ACTIVA</span>
                        </div>
                        <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:10px;font-size:13px;color:#6b7280;">
                            ${a.ambiente_nombre   ? `<div><strong>Ambiente:</strong> ${a.ambiente_nombre}</div>` : ''}
                            ${a.competencia_nombre? `<div><strong>Competencia:</strong> ${a.competencia_nombre}</div>` : ''}
                            <div><strong>Horario:</strong> ${a.hora_inicio} – ${a.hora_fin}</div>
                        </div>
                    </div>`;
                });
                html += '</div>';
            });
        }

        html += '</div>';
        document.getElementById('calendar').innerHTML = html;
        lucide.createIcons();
    }

    // ── Navegación (prev / next / hoy) ───────────────────────────────────────
    document.getElementById('prevMonth').addEventListener('click', () => {
        if (currentView === 'mes') {
            currentMonth--; if (currentMonth < 0) { currentMonth = 11; currentYear--; }
            renderCalendar();
        } else if (currentView === 'semana') {
            currentDate.setDate(currentDate.getDate() - 7);
            currentMonth = currentDate.getMonth(); currentYear = currentDate.getFullYear();
            renderWeekView();
        } else {
            currentDate.setDate(currentDate.getDate() - 1);
            currentMonth = currentDate.getMonth(); currentYear = currentDate.getFullYear();
            renderDayView();
        }
    });

    document.getElementById('nextMonth').addEventListener('click', () => {
        if (currentView === 'mes') {
            currentMonth++; if (currentMonth > 11) { currentMonth = 0; currentYear++; }
            renderCalendar();
        } else if (currentView === 'semana') {
            currentDate.setDate(currentDate.getDate() + 7);
            currentMonth = currentDate.getMonth(); currentYear = currentDate.getFullYear();
            renderWeekView();
        } else {
            currentDate.setDate(currentDate.getDate() + 1);
            currentMonth = currentDate.getMonth(); currentYear = currentDate.getFullYear();
            renderDayView();
        }
    });

    document.getElementById('todayBtn').addEventListener('click', () => {
        currentDate = new Date();
        currentMonth = currentDate.getMonth();
        currentYear  = currentDate.getFullYear();
        if (currentView === 'mes')         renderCalendar();
        else if (currentView === 'semana') renderWeekView();
        else                               renderDayView();
    });

    // ── Modal: asignaciones de un día ────────────────────────────────────────
    function verAsignacionesDia(fecha, asigs) {
        const fechaObj = new Date(fecha + 'T00:00:00');
        const fechaFmt = fechaObj.toLocaleDateString('es-ES', { weekday:'long', year:'numeric', month:'long', day:'numeric' });

        let body = '';
        if (asigs.length === 0) {
            body = `<div style="text-align:center;padding:40px 20px;color:#6b7280;">
                <div style="font-size:48px;margin-bottom:12px;">📅</div>
                <p style="font-size:15px;margin:0;">No hay asignaciones para este día</p>
            </div>`;
        } else {
            body = asigs.map(a => `
                <div style="background:white;border:2px solid #e5e7eb;border-radius:10px;padding:14px;margin-bottom:10px;cursor:pointer;transition:all 0.2s;"
                     onmouseover="this.style.borderColor='#39A900';this.style.boxShadow='0 4px 12px rgba(57,169,0,0.15)'"
                     onmouseout="this.style.borderColor='#e5e7eb';this.style.boxShadow='none'"
                     onclick="document.getElementById('modalDia').remove();verDetalleAsignacion(${a.id})">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                        <div style="font-weight:700;color:#1f2937;">📚 Ficha ${a.ficha_numero}</div>
                        <span style="background:#E8F5E8;color:#39A900;padding:3px 10px;border-radius:10px;font-size:11px;font-weight:700;">ACTIVA</span>
                    </div>
                    <div style="font-size:13px;color:#6b7280;"><strong>Instructor:</strong> ${a.instructor_nombre}</div>
                    ${a.ambiente_nombre    ? `<div style="font-size:13px;color:#6b7280;"><strong>Ambiente:</strong> ${a.ambiente_nombre}</div>` : ''}
                    ${a.competencia_nombre ? `<div style="font-size:13px;color:#6b7280;"><strong>Competencia:</strong> ${a.competencia_nombre}</div>` : ''}
                </div>`).join('');
        }

        document.body.insertAdjacentHTML('beforeend', `
            <div id="modalDia" style="position:fixed;inset:0;background:rgba(0,0,0,0.55);backdrop-filter:blur(4px);display:flex;align-items:center;justify-content:center;z-index:9999;padding:20px;" onclick="if(event.target.id==='modalDia')this.remove()">
                <div style="background:white;border-radius:20px;max-width:560px;width:100%;box-shadow:0 30px 80px rgba(0,0,0,0.25);overflow:hidden;max-height:90vh;display:flex;flex-direction:column;" onclick="event.stopPropagation()">
                    <div style="background:linear-gradient(135deg,#39A900,#007832);padding:24px 28px;color:white;position:relative;">
                        <button onclick="document.getElementById('modalDia').remove()" style="position:absolute;top:14px;right:14px;background:rgba(255,255,255,0.2);border:none;color:white;width:32px;height:32px;border-radius:50%;cursor:pointer;font-size:18px;line-height:1;">×</button>
                        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;opacity:0.8;margin-bottom:4px;">Asignaciones del Día</div>
                        <div style="font-size:17px;font-weight:700;">${fechaFmt}</div>
                    </div>
                    <div style="padding:20px 24px;overflow-y:auto;">${body}</div>
                    <div style="padding:14px 24px;border-top:1px solid #e5e7eb;display:flex;justify-content:flex-end;gap:10px;">
                        <button onclick="document.getElementById('modalDia').remove()" style="background:#f3f4f6;color:#374151;border:none;padding:9px 22px;border-radius:9px;font-size:13px;font-weight:600;cursor:pointer;">Cerrar</button>
                        <a href="${BASE_PATH}asignacion/index" style="background:#39A900;color:white;border:none;padding:9px 22px;border-radius:9px;font-size:13px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;">Ver Todas</a>
                    </div>
                </div>
            </div>`);
    }

    // ── Modal: detalle de asignación ─────────────────────────────────────────
    function verDetalleAsignacion(id) {
        if (!id) return;
        fetch(`${BASE_PATH}views/asignacion/get_asignacion.php?id=${id}`)
            .then(r => { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
            .then(data => {
                if (data.error) { alert('Error: ' + data.error); return; }

                const estadoIcon  = data.estado === 'Activa' ? '✅' : data.estado === 'Pendiente' ? '⏳' : '🔴';
                const estadoColor = data.estado === 'Activa' ? '#39A900' : data.estado === 'Pendiente' ? '#D97706' : '#DC2626';

                document.body.insertAdjacentHTML('beforeend', `
                    <style>@keyframes mFadeIn{from{opacity:0;transform:scale(.96) translateY(10px)}to{opacity:1;transform:scale(1) translateY(0)}}</style>
                    <div id="modalDetalle" style="position:fixed;inset:0;background:rgba(0,0,0,0.55);backdrop-filter:blur(4px);display:flex;align-items:center;justify-content:center;z-index:10000;padding:20px;" onclick="if(event.target.id==='modalDetalle')this.remove()">
                        <div style="background:white;border-radius:20px;max-width:500px;width:100%;box-shadow:0 30px 80px rgba(0,0,0,0.28);overflow:hidden;animation:mFadeIn .2s ease;" onclick="event.stopPropagation()">

                            <!-- Header -->
                            <div style="background:linear-gradient(135deg,#39A900,#007832);padding:26px 28px 20px;color:white;position:relative;">
                                <button onclick="document.getElementById('modalDetalle').remove()" style="position:absolute;top:14px;right:14px;background:rgba(255,255,255,0.2);border:none;color:white;width:34px;height:34px;border-radius:50%;cursor:pointer;font-size:20px;line-height:1;display:flex;align-items:center;justify-content:center;">×</button>
                                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;opacity:0.8;margin-bottom:6px;">Asignación</div>
                                <div style="font-size:28px;font-weight:800;letter-spacing:-1px;margin-bottom:8px;">ID # ${data.id}</div>
                                <span style="display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,0.2);padding:4px 14px;border-radius:20px;font-size:12px;font-weight:700;">${estadoIcon} ${data.estado}</span>
                            </div>

                            <!-- Body -->
                            <div style="padding:22px 24px;display:grid;gap:10px;">

                                <!-- Instructor -->
                                <div style="background:#f8fafc;border-radius:12px;padding:14px 16px;display:flex;align-items:center;gap:14px;">
                                    <div style="width:40px;height:40px;background:#e8f5e8;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">👤</div>
                                    <div>
                                        <div style="font-size:10px;color:#9ca3af;font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-bottom:2px;">Instructor</div>
                                        <div style="font-size:15px;font-weight:700;color:#1f2937;">${data.instructor_nombre}</div>
                                    </div>
                                </div>

                                <!-- Ficha -->
                                <div style="background:#f8fafc;border-radius:12px;padding:14px 16px;display:flex;align-items:center;gap:14px;">
                                    <div style="width:40px;height:40px;background:#e8f5e8;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">📚</div>
                                    <div>
                                        <div style="font-size:10px;color:#9ca3af;font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-bottom:2px;">Ficha</div>
                                        <div style="font-size:15px;font-weight:700;color:#1f2937;">${data.ficha_numero}</div>
                                    </div>
                                </div>

                                <!-- Ambiente + Competencia -->
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                                    ${data.ambiente_nombre !== 'No disponible' ? `
                                    <div style="background:#f8fafc;border-radius:12px;padding:12px 14px;">
                                        <div style="font-size:10px;color:#9ca3af;font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">Ambiente</div>
                                        <div style="font-size:13px;font-weight:600;color:#1f2937;">🏫 ${data.ambiente_nombre}</div>
                                    </div>` : ''}
                                    ${data.competencia_nombre !== 'No disponible' ? `
                                    <div style="background:#f8fafc;border-radius:12px;padding:12px 14px;">
                                        <div style="font-size:10px;color:#9ca3af;font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">Competencia</div>
                                        <div style="font-size:13px;font-weight:600;color:#1f2937;">🎯 ${data.competencia_nombre}</div>
                                    </div>` : ''}
                                </div>

                                <!-- Período + Horario -->
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                                    <div style="background:#f8fafc;border-radius:12px;padding:12px 14px;">
                                        <div style="font-size:10px;color:#9ca3af;font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">Período</div>
                                        <div style="font-size:13px;font-weight:600;color:#1f2937;">📅 ${data.fecha_inicio_formatted}</div>
                                        <div style="font-size:11px;color:#6b7280;margin-top:2px;">hasta ${data.fecha_fin_formatted}</div>
                                    </div>
                                    <div style="background:#f8fafc;border-radius:12px;padding:12px 14px;">
                                        <div style="font-size:10px;color:#9ca3af;font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">Horario</div>
                                        <div style="font-size:13px;font-weight:600;color:#1f2937;">⏰ ${data.hora_inicio} – ${data.hora_fin}</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Footer -->
                            <div style="padding:14px 24px 22px;display:flex;justify-content:space-between;align-items:center;">
                                <a href="${BASE_PATH}asignacion/edit/${data.id}" style="color:#39A900;font-size:13px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:5px;">✏️ Editar</a>
                                <button onclick="document.getElementById('modalDetalle').remove()" style="background:#f3f4f6;color:#374151;border:none;padding:9px 26px;border-radius:9px;font-size:13px;font-weight:600;cursor:pointer;">Cerrar</button>
                            </div>
                        </div>
                    </div>`);
            })
            .catch(err => console.error('Error al cargar asignación:', err));
    }

    // ── Init ─────────────────────────────────────────────────────────────────
    renderCalendar();
    lucide.createIcons();

    document.querySelectorAll('.stat-card').forEach(c => {
        c.addEventListener('mouseenter', () => { c.style.transform='translateY(-4px)'; c.style.boxShadow='0 4px 12px rgba(0,0,0,0.1)'; });
        c.addEventListener('mouseleave', () => { c.style.transform='translateY(0)'; c.style.boxShadow='none'; });
    });
    document.querySelectorAll('.table-row').forEach(r => {
        r.addEventListener('mouseenter', () => r.style.background='#f9fafb');
        r.addEventListener('mouseleave', () => r.style.background='white');
    });

    document.addEventListener('DOMContentLoaded', () => {
        const obs = new IntersectionObserver((entries, o) => {
            entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('is-visible'); o.unobserve(e.target); } });
        }, { threshold: 0.1 });
        document.querySelectorAll('.stat-card,.table-container,.table-section,.form-container,.profile-card,.profile-stats,.dashboard-header').forEach((el, i) => {
            el.classList.add('animate-on-scroll');
            if (el.classList.contains('stat-card')) el.classList.add(`stagger-${(i%5)+1}`);
            obs.observe(el);
        });
    });
</script>
