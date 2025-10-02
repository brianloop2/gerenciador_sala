<?php
require './config.php';     //chamada do meu banco

echo '<h1>RESERVA-DELETE.PHP</h1>';

const RESERVA_DESATIVADO = 1;
const RESERVA_ATIVADA = 0;

$id = $_GET['id_deletar'];     //acha no arquivo: index.php '<a>'
var_dump($id);

$script = 'UPDATE tb_reserva_sala SET deletado = :deletado WHERE id = :id';

$resultado = $conn->prepare($script)->execute([
    ':deletado' => RESERVA_ATIVADA,
    ':id' => $id
]);
header('location:./index.php');    //é o que aparece na barra de pesquisa e tambem me manda na pagina escrita

