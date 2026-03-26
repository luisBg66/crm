<?php
require_once __DIR__ . '/src/Models/Client.php';
require_once __DIR__ . '/src/Models/Contact.php';

$pageTitle = 'Dashboard';
$stats   = Client::stats();
$recent  = Contact::recent(8);

include __DIR__ . '/src/Views/layouts/header.php';
?>

<div class="stat-grid">
    <div class="stat-card --accent">
        <div class="stat-label">Total Clientes</div>
        <div class="stat-value"><?= $stats['total'] ?></div>
    </div>
    <div class="stat-card --accent2">
        <div class="stat-label">Activos</div>
        <div class="stat-value"><?= $stats['active'] ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Leads</div>
        <div class="stat-value"><?= $stats['lead'] ?></div>
    </div>
    <div class="stat-card --danger">
        <div class="stat-label">Inactivos</div>
        <div class="stat-value"><?= $stats['inactive'] ?></div>
    </div>
</div>

<div class="card">
    <div class="card-title">Actividad Reciente</div>
    <?php if (empty($recent)): ?>
        <p style="color:var(--muted)">No hay actividad registrada.</p>
    <?php else: ?>
    <div class="table-wrap" style="border:none; margin:0;">
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Tipo</th>
                    <th>Resumen</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($recent as $c): ?>
                <tr>
                    <td style="color:var(--muted);white-space:nowrap">
                        <?= date('d/m/Y', strtotime($c['created_at'])) ?>
                    </td>
                    <td>
                        <a href="/client_detail.php?id=<?= $c['client_id'] ?>"
                           style="color:var(--accent2);text-decoration:none">
                            <?= htmlspecialchars($c['client_name']) ?>
                        </a>
                    </td>
                    <td><span class="ctype"><?= $c['type'] ?></span></td>
                    <td><?= htmlspecialchars(mb_substr($c['summary'], 0, 70)) ?>…</td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
    <?php endif ?>
</div>

<?php include __DIR__ . '/src/Views/layouts/footer.php'; ?>
