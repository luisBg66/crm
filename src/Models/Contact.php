<?php

require_once __DIR__ . '/../../config/database.php';

class Contact {

    public static function byClient(int $clientId): array {
        $stmt = getDB()->prepare(
            "SELECT * FROM contacts WHERE client_id = ? ORDER BY created_at DESC"
        );
        $stmt->execute([$clientId]);
        return $stmt->fetchAll();
    }

    public static function recent(int $limit = 5): array {
        $stmt = getDB()->prepare(
            "SELECT c.*, cl.name AS client_name
             FROM contacts c
             JOIN clients cl ON cl.id = c.client_id
             ORDER BY c.created_at DESC
             LIMIT ?"
        );
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public static function create(array $data): void {
        $stmt = getDB()->prepare(
            "INSERT INTO contacts (client_id, type, summary)
             VALUES (:client_id, :type, :summary)"
        );
        $stmt->execute([
            ':client_id' => $data['client_id'],
            ':type'      => $data['type']    ?? 'note',
            ':summary'   => $data['summary'],
        ]);
    }

    public static function delete(int $id): void {
        $stmt = getDB()->prepare("DELETE FROM contacts WHERE id = ?");
        $stmt->execute([$id]);
    }
}
