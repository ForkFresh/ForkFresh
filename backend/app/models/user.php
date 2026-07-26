<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class User
{

    private $db;


    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }


    // Create a new user
    public function createUser(
        $role_id,
        $first_name,
        $last_name,
        $email,
        $phone,
        $password
    ){

        $query = "
        INSERT INTO users
        (
            role_id,
            first_name,
            last_name,
            email,
            phone,
            password
        )

        VALUES
        (
            :role_id,
            :first_name,
            :last_name,
            :email,
            :phone,
            :password
        )
        ";


        $statement = $this->db->prepare($query);


        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );


        $statement->bindParam(
            ":role_id",
            $role_id
        );

        $statement->bindParam(
            ":first_name",
            $first_name
        );

        $statement->bindParam(
            ":last_name",
            $last_name
        );

        $statement->bindParam(
            ":email",
            $email
        );

        $statement->bindParam(
            ":phone",
            $phone
        );

        $statement->bindParam(
            ":password",
            $hashedPassword
        );


        return $statement->execute();

    }


    // Find user by email
    public function findByEmail($email)
    {

        $query = "
        SELECT *
        FROM users
        WHERE email = :email
        ";


        $statement = $this->db->prepare($query);

        $statement->bindParam(
            ":email",
            $email
        );


        $statement->execute();


        return $statement->fetch(PDO::FETCH_ASSOC);

    }

    // Verify user login
public function login($email)
{
    $query = "SELECT * FROM users WHERE email = :email LIMIT 1";

    $statement = $this->db->prepare($query);

    $statement->bindParam(":email", $email);

    $statement->execute();

    return $statement->fetch(PDO::FETCH_ASSOC);
}
}