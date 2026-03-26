<?php
require_once __DIR__ . '/src/Models/Client.php';

$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$client = $id ? Client::find($id) : null;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name'    => trim($_POST['name']    ?? ''),
        'email'   => trim($_POST['email']   ?? ''),
        'phone'   => trim($_POST['phone']   ?? ''),
        'company' => trim($_POST['company'] ?? ''),
        'status'  => trim($_POST['status']  ?? 'lead'),
        'notes'   => trim($_POST['notes']   ?? ''),
    ];

    if (!$data['name'])  $errors[] = 'El nombre es obligatorio.';
    if (!$data['email'] || !filter_var($data['email'], FILTER_VALIDATE_EMAIL))
        $errors[] = 'Email inválido.';

    if (empty($errors)) {
        if ($id && $client) {
            Client::update($id, $data);
            header('Location: /clients.php?msg=updated');
        } else {
            Client::create($data);
            header('Location: /clients.php?msg=created');
        }
        exit;
    }

    // Repopulate on error
    $client = $data;
}

$pageTitle = $id ? 'Editar Cliente' : 'Nuevo Cliente';
include __DIR__ . '/src/Views/layouts/header.php';
?>

<?php foreach ($errors as $e): ?>
    <div class="flash flash-error"><?= htmlspecialchars($e) ?></div>
<?php endforeach ?>

<div class="card">
    <div class="card-title"><?= $id ? 'Editar datos del cliente' : 'Registrar nuevo cliente' ?></div>
    <form method="POST" action="/client_form.php<?= $id ? "?id=$id" : '' ?>">
        <div class="form-grid">
            <div class="form-group">
                <label for="name">Nombre completo *</label>
                <input type="text" id="name" name="name"
                       value="<?= htmlspecialchars($client['name'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars($client['email'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="phone">Teléfono</label>
                <input type="tel" id="phone" name="phone"
                       value="<?= htmlspecialchars($client['phone'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="company">Empresa / Negocio</label>
                <input type="text" id="company" name="company"
                       value="<?= htmlspecialchars($client['company'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="status">Estatus</label>
                <select id="status" name="status">
                    <option value="lead"     <?= ($client['status'] ?? '') === 'lead'     ? 'selected' : '' ?>>Lead</option>
                    <option value="active"   <?= ($client['status'] ?? '') === 'active'   ? 'selected' : '' ?>>Activo</option>
                    <option value="inactive" <?= ($client['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactivo</option>
                </select>
            </div>
            <div class="form-group --full">
                <label for="notes">Notas</label>
                <textarea id="notes" name="notes"><?= htmlspecialchars($client['notes'] ?? '') ?></textarea>
            </div>
        </div>
        <div style="display:flex;gap:10px;margin-top:20px">
            <button type="submit" class="btn btn-primary">
                <?= $id ? 'Guardar cambios' : 'Crear cliente' ?>
            </button>
            <a href="/clients.php" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/src/Views/layouts/footer.php'; ?>
