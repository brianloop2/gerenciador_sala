<div class="modal fade" id="modalSala" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel">Modal Cadastro sala</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <form action="./sala-cadastro.php" method="POST" id="form-sala-cadastro">
                    <div class="campo-sala d-flex gap-2 mt-2">
                        <label style="width: 20%;" for="identificacao" class="fw-semibold my-auto">Identificação:</label>
                        <!-- <input type="text" class="from-control" placeholder="informe o nome da sala" name="txtNomeSala"> -->
                        <input type="text" class="form-control" placeholder="Informe o nome da sala" name="txtNomeSala" id="identificacao">

                    </div>
                    <div class="campo-sala d-flex gap-2 mt-2">
                        <label style="width: 20%;" for="qntd-aluno" class="fw-semibold my-auto">Quant. de alunos:</label>
                        <input type="number" class="form-control" placeholder="Qual a quantidade de aluno suportados" name="txtQntdSuporteAlunos" id="qntd-aluno">
                    </div>

                    <div class="campo-docente d-flex gap-2 mt-2">
                        <label style="width: 20%;" for="drop-docente" class="fw-semibold my-auto">Docente:</label>
                        <select id="tipo-sala" name="tipo-sala" class="form-select">
                            <option selected>Selecione o tipo de sala</option>
                            <option value="">Convencional</option>
                            <option value="">Laboratorio</option>
                            <option value="">Laboratorio de harware</option>
                            <option value="">Laboratorio de enfermagem</option>
                            <option value="">Atelie de Moda</option>
                            <option value="">Atelie de Desing</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Fechar
                </button>
                <button type="submit" class="btn btn-primary" form="form-sala-cadastro">
                    Reservar
                </button>
            </div>
        </div>
    </div>
</div>
<!-- aqui editar -->
 