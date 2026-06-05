<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST"){
$usuario = $_POST['usuario'];
$clave = $_POST['clave'];
    if($usuario == "admin" && $clave == "1234"){
        echo "Acceso permitido";
    }else{
        echo "Acceso denegado";
    }
}