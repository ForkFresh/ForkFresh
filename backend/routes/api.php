<?php

use App\Controllers\AuthController;
use App\Middleware\AuthMiddleware;
use App\Middleware\RoleMiddleware;

header('Content-Type: application/json');


$authController = new AuthController();


$requestMethod = $_SERVER['REQUEST_METHOD'];

$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);


// Remove "/index.php" if it exists
$requestUri = str_replace('/index.php', '', $requestUri);



switch (true) {


    /*
    |--------------------------------------------------------------------------
    | REGISTER
    |--------------------------------------------------------------------------
    */

    case $requestMethod === 'POST' && $requestUri === '/register':

        $data = json_decode(file_get_contents("php://input"), true);

        echo json_encode(
            $authController->register($data)
        );

        break;



    /*
    |--------------------------------------------------------------------------
    | LOGIN
    |--------------------------------------------------------------------------
    */

    case $requestMethod === 'POST' && $requestUri === '/login':

        $data = json_decode(file_get_contents("php://input"), true);

        echo json_encode(
            $authController->login($data)
        );

        break;



    /*
    |--------------------------------------------------------------------------
    | PROTECTED PROFILE ROUTE
    |--------------------------------------------------------------------------
    */

    case $requestMethod === 'GET' && $requestUri === '/profile':

        $auth = new AuthMiddleware();


        $user = $auth->authenticate();


        echo json_encode([

            "status" => true,

            "message" => "Protected route accessed",

            "user" => $user

        ]);

        break;



    /*
    |--------------------------------------------------------------------------
    | ADMIN ONLY ROUTE
    |--------------------------------------------------------------------------
    */

    case $requestMethod === 'GET' && $requestUri === '/admin':


        $auth = new AuthMiddleware();


        $user = $auth->authenticate();



        $role = new RoleMiddleware();



        // Role ID 1 = Admin

        $role->checkRole($user, [1]);



        echo json_encode([

            "status" => true,

            "message" => "Welcome Admin"

        ]);


        break;



    /*
    |--------------------------------------------------------------------------
    | DEFAULT
    |--------------------------------------------------------------------------
    */

    default:


        http_response_code(404);


        echo json_encode([

            "status" => false,

            "message" => "Route not found"

        ]);

        break;

}