<?php 
include './config.php';
echo '<h1>Sala Cadastro</h1>';

$nomeSala           = $_POST['txtNomeSala'];
$qntdSuporteAlunos  = $_POST['txtQntdSuporteAlunos'];
$tipoSala           = $_POST['tipo-sala'];

$script = "INSERT INTO tb_sala (identificacao, quant_suporte_alunos, tipo_sala)
            VAlUES (:identificacao, :quant_suporte_alunos, :tipo_sala)";

$resultado = $conn->prepare($script)->execute(params: [
    ":identificacao" => $nomeSala,
    ":quant_suporte_alunos" => $qntdSuporteAlunos,
    ":tipo_sala" => $tipoSala
]);
if($resultado == true) {
    $ultimoId = $conn->lastInsertId();
    header("location:./cad-sala.php?lastId=($ultimoId)");

}