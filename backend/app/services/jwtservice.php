<?php

namespace App\Services;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtService
{
    private $secretKey;

    public function __construct()
    {
        $this->secretKey = $_ENV['JWT_SECRET'];
    }

    // Generate JWT Token
    public function generateToken($user)
    {
        $payload = [
            "iss" => "ForkFresh",
            "aud" => "ForkFresh Users",
            "iat" => time(),
            "exp" => time() + (60 * 60 * 24), // 24 hours

            "data" => [
                "user_id" => $user['user_id'],
                "role_id" => $user['role_id'],
                "email" => $user['email']
            ]
        ];

        return JWT::encode($payload, $this->secretKey, 'HS256');
    }

    // Verify JWT Token
    public function verifyToken($token)
    {
        return JWT::decode(
            $token,
            new Key($this->secretKey, 'HS256')
        );
    }
}