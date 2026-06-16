create table grimorios_comuns (
    id int auto_increment primary key,
    nome_magia varchar(120) not null,
    efeito_pratico varchar(255) not null,
    local_encontrado varchar(150),
    raridade_livro varchar(30) default 'comum',
    paginas int not null,
    utilidade_combate tinyint(1) default 0

);