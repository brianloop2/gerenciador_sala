<?php 
$_ENV = parse_ini_file(".env");

$dsn = "mysql:dbname={$_ENV['BANCO']};host={$_ENV['HOST']}";
$usuario = 'root';
$senha = '';


//para a parte de deletar salas (sala-deletar.php)
// const RESERVA_DESATIVADO = 1;
// const RESERVA_ATIVADA = 0;

$conn = new PDO($dsn, $usuario, $senha);



