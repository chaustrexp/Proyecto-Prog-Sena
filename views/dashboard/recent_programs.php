<!-- Programas de Formación (Premium Redesign) -->
<style>
    .recent-programs-wrapper {
        padding: 0 40px 40px;
    }

    .premium-table-container {
        background: white;
        border-radius: 32px;
        border: 1px solid #eef2f6;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(0,0,0,0.04);
    }

    .table-gradient-header {
        background: var(--premium-gradient);
        padding: 24px 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: white;
    }

    .table-header-info h2 {
        font-size: 18px;
        font-weight: 850;
        margin: 0;
        letter-spacing: -0.5px;
    }

    .table-header-info p {
        font-size: 12px;
        opacity: 0.8;
        margin: 4px 0 0;
    }

    .btn-view-all {
        background: rgba(255,255,255,0.15);
        color: white;
        padding: 10px 20px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        backdrop-filter: blur(10px);
        transition: all 0.3s;
        border: 1px solid rgba(255,255,255,0.1);
    }

    .btn-view-all:hover {
        background: white;
        color: var(--sena-dark-green);
    }

    .premium-data-table {
        width: 100%;
        border-collapse: collapse;
    }

    .premium-data-table th {
        padding: 20px 32px;
        text-align: left;
        font-size: 11px;
        font-weight: 800;
        color: var(--slate-500);
        text-transform: uppercase;
        letter-spacing: 1px;
        background: #fcfdfe;
        border-bottom: 2px solid #f1f5f9;
    }

    .premium-data-table td {
        padding: 20px 32px;
        font-size: 14px;
        color: var(--slate-700);
        border-bottom: 1px solid #f8fafc;
        vertical-align: middle;
    }

    .premium-data-table tr:hover td {
        background: #fcfdfe;
    }

    .badge-type-p {
        padding: 6px 14px;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        background: #f0fdf4;
        color: #16a34a;
    }

    .load-more-footer {
        padding: 24px;
        text-align: center;
        background: #fcfdfe;
        border-top: 1px solid #f1f5f9;
    }

    .btn-load-more {
        color: var(--slate-500);
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: color 0.2s;
    }

    .btn-load-more:hover { color: var(--sena-green); }
</style>

<div class="recent-programs-wrapper">
    <div class="premium-table-container">
        <!-- Dashboard Table Header -->
        <div class="table-gradient-header">
            <div class="table-header-info">
                <h2>Programas Recientes</h2>
                <p>Últimos programas de formación registrados en el sistema.</p>
            </div>
            <a href="<?php echo BASE_PATH; ?>programa/index" class="btn-view-all">
                Explorar Todo <i data-lucide="arrow-right" style="width:14px; display:inline; vertical-align:middle;"></i>
            </a>
        </div>

        <div style="overflow-x: auto;">
            <table class="premium-data-table">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Denominación del Programa</th>
                        <th>Título A otorgar</th>
                        <th style="text-align: right;">Nivel</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($ultimosProgramas)): ?>
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 80px 20px;">
                                <div style="background: #f8fafc; width: 64px; height: 64px; border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                                    <i data-lucide="book-open" style="width:32px; height:32px; color: #cbd5e1;"></i>
                                </div>
                                <h4 style="color: var(--slate-800); margin: 0;">No hay registros</h4>
                                <p style="color: var(--slate-400); font-size: 13px; margin-top: 8px;">No se encontraron programas registrados para mostrar.</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($ultimosProgramas as $programa): ?>
                            <tr>
                                <td>
                                    <div style="font-weight: 800; color: var(--slate-900);"><?php echo htmlspecialchars($programa['prog_codigo']); ?></div>
                                </td>
                                <td>
                                    <div style="font-weight: 700; color: var(--slate-700);"><?php echo htmlspecialchars($programa['prog_denominacion']); ?></div>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <i data-lucide="award" style="width:14px; color: #94a3b8;"></i>
                                        <span style="font-weight: 600;"><?php echo htmlspecialchars($programa['titpro_nombre'] ?? 'N/A'); ?></span>
                                    </div>
                                </td>
                                <td style="text-align: right;">
                                    <span class="badge-type-p"><?php echo htmlspecialchars($programa['prog_tipo'] ?? 'Técnico'); ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="load-more-footer">
            <a href="<?php echo BASE_PATH; ?>programa/index" class="btn-load-more">
                Ver todos los programas <i data-lucide="chevron-right" style="width:16px;"></i>
            </a>
        </div>
    </div>
</div>
