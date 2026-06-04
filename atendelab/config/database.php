<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "atendelab";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

$conn->set_charset("utf8");
?>