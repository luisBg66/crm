<?php
require_once __DIR__ . '/src/Models/Client.php';
require_once __DIR__ . '/src/Models/Contact.php';

$id = (int)($_GET['id'] ?? 0);
$client = $id ? Client::find($id) : null;
if (!$client) { header('Location: /clients.php'); exit; }

// Handle new contact
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['_action'] ?? '') === 'add_contact') {
    $summary = trim($_POST['summary'] ?? '');
    $type    = trim($_POST['type']    ?? 'note');
    if ($summary) {
        Contact::create(['client_id' => $id, 'type' => $type, 'summary' => $summary]);
    }
    header("Location: /client_detail.php?id=$id");
    exit;
}

// Handle contact delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['_action'] ?? '') === 'del_contact') {
    $cid = (int)($_POST['contact_id'] ?? 0);
    if ($cid) Contact::delete($cid);
    header("Location: /client_detail.php?id=$id");
    exit;
}

$contacts  = Contact::byClient($id);
$pageTitle = htmlspecialchars($client['name']);
include __DIR__ . '/src/Views/layouts/header.php';
?>

<div style="display:flex;gap:12px;margin-bottom:24px;align-items:center">
    <a href="/clients.php" class="btn btn-outline btn-sm">← Volver</a>
    <a href="/client_form.php?id=<?= $id ?>" class="btn btn-outline btn-sm">Editar</a>
</div>

<div style="display:grid;grid-template-columns:1fr 1.5fr;gap:20px">

    <!-- Info Card -->
    <div class="card" style="height:fit-content">
        <div class="card-title">Información</div>
        <table style="width:100%">
            <tbody>
            <?php
            $rows = [
                'Email'   => htmlspecialchars($client['email']),
                'Teléfono'=> htmlspecialchars($client['phone']),
                'Empresa' => htmlspecialchars($client['company']),
                'Registro'=> date('d/m/Y', strtotime($client['created_at'])),
            ];
            foreach ($rows as $label => $val): ?>
            <tr>
                <td style="color:var(--muted);padding:7px 0;font-size:11px;
                    letter-spacing:1px;text-transform:uppercase;width:90px"><?= $label ?></td>
                <td style="padding:7px 0"><?= $val ?: '<span style="color:var(--muted)">—</span>' ?></td>
            </tr>
            <?php endforeach ?>
            <tr>
                <td style="color:var(--muted);padding:7px 0;font-size:11px;
                    letter-spacing:1px;text-transform:uppercase">Estatus</td>
                <td style="padding:7px 0">
                    <span class="badge badge-<?= $client['status'] ?>"><?= $client['status'] ?></span>
                </td>
            </tr>
            </tbody>
        </table>
        <?php if ($client['notes']): ?>
        <div style="margin-top:16px;padding-top:16px;border-top:1px solid var(--border)">
            <div style="font-size:10px;letter-spacing:1px;text-transform:uppercase;
                 color:var(--muted);margin-bottom:6px">Notas</div>
            <p style="line-height:1.6;color:var(--text)"><?= nl2br(htmlspecialchars($client['notes'])) ?></p>
        </div>
        <?php endif ?>
    </div>

    <!-- Contacts -->
    <div>
        <div class="card">
            <div class="card-title">Agregar Contacto</div>
            <form method="POST" action="/client_detail.php?id=<?= $id ?>">
                <input type="hidden" name="_action" value="add_contact">
                <div class="form-grid" style="grid-template-columns:1fr 1fr">
                    <div class="form-group">
                        <label>Tipo</label>
                        <select name="type">
                            <option value="note">Nota</option>
                            <option value="call">Llamada</option>
                            <option value="email">Email</option>
                            <option value="meeting">Reunión</option>
                        </select>
                    </div>
                    <div class="form-group --full">
                        <label>Resumen *</label>
                        <textarea name="summary" placeholder="Describe el contacto…"></textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" style="margin-top:14px">Registrar</button>
            </form>
        </div>

        <div class="card">
            <div class="card-title">Historial (<?= count($contacts) ?>)</div>
            <?php if (empty($contacts)): ?>
                <p style="color:var(--muted)">Sin registros todavía.</p>
            <?php else: ?>
            <div style="display:flex;flex-direction:column;gap:10px">
                <?php foreach ($contacts as $c): ?>
                <div style="padding:12px 14px;background:var(--bg);border:1px solid var(--border);
                     border-radius:var(--radius);display:flex;gap:12px;align-items:flex-start">
                    <div style="flex:1">
                        <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px">
                            <span class="ctype"><?= $c['type'] ?></span>
                            <span style="color:var(--muted);font-size:11px">
                                <?= date('d/m/Y H:i', strtotime($c['created_at'])) ?>
                            </span>
                        </div>
                        <p style="line-height:1.55"><?= htmlspecialchars($c['summary']) ?></p>
                    </div>
                    <form method="POST" action="/client_detail.php?id=<?= $id ?>">
                        <input type="hidden" name="_action"    value="del_contact">
                        <input type="hidden" name="contact_id" value="<?= $c['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-danger"
                                data-confirm="¿Eliminar este registro?">✕</button>
                    </form>
                </div>
                <?php endforeach ?>
            </div>
            <?php endif ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/src/Views/layouts/footer.php'; ?>
