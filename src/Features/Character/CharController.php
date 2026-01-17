<?php

namespace App\Features\Character;

use App\Database\Database;
use App\Helpers\Response;

class CharController
{
    private string $apiBase = 'https://genshin.jmp.blue';

    /**
     * POST /characters/sync
     * Ambil semua karakter dari API lalu simpan ke DB
     */
    private function slugify(string $text): string
    {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9]+/', '-', $text);
        return trim($text, '-');
    }
    public function sync(): void
    {
        set_time_limit(0);
        $pdo = Database::connection();

        $list = json_decode(
            file_get_contents($this->apiBase . '/characters'),
            true
        );

        if (!is_array($list)) {
            Response::json(['error' => 'Gagal mengambil list karakter'], 500);
        }

        foreach ($list as $apiName) {

            $encoded = rawurlencode($apiName);

            $json = @file_get_contents(
                $this->apiBase . '/characters/' . $encoded
            );

            if ($json === false) {
                continue;
            }

            $detail = json_decode($json, true);

            if (empty($detail['name'])) {
                continue;
            }

            $name = $detail['name'];
            $slug = $this->slugify($name);

            $stmt = $pdo->prepare("
            INSERT INTO characters
            (name, slug, vision, weapon, nation, rarity, description, icon_url)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
                name = VALUES(name),
                vision = VALUES(vision),
                weapon = VALUES(weapon),
                nation = VALUES(nation),
                rarity = VALUES(rarity),
                description = VALUES(description),
                icon_url = VALUES(icon_url)
        ");

            $stmt->execute([
                $name,
                $slug,
                $detail['vision'] ?? null,
                $detail['weapon'] ?? null,
                $detail['nation'] ?? null,
                $detail['rarity'] ?? null,
                $detail['description'] ?? null,
                $this->apiBase . "/characters/{$encoded}/icon"
            ]);
        }

        Response::json(['message' => 'Sync karakter berhasil'], 200);
    }

    /**
     * GET /characters
     */
    public function index(): void
    {
        $pdo = Database::connection();
        $stmt = $pdo->query("SELECT * FROM characters ORDER BY name ASC");
        Response::json($stmt->fetchAll(), 200);
    }

    /**
     * GET /characters/{name}
     */
    public function show(string $slug): void
    {
        $pdo = Database::connection();

        $stmt = $pdo->prepare("SELECT * FROM characters WHERE slug = ?");
        $stmt->execute([$slug]);
        $char = $stmt->fetch();

        if ($char) {
            Response::json($char, 200);
        }

        Response::json(['error' => 'Karakter tidak ditemukan'], 404);
    }
}
