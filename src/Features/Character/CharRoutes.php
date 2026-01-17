<?php

namespace App\Features\Character;

final class CharRoutes
{
    public static function handle(string $path, string $method): bool
    {
        // POST /characters/sync
        if ($path === '/characters/sync' && $method === 'POST') {
            (new CharController())->sync();
            return true;
        }

        // GET /characters
        if ($path === '/characters' && $method === 'GET') {
            (new CharController())->index();
            return true;
        }

        // GET /characters/{name}
        if (preg_match('#^/characters/([^/]+)$#', $path, $m) && $method === 'GET') {
            (new CharController())->show($m[1]);
            return true;
        }

        return false;
    }
}
