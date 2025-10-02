<?php

require './config.php';

echo '<h1>delet sala</h1>';


$id = $_GET['id_deletar'];
// var_dump($id);

const SALAATIVADO = 0;
const SALADESATIVADA = 1;

$script = "UPDATE tb_sala SET status = :status WHERE id = :id";

$resultadoDeletar = $conn->prepare($script)->execute([
    ':status' => SALADESATIVADA,
    ':id' => $id
]);









header('location:./cad-sala.php');    //é o que aparece na barra de pesquisa e tambem me manda na pagina escrita


