-- Dados totalmente ficticios. Somente banco descartavel de CI.
INSERT INTO clientes (empresa_id,nome) VALUES (@empresa,'Cliente Demo Ana'),(@empresa,'Cliente Demo Beatriz'),(@empresa,'Cliente Demo Carla');
INSERT INTO servicos (empresa_id,nome,categoria,preco,duracao_minutos) VALUES (@empresa,'Corte feminino','Cabelo',65,45),(@empresa,'Escova','Cabelo',45,30),(@empresa,'Manicure','Unhas',30,40);

INSERT INTO profissionais (empresa_id,nome,funcao) VALUES (@empresa,'Profissional Demo','Cabeleireira');
SET @prof=(SELECT MIN(id) FROM profissionais WHERE empresa_id=@empresa);
SET @c=(SELECT MIN(id) FROM clientes WHERE empresa_id=@empresa);
SET @c2=(SELECT MAX(id) FROM clientes WHERE empresa_id=@empresa);
SET @s=(SELECT MIN(id) FROM servicos WHERE empresa_id=@empresa);
INSERT INTO agendamentos (empresa_id,cliente_id,profissional_id,servico_id,data_agendamento,hora_inicio,hora_fim,status) VALUES (@empresa,@c,@prof,@s,CURRENT_DATE,'09:00','09:45','confirmado'),(@empresa,@c2,@prof,@s,CURRENT_DATE,'14:00','14:45','agendado');
INSERT INTO atendimentos (empresa_id,cliente_id,profissional_id,status,valor_total,valor_pago,forma_pagamento) VALUES (@empresa,@c,@prof,'finalizado',65,65,'pix'),(@empresa,@c2,@prof,'em_atendimento',45,0,NULL);
