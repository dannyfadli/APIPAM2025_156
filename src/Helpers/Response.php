<?php

namespace App\Helpers;

final class Response
{
    public static function json($data, $code): never
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }
}