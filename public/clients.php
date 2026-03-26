<?php
require_once __DIR__ . '/src/Models/Client.php';

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['_action'] ?? '') === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        Client::delete($id);
        header('Location: /clients.php?msg=deleted');
        exit;
    }
}

$search = trim($_GET['q']    ?? '');
$status = trim($_GET['status'] ?? '');
$clients = Client::all($search, $status);

$pageTitle = 'Clientes';
include __DIR__ . '/src/Views/layouts/header.php';
?>

<?php if (isset($_GET['msg'])): ?>
    <?php $msg = $_GET['msg'] ?>
    <div class="flash flash-<?= $msg === 'deleted' ? 'error' : 'success' ?>">
        <?= match($msg) {
            'created' => '✓ Cliente creado correctamente.',
            'updated' => '✓ Cliente actualizado.',
            'deleted' => '✗ Cliente eliminado.',
            default   => ''
        } ?>
    </div>
<?php endif ?>

<div class="actions-row">
    <form class="filter-form" method="GET" action="/clients.php">
        <input type="search" name="q" placeholder="Buscar nombre / email…" value="<?= htmlspecialchars($search) ?>">
        <select name="status">
            <option value="">Todos</option>
            <option value="lead"     <?= $status === 'lead'     ? 'selected' : '' ?>>Lead</option>
            <option value="active"   <?= $status === 'active'   ? 'selected' : '' ?>>Activo</option>
            <option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>Inactivo</option>
        </select>
        <button type="submit" class="btn btn-outline">Filtrar</button>
        <?php if ($search || $status): ?>
            <a href="/clients.php" class="btn btn-outline">✕ Limpiar</a>
        <?php endif ?>
    </form>
    <a href="/client_form.php" class="btn btn-primary">+ Nuevo Cliente</a>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Empresa</th>
                <th>Estatus</th>
                <th>Registro</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($clients)): ?>
            <tr><td colspan="7" style="text-align:center;color:var(--muted);padding:32px">
                Sin resultados.
            </td></tr>
        <?php else: ?>
            <?php foreach ($clients as $c): ?>
            <tr>
                <td style="color:var(--muted)"><?= $c['id'] ?></td>
                <td>
                    <a href="/client_detail.php?id=<?= $c['id'] ?>"
                       style="color:var(--text);text-decoration:none;font-weight:500">
                        <?= htmlspecialchars($c['name']) ?>
                    </a>
                </td>
                <td style="color:var(--muted)"><?= htmlspecialchars($c['email']) ?></td>
                <td><?= htmlspecialchars($c['company']) ?></td>
                <td><span class="badge badge-<?= $c['status'] ?>"><?= $c['status'] ?></span></td>
                <td style="color:var(--muted);white-space:nowrap">
                    <?= date('d/m/Y', strtotime($c['created_at'])) ?>
                </td>
                <td style="display:flex;gap:6px;justify-content:flex-end">
                    <a href="/client_form.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline">Editar</a>
                    <form method="POST" action="/clients.php" style="display:inline">
                        <input type="hidden" name="_action" value="delete">
                        <input type="hidden" name="id" value="<?= $c['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-danger"
                                data-confirm="¿Eliminar a <?= htmlspecialchars($c['name']) ?>?">
                            Eliminar
                        </button>
                    </form>
                </td>
            </tr>
            <?php endforeach ?>
        <?php endif ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/src/Views/layouts/footer.php'; ?>
