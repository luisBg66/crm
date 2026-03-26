<?php
require_once __DIR__ . '/src/Models/Contact.php';

$pageTitle = 'Contactos Recientes';
$contacts  = Contact::recent(50);
include __DIR__ . '/src/Views/layouts/header.php';
?>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Tipo</th>
                <th>Resumen</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($contacts)): ?>
            <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:32px">
                Sin contactos registrados.
            </td></tr>
        <?php else: ?>
            <?php foreach ($contacts as $c): ?>
            <tr>
                <td style="color:var(--muted);white-space:nowrap">
                    <?= date('d/m/Y H:i', strtotime($c['created_at'])) ?>
                </td>
                <td>
                    <a href="/client_detail.php?id=<?= $c['client_id'] ?>"
                       style="color:var(--accent2);text-decoration:none">
                        <?= htmlspecialchars($c['client_name']) ?>
                    </a>
                </td>
                <td><span class="ctype"><?= $c['type'] ?></span></td>
                <td><?= htmlspecialchars(mb_substr($c['summary'], 0, 100)) ?></td>
                <td>
                    <a href="/client_detail.php?id=<?= $c['client_id'] ?>"
                       class="btn btn-sm btn-outline">Ver</a>
                </td>
            </tr>
            <?php endforeach ?>
        <?php endif ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/src/Views/layouts/footer.php'; ?>
