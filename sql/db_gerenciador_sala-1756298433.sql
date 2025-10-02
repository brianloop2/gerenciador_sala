CREATE TABLE IF NOT EXISTS `tb_reserva_sala` (
	`id` int AUTO_INCREMENT NOT NULL UNIQUE,
	`sala_id` int,
	`turma_id` varchar(50) NOT NULL,
	`docente_id` varchar(100) NOT NULL,
	PRIMARY KEY (`id`)
);

CREATE TABLE IF NOT EXISTS `tb_sala` (
	`id` int AUTO_INCREMENT NOT NULL UNIQUE,
	`indentificacao` varchar(20),
	`quant_suporte_alunos` int NOT NULL,
	`tipo_sala` int NOT NULL,
	`status` boolean DEFAULT '0',
	PRIMARY KEY (`id`)
);

CREATE TABLE IF NOT EXISTS `tb_docente` (
	`id` int AUTO_INCREMENT NOT NULL UNIQUE,
	`nome` varchar(100),
	`area` varchar(50) NOT NULL,
	`ra_docente` int,
	PRIMARY KEY (`id`)
);

CREATE TABLE IF NOT EXISTS `tb_turma` (
	`id` int AUTO_INCREMENT NOT NULL UNIQUE,
	`nome` varchar(100) NOT NULL,
	`sigla` varchar(8) NOT NULL,
	`periodo` varchar(100) NOT NULL,
	`quant_alunos` int,
	PRIMARY KEY (`id`)
);

ALTER TABLE `tb_reserva_sala` ADD CONSTRAINT `tb_reserva_sala_fk1` FOREIGN KEY (`sala_id`) REFERENCES `tb_sala`(`id`);

ALTER TABLE `tb_reserva_sala` ADD CONSTRAINT `tb_reserva_sala_fk2` FOREIGN KEY (`turma_id`) REFERENCES `tb_turma`(`id`);

ALTER TABLE `tb_reserva_sala` ADD CONSTRAINT `tb_reserva_sala_fk3` FOREIGN KEY (`docente_id`) REFERENCES `tb_docente`(`id`);





ALTER TABLE 'tb_reserva_sala'
ADD COLUMN 'deletado' BOOLEAN NOT NULL COMMENT '0 = NÃO , 1 = SIM' DEFAULT '0'
