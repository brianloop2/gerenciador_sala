# Perguntas de desenvolvimento:

- objetivo:
    - sistema de gerenciamento de salas
- o que não era para ter
    - cores azul e preto
- cores, estilos e estetica
    - referencia
    - como seja exibido
- quais funções deveria ter?
    - poder cadastrar salas
    - editar salas
    - desativar salas
    - cadastrar professores
    - agendar uso de sala
    - visualizar estado das salas
    - cadastrar turmas

- qual tecnologia:
    - bootstrap
    - mysql
    - html/css/js
    - php

***
- qual o fluxo do sistema:
    - 1º pagina -> index.php
        - visualizar salas (demonstrar salas disponiveis para reserva ou as já reservadas)
        - no header devera ter botões de acesso (reservar salas, cad. docentes, cad. salas, cad. turmas) 
        - reservar sala.
        - cad. docentes:
            - nome
            - area do docente
            - RA docente
        - cad. salas
            - nº sala
            - qnts suporte de alunos
            - tipo sala
            - situação
        - cad. turmas
            - qnts alunos
            - tipo da turma
            - identificação da turma
            - horario da turma



#### Comandos para serem usados no terminal
```git
git add .
git commit -m "conmit innit"
git push
```
##### O que é .env?
Serve para que colocarmos alguns arquivos do projeto ali para não serem exibidos na hora de fazer um comit para github.
##### O que é .gitignore?
A principal função dele é dizer ao Git quais arquivos e pastas você quer que ele ignore.

##### O que é arquivo config.php?
pasta que usamos para realizar a inicialização da conexção do nosso banco de dados.




##### 02/09/2025

-logros do dia:
    -Realizamos a função de deletar do nosso gerenciador
    -Modificamos o banco de dados adicionando uma nova coluna na tabela 'tb_reserva_sala'






