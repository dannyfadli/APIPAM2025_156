<?php

namespace App\Features\Character;

use App\Database\Database;
use App\Helpers\Response;
use App\Services\JwtService;

class BuildController
{
    private function userId(): int
    {
        $token = JwtService::bearerToken();
        $payload = JwtService::verify($token ?? '');
        if (!$payload) Response::json(['error' => 'Unauthorized'], 401);
        return $payload->data->user_id;
    }

    public function index(string $slug): void
    {
        $pdo = Database::connection();
        $userId = $this->userId();

        $stmt = $pdo->prepare("
            SELECT b.*, u.email AS created_by
            FROM characters c
            JOIN character_builds b ON b.character_id = c.id
            JOIN users u ON u.id = b.user_id
            WHERE c.slug = ? AND b.user_id = ?
            ORDER BY b.created_at DESC
        ");
        $stmt->execute([$slug, $userId]);

        Response::json($stmt->fetchAll(), 200);
    }

    public function store(string $slug): void
    {
        $pdo = Database::connection();
        $userId = $this->userId();
        $data = json_decode(file_get_contents('php://input'), true);

        $stmt = $pdo->prepare("SELECT id FROM characters WHERE slug = ?");
        $stmt->execute([$slug]);
        $char = $stmt->fetch();

        if (!$char) Response::json(['error' => 'Character not found'], 404);

        $stmt = $pdo->prepare("
            INSERT INTO character_builds
            (character_id, user_id, title, description, playstyle, is_meta)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $char['id'],
            $userId,
            $data['title'],
            $data['description'] ?? null,
            $data['playstyle'] ?? null,
            $data['is_meta'] ?? 0
        ]);

        Response::json(['message' => 'Build created'], 201);
    }

    public function update(int $id): void
    {
        $pdo = Database::connection();
        $userId = $this->userId();
        $data = json_decode(file_get_contents('php://input'), true);

        $stmt = $pdo->prepare("
            UPDATE character_builds
            SET title=?, description=?, playstyle=?, is_meta=?
            WHERE id=? AND user_id=?
        ");

        $stmt->execute([
            $data['title'],
            $data['description'],
            $data['playstyle'],
            $data['is_meta'],
            $id,
            $userId
        ]);

        Response::json(['message' => 'Build updated'], 200);
    }

    public function delete(int $id): void
    {
        $pdo = Database::connection();
        $userId = $this->userId();

        $stmt = $pdo->prepare("
            DELETE FROM character_builds
            WHERE id = ? AND user_id = ?
        ");
        $stmt->execute([$id, $userId]);

        Response::json(['message' => 'Build deleted'], 200);
    }
}
