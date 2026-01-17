<?php

namespace App\Features\Character;

final class BuildRoutes
{
    public static function handle(string $path, string $method): bool
    {
        /* ================= BUILDS ================= */

        // GET & POST builds by character
        if (preg_match('#^/characters/([^/]+)/builds$#', $path, $m)) {
            if ($method === 'GET') {
                (new BuildController())->index($m[1]);
                return true;
            }

            if ($method === 'POST') {
                (new BuildController())->store($m[1]);
                return true;
            }
        }

        // PUT & DELETE build
        if (preg_match('#^/builds/(\d+)$#', $path, $m)) {
            if ($method === 'PUT') {
                (new BuildController())->update((int)$m[1]);
                return true;
            }

            if ($method === 'DELETE') {
                (new BuildController())->delete((int)$m[1]);
                return true;
            }
        }

        /* ================= WEAPONS ================= */

        // GET & POST weapons
        if (preg_match('#^/builds/(\d+)/weapons$#', $path, $m)) {
            if ($method === 'GET') {
                (new WeaponController())->index((int)$m[1]);
                return true;
            }

            if ($method === 'POST') {
                (new WeaponController())->store((int)$m[1]);
                return true;
            }
        }

        // PUT & DELETE weapon
        if (preg_match('#^/weapons/(\d+)$#', $path, $m)) {
            if ($method === 'PUT') {
                (new WeaponController())->update((int)$m[1]);
                return true;
            }

            if ($method === 'DELETE') {
                (new WeaponController())->delete((int)$m[1]);
                return true;
            }
        }

        /* ================= ARTIFACTS ================= */

        // GET & POST artifacts
        if (preg_match('#^/builds/(\d+)/artifacts$#', $path, $m)) {
            if ($method === 'GET') {
                (new ArtifactController())->index((int)$m[1]);
                return true;
            }

            if ($method === 'POST') {
                (new ArtifactController())->store((int)$m[1]);
                return true;
            }
        }

        // PUT & DELETE artifact
        if (preg_match('#^/artifacts/(\d+)$#', $path, $m)) {
            if ($method === 'PUT') {
                (new ArtifactController())->update((int)$m[1]);
                return true;
            }

            if ($method === 'DELETE') {
                (new ArtifactController())->delete((int)$m[1]);
                return true;
            }
        }

        return false;
    }
}

/*
// BUILDS
GET    /characters/{slug}/builds
POST   /characters/{slug}/builds
PUT    /builds/{id}
DELETE /builds/{id}

// WEAPONS
GET    /builds/{id}/weapons
POST   /builds/{id}/weapons
PUT    /weapons/{id}
DELETE /weapons/{id}

// ARTIFACTS
GET    /builds/{id}/artifacts
POST   /builds/{id}/artifacts
PUT    /artifacts/{id}
DELETE /artifacts/{id}
*/