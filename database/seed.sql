USE sistema_escolar;

INSERT INTO local (nome, tipo, capacidade, andar, descricao) VALUES
('Sala 101', 'sala', 30, '1º', 'Sala de aula do ensino fundamental'),
('Sala 102', 'sala', 30, '1º', 'Sala de aula do ensino fundamental'),
('Laboratório de Informática', 'laboratorio', 25, '2º', 'Laboratório com 25 computadores'),
('Biblioteca Central', 'biblioteca', 50, 'Térreo', 'Biblioteca com acervo de 5000 livros'),
('Quadra Poliesportiva', 'quadra', 100, 'Térreo', 'Quadra coberta para esportes'),
('Prédio A', 'predio', 500, NULL, 'Prédio principal da escola');

INSERT INTO escola (nome, cnpj, telefone, email, endereco, cidade, estado, cep, local_id) VALUES
('Escola Estadual João Silva', '12.345.678/0001-90', '(11) 1234-5678', 'contato@escolajoao.edu.br', 'Rua das Flores, 123', 'São Paulo', 'SP', '01234-567', 6),
('Colégio Técnico Santos Dumont', '98.765.432/0001-11', '(21) 9876-5432', 'info@colegiosantos.edu.br', 'Av. Brasil, 456', 'Rio de Janeiro', 'RJ', '20000-000', NULL),
('Instituto Educacional Monteiro Lobato', '11.222.333/0001-44', '(31) 2222-3333', 'secretaria@monteiro.edu.br', 'Praça da Liberdade, 789', 'Belo Horizonte', 'MG', '30000-111', NULL);

INSERT INTO pessoa (nome, cpf, tipo, data_nascimento, telefone, email, endereco, escola_id) VALUES
('Maria Oliveira Santos', '123.456.789-01', 'aluno', '2010-05-15', '(11) 91234-5678', 'maria.santos@email.com', 'Rua A, 100', 1),
('João Pedro Silva', '234.567.890-12', 'aluno', '2011-08-20', '(11) 92345-6789', 'joao.silva@email.com', 'Rua B, 200', 1),
('Ana Paula Costa', '345.678.901-23', 'professor', '1985-03-10', '(11) 93456-7890', 'ana.costa@email.com', 'Rua C, 300', 1),
('Carlos Eduardo Lima', '456.789.012-34', 'professor', '1980-11-25', '(21) 94567-8901', 'carlos.lima@email.com', 'Rua D, 400', 2),
('Fernanda Souza', '567.890.123-45', 'funcionario', '1990-07-30', '(31) 95678-9012', 'fernanda.souza@email.com', 'Rua E, 500', 3),
('Roberto Alves', '678.901.234-56', 'responsavel', '1975-12-05', '(11) 96789-0123', 'roberto.alves@email.com', 'Rua F, 600', 1);

INSERT INTO financeiro (descricao, tipo, categoria, valor, data_transacao, pessoa_id, escola_id, forma_pagamento, status) VALUES
('Mensalidade Janeiro 2025', 'receita', 'mensalidade', 850.00, '2025-01-10', 1, 1, 'pix', 'pago'),
('Mensalidade Janeiro 2025', 'receita', 'mensalidade', 850.00, '2025-01-15', 2, 1, 'boleto', 'pago'),
('Salário Professor - Janeiro', 'despesa', 'salario', 3500.00, '2025-01-05', 3, 1, 'transferencia', 'pago'),
('Compra de Material Didático', 'despesa', 'material', 1200.00, '2025-01-20', NULL, 1, 'cartao_credito', 'pago'),
('Mensalidade Fevereiro 2025', 'receita', 'mensalidade', 850.00, '2025-02-10', 1, 1, 'pix', 'pendente'),
('Manutenção Laboratório', 'despesa', 'manutencao', 2500.00, '2025-01-25', NULL, 1, 'transferencia', 'pago'),
('Taxa de Matrícula', 'receita', 'matricula', 500.00, '2025-01-05', 2, 1, 'dinheiro', 'pago'),
('Conta de Energia', 'despesa', 'utilidades', 1800.00, '2025-01-30', NULL, 2, 'boleto', 'pago');
