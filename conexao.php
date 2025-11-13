<?php
$host = '127.0.0.1';
$usuario = 'root';
$senha = ''; // senha padrão XAMPP é vazia
$banco = 'projeto_banco';

$conn = new mysqli($host, $usuario, $senha, $banco);
if ($conn->connect_error) {
    die('Falha na conexão: ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');
?>
