-- Dados totalmente ficticios. Somente banco descartavel de CI.
INSERT INTO clientes (empresa_id,nome) VALUES (@empresa,'Cliente Demo Ana'),(@empresa,'Cliente Demo Beatriz'),(@empresa,'Cliente Demo Carla');
INSERT INTO servicos (empresa_id,nome,categoria,preco,duracao_minutos) VALUES (@empresa,'Corte feminino','Cabelo',65,45),(@empresa,'Escova','Cabelo',45,30),(@empresa,'Manicure','Unhas',30,40);
