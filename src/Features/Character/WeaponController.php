<?php

namespace App\Features\Character;

use App\Database\Database;
use App\Helpers\Response;
use App\Services\JwtService;

class WeaponController
{
    private function userId(): int
    {
        $token = JwtService::bearerToken();
        $payload = JwtService::verify($token ?? '');
        if (!$payload) Response::json(['error' => 'Unauthorized'], 401);
        return $payload->data->user_id;
    }
    public function index(int $buildId): void
    {
        $pdo = Database::connection();
        $userId = $this->userId();

        $stmt = $pdo->prepare("
            SELECT * FROM character_weapons
            WHERE build_id = ? AND user_id = ?
            ORDER BY priority ASC
        ");
        $stmt->execute([$buildId, $userId]);

        Response::json($stmt->fetchAll(), 200);
    }

    public function store(int $buildId): void
    {
        $pdo = Database::connection();
        $userId = $this->userId();
        $data = json_decode(file_get_contents('php://input'), true);

        $stmt = $pdo->prepare("
            INSERT INTO character_weapons
            (build_id, user_id, name, rarity, weapon_type, priority, note)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $buildId,
            $userId,
            $data['name'],
            $data['rarity'],
            $data['weapon_type'],
            $data['priority'] ?? 1,
            $data['note'] ?? null
        ]);

        Response::json(['message' => 'Weapon added'], 201);
    }

    public function update(int $weaponId): void
    {
        $pdo = Database::connection();
        $userId = $this->userId();
        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data) {
            Response::json(['error' => 'Invalid JSON'], 400);
            return;
        }

        $check = $pdo->prepare("
        SELECT id FROM character_weapons
        WHERE id = :id AND user_id = :user_id
    ");
        $check->execute([
            'id' => $weaponId,
            'user_id' => $userId
        ]);

        if (!$check->fetch()) {
            Response::json(['error' => 'Weapon not found or forbidden'], 403);
            return;
        }

        $stmt = $pdo->prepare("
        UPDATE character_weapons SET
            name        = :name,
            rarity      = :rarity,
            weapon_type = :weapon_type,
            priority    = :priority,
            note        = :note
        WHERE id = :id
    ");

        $stmt->execute([
            'id'          => $weaponId,
            'name'        => $data['name'],
            'rarity'      => $data['rarity'],
            'weapon_type' => $data['weapon_type'],
            'priority'    => $data['priority'],
            'note'        => $data['note'] ?? null
        ]);

        Response::json(['message' => 'Weapon updated successfully'], 200);
    }


    public function delete(int $id): void
    {
        $pdo = Database::connection();
        $userId = $this->userId();

        $stmt = $pdo->prepare("DELETE FROM character_weapons WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $userId]);

        Response::json(['message' => 'Weapon dihapus'], 200);
    }
}
