<?php
$host  = 'localhost';
$usuario = 'root';
$senha   = 'Lu1701#hen';
$banco   = 'codigo';
 
$conn = new mysqli($host, $usuario, $senha, $banco);
 
if ($conn->connect_error) {
    die('Erro na conexão com o banco de dados: ' . $conn->connect_error);
}
 
$conn->set_charset('utf8mb4');
 