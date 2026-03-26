<?php

require_once __DIR__ . '/../../config/database.php';

class Client {

    public static function all(string $search = '', string $status = ''): array {
        $db = getDB();
        $sql = "SELECT * FROM clients WHERE 1=1";
        $params = [];

        if ($search) {
            $sql .= " AND (name LIKE :s OR email LIKE :s OR company LIKE :s)";
            $params[':s'] = "%$search%";
        }
        if ($status) {
            $sql .= " AND status = :status";
            $params[':status'] = $status;
        }

        $sql .= " ORDER BY created_at DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array {
        $stmt = getDB()->prepare("SELECT * FROM clients WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $data): int {
        $db = getDB();
        $stmt = $db->prepare(
            "INSERT INTO clients (name, email, phone, company, status, notes)
             VALUES (:name, :email, :phone, :company, :status, :notes)"
        );
        $stmt->execute([
            ':name'    => $data['name'],
            ':email'   => $data['email'],
            ':phone'   => $data['phone']   ?? '',
            ':company' => $data['company'] ?? '',
            ':status'  => $data['status']  ?? 'lead',
            ':notes'   => $data['notes']   ?? '',
        ]);
        return (int) $db->lastInsertId();
    }

    public static function update(int $id, array $data): void {
        $stmt = getDB()->prepare(
            "UPDATE clients SET name=:name, email=:email, phone=:phone,
             company=:company, status=:status, notes=:notes WHERE id=:id"
        );
        $stmt->execute([
            ':name'    => $data['name'],
            ':email'   => $data['email'],
            ':phone'   => $data['phone']   ?? '',
            ':company' => $data['company'] ?? '',
            ':status'  => $data['status']  ?? 'lead',
            ':notes'   => $data['notes']   ?? '',
            ':id'      => $id,
        ]);
    }

    public static function delete(int $id): void {
        $stmt = getDB()->prepare("DELETE FROM clients WHERE id = ?");
        $stmt->execute([$id]);
    }

    public static function stats(): array {
        $db = getDB();
        $totals = $db->query(
            "SELECT status, COUNT(*) as total FROM clients GROUP BY status"
        )->fetchAll();

        $result = ['lead' => 0, 'active' => 0, 'inactive' => 0, 'total' => 0];
        foreach ($totals as $row) {
            $result[$row['status']] = (int)$row['total'];
            $result['total'] += (int)$row['total'];
        }
        return $result;
    }
}
