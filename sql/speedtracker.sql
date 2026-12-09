create database stack
use stack;

create table sessoes (
    id int auto_increment not null primary key,
    nome varchar(70) not null,
    modalidade varchar(3) not null,
    data date not null
);

create table tentativas (
    id int auto_increment not null primary key,
    sessao_id int not null,
    numero int not null,
    tempo decimal(7,3) not null,
    penalidade varchar(3) not null default 'OK',
    scramble text not null,

    foreign key (sessao_id) references sessoes(id) on update cascade on delete cascade
);