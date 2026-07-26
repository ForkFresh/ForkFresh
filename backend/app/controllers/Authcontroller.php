<?php

namespace App\Controllers;

use App\Models\User;
use App\Services\JwtService;

class AuthController
{

    private $user;
    private $jwtService;


    public function __construct()
    {
        $this->user = new User();
        $this->jwtService = new JwtService();
    }



    // =========================
    // USER REGISTRATION
    // =========================

    public function register($data)
    {

        // Collect data

        $role_id = $data['role_id'];

        $first_name = $data['first_name'];

        $last_name = $data['last_name'];

        $email = $data['email'];

        $phone = $data['phone'];

        $password = $data['password'];



        // Check existing email

        $existingUser = $this->user->findByEmail($email);


        if($existingUser){

            return [

                "status" => false,

                "message" => "Email already registered"

            ];

        }

        // Create user

        $created = $this->user->createUser(

            $role_id,

            $first_name,

            $last_name,

            $email,

            $phone,

            $password

        );


        if($created){

            return [

                "status" => true,

                "message" => "Registration successful"

            ];

        }



        return [

            "status" => false,

            "message" => "Registration failed"

        ];

    }




    // =========================
    // USER LOGIN
    // =========================

    public function login($data)
    {

        // Get login data

        $email = $data['email'] ?? '';

        $password = $data['password'] ?? '';



        // Find user

        $user = $this->user->login($email);


        // User does not exist

        if(!$user){

            return [

                "status" => false,

                "message" => "Invalid email or password"

            ];

        }




        // Check password

        if(!password_verify($password, $user['password'])){


            return [

                "status" => false,

                "message" => "Password verification failed",

                "debug_password_entered" => $password,

                "debug_hash_from_database" => $user['password']

            ];

        }


        // Check account status

        if($user['status'] !== 'active'){

            return [

                "status" => false,

                "message" => "Your account is inactive"

            ];

        }




        // Check email verification

        if((int)$user['is_verified'] !== 1){

            return [

                "status" => false,

                "message" => "Please verify your email first"

            ];

        }




        // Generate JWT token

        $token = $this->jwtService->generateToken($user);



        return [

            "status" => true,

            "message" => "Login successful",

            "token" => $token,

            "user" => [

                "user_id" => $user['user_id'],

                "role_id" => $user['role_id'],

                "first_name" => $user['first_name'],

                "last_name" => $user['last_name'],

                "email" => $user['email']

            ]

        ];

    }


}