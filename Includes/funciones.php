<?php

function debuguear($variable): string{
    echo '<pre>';
    var_dump($variable);
    echo '</pre>';

    exit;
}

//** Escapa / Sanitizar el HTML
function s($html): string{
    $s = htmlspecialchars($html);
    return $s;
}

function esUltimo(string $actual, string $proximo): bool{
    if($actual != $proximo){
        return true;
    }
    return false;
}

//** Funcion que revisa que el usuario esta autenticado*/
function isAuth(){
    if(!isset($_SESSION['login'])){
        header('location: /');
    }
}

//** Funcion que revisa que el usuario es administrador*/
function isAdmin():void{
    if(!isset($_SESSION['admin'])){
        header('location: /');
    }
}