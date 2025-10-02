<?php
include './template/header.php';
include './template/modal-cadastro-sala.php';
require './config.php';
include './template/modal-editar-sala.php';
// include './sala-.php'

// $script = 'SELECT * FROM tb_sala';
$scriptListar = "SELECT * FROM tb_sala WHERE status = 0";
// $resultadoPesquisa = $conn->query($script)->fetchAll();
$resultadoLista = $conn->query($scriptListar)->fetchAll();
// var_dump($resultadoPesquisa);
?>
<section class="container mt-5">
    <table class="table table-striped table-hover text center">
        <div class="text-end">
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalSala">
                <i class="bi bi-plus-circle"></i>Sala
            </button>
        </div>
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Sala</th>
                <th scope="col">Ações</th>
            </tr>
        </thead>
        <tbody>
            <!--  foreach ($resultadoPesquisa as $linha) {  -->
            <?php foreach ($resultadoLista as $linha) { ?>
            
                <tr>
                    <th scope="row"><?= $linha['id'] ?></th>
                    <td><?= $linha['identificacao'] ?></td>
                    <td>
                        <a href="./sala-editar.php?id_editar=<?= $linha['id'] ?>" class="btn btn-warning">
                        <i class="bi bi-pencil-square"></i>
                        </a>
                        <a href="./sala-deletar.php?id_deletar=<?= $linha['id'] ?>" class="btn btn-danger">
                                <i class="bi bi-trash3-fill"></i>
                        </a>
                        <button
                            type="button"
                            class="btn btn-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#exampleModal"
                            data-bs-info1="salinhatop"
                            data-bs-info2="90"
                            data-bs-info3="lablab">
                            Clica pra tu ve
                        </button>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
    </table>
</section>