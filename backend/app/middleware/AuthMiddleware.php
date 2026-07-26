<?php

namespace App\Middleware;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthMiddleware
{
    private $secretKey;

    public function __construct()
    {
        $this->secretKey = $_ENV['JWT_SECRET'];
    }

    public function authenticate()
    {
        $headers = getallheaders();

        if (!isset($headers['Authorization'])) {

            http_response_code(401);

            echo json_encode([
                "status" => false,
                "message" => "Authorization token missing"
            ]);

            exit;
        }


        $token = str_replace(
            "Bearer ",
            "",
            $headers['Authorization']
        );

 

        try {

            $decoded = JWT::decode(
                $token,
                new Key($this->secretKey, 'HS256')
            );


            return $decoded;


        } catch (\Exception $e) {

            http_response_code(401);

            echo json_encode([
                "status" => false,
                "message" => "Invalid or expired token"
            ]);

            exit;
        }
    }
}