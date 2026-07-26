<?php

$password = "123456";

$hash = "$2y$10$E8GqirO1UV/zLsM49taJBO.1mqy43U1fL8R3nNeqKIs...";

if(password_verify($password, $hash)){

    echo "Password matches";

}else{

    echo "Password does not match";

}