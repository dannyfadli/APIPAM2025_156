<?php

namespace App\Features\Character;

use App\Database\Database;
use App\Helpers\Response;
use App\Services\JwtService;

class ArtifactController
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
            SELECT * FROM character_artifacts
            WHERE build_id = ? AND user_id = ?
        ");
        $stmt->execute([$buildId, $userId]);

        Response::json($stmt->fetchAll(), 200);
    }

    public function store(int $buildId): void
    {
        $pdo = Database::connection();
        $userId = $this->userId();

        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data) {
            Response::json(['error' => 'Invalid JSON'], 400);
            return;
        }

        $required = ['set_name', 'pieces', 'sands_main', 'goblet_main', 'circlet_main'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                Response::json(['error' => "$field is required"], 422);
                return;
            }
        }

        $stmt = $pdo->prepare("
        INSERT INTO character_artifacts
        (build_id, user_id, set_name, pieces, sands_main, goblet_main, circlet_main, note)
        VALUES
        (:build_id, :user_id, :set_name, :pieces, :sands_main, :goblet_main, :circlet_main, :note)
    ");

        $stmt->execute([
            'build_id'      => $buildId,
            'user_id'       => $userId,
            'set_name'      => $data['set_name'],
            'pieces'        => $data['pieces'],
            'sands_main'    => $data['sands_main'],
            'goblet_main'   => $data['goblet_main'],
            'circlet_main'  => $data['circlet_main'],
            'note'          => $data['note'] ?? null
        ]);

        Response::json([
            'message' => 'Artifact added successfully',
            'id' => $pdo->lastInsertId()
        ], 201);
    }

    public function update(int $artifactId): void
    {
        $pdo = Database::connection();
        $userId = $this->userId();
        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data) {
            Response::json(['error' => 'Invalid JSON'], 400);
            return;
        }

        $check = $pdo->prepare("
        SELECT id FROM character_artifacts
        WHERE id = :id AND user_id = :user_id
    ");
        $check->execute([
            'id' => $artifactId,
            'user_id' => $userId
        ]);

        if (!$check->fetch()) {
            Response::json(['error' => 'Artifact not found or forbidden'], 403);
            return;
        }

        $stmt = $pdo->prepare("
        UPDATE character_artifacts SET
            set_name     = :set_name,
            pieces       = :pieces,
            sands_main   = :sands_main,
            goblet_main  = :goblet_main,
            circlet_main = :circlet_main,
            note         = :note
        WHERE id = :id
    ");

        $stmt->execute([
            'id'            => $artifactId,
            'set_name'      => $data['set_name'],
            'pieces'        => $data['pieces'],
            'sands_main'    => $data['sands_main'],
            'goblet_main'   => $data['goblet_main'],
            'circlet_main'  => $data['circlet_main'],
            'note'          => $data['note'] ?? null
        ]);

        Response::json(['message' => 'Artifact updated successfully'], 200);
    }

    public function delete(int $id): void
    {
        $pdo = Database::connection();
        $userId = $this->userId();

        $stmt = $pdo->prepare("DELETE FROM character_artifacts WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $userId]);

        Response::json(['message' => 'Artifact dihapus'], 200);
    }
}
