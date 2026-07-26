<?php

namespace App\Middleware;

class RoleMiddleware
{

    public function checkRole($user, $allowedRoles)
    {

        $roleId = $user->data->role_id;


        if (!in_array($roleId, $allowedRoles)) {

            http_response_code(403);

          
        }


        return true;
    }

}