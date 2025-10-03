SELECT 
    'Locais' as Tabela, COUNT(*) as Total FROM local
UNION ALL
SELECT 'Escolas', COUNT(*) FROM escola
UNION ALL
SELECT 'Pessoas', COUNT(*) FROM pessoa
UNION ALL
SELECT 'Transações', COUNT(*) FROM financeiro;

SELECT 
    tipo,
    COUNT(*) as total,
    CONCAT(ROUND(COUNT(*) * 100.0 / (SELECT COUNT(*) FROM pessoa), 2), '%') as percentual
FROM pessoa
WHERE ativo = 1
GROUP BY tipo
ORDER BY total DESC;

SELECT 
    estado,
    COUNT(*) as total_escolas
FROM escola
WHERE ativo = 1
GROUP BY estado
ORDER BY total_escolas DESC;

SELECT 
    SUM(CASE WHEN tipo = 'receita' AND status = 'pago' THEN valor ELSE 0 END) as total_receitas,
    SUM(CASE WHEN tipo = 'despesa' AND status = 'pago' THEN valor ELSE 0 END) as total_despesas,
    SUM(CASE WHEN tipo = 'receita' AND status = 'pago' THEN valor ELSE 0 END) -
    SUM(CASE WHEN tipo = 'despesa' AND status = 'pago' THEN valor ELSE 0 END) as saldo
FROM financeiro;

SELECT 
    categoria,
    COUNT(*) as quantidade,
    SUM(valor) as total,
    AVG(valor) as media
FROM financeiro
WHERE tipo = 'receita' AND status = 'pago'
GROUP BY categoria
ORDER BY total DESC;

SELECT 
    categoria,
    COUNT(*) as quantidade,
    SUM(valor) as total,
    AVG(valor) as media
FROM financeiro
WHERE tipo = 'despesa' AND status = 'pago'
GROUP BY categoria
ORDER BY total DESC;

SELECT 
    id,
    data_transacao,
    descricao,
    tipo,
    valor,
    DATEDIFF(CURDATE(), data_transacao) as dias_atraso
FROM financeiro
WHERE status = 'pendente'
ORDER BY data_transacao ASC;

SELECT 
    DATE_FORMAT(data_transacao, '%Y-%m') as mes,
    SUM(CASE WHEN tipo = 'receita' THEN valor ELSE 0 END) as receitas,
    SUM(CASE WHEN tipo = 'despesa' THEN valor ELSE 0 END) as despesas,
    SUM(CASE WHEN tipo = 'receita' THEN valor ELSE -valor END) as saldo_mensal
FROM financeiro
WHERE status = 'pago'
GROUP BY mes
ORDER BY mes DESC;

SELECT 
    e.id,
    e.nome as escola,
    e.cidade,
    e.estado,
    l.nome as local_nome,
    l.tipo as local_tipo
FROM escola e
LEFT JOIN local l ON e.local_id = l.id
WHERE e.ativo = 1
ORDER BY e.nome;

SELECT 
    p.id,
    p.nome,
    p.cpf,
    p.tipo,
    e.nome as escola,
    e.cidade
FROM pessoa p
LEFT JOIN escola e ON p.escola_id = e.id
WHERE p.ativo = 1
ORDER BY p.tipo, p.nome;

SELECT 
    f.id,
    f.data_transacao,
    f.descricao,
    f.tipo,
    f.valor,
    f.status,
    p.nome as pessoa,
    e.nome as escola
FROM financeiro f
LEFT JOIN pessoa p ON f.pessoa_id = p.id
LEFT JOIN escola e ON f.escola_id = e.id
ORDER BY f.data_transacao DESC
LIMIT 20;

SELECT 
    e.nome as escola,
    COUNT(p.id) as total_alunos
FROM escola e
LEFT JOIN pessoa p ON e.id = p.escola_id AND p.tipo = 'aluno' AND p.ativo = 1
WHERE e.ativo = 1
GROUP BY e.id, e.nome
ORDER BY total_alunos DESC;

SELECT 
    e.nome as escola,
    COUNT(f.id) as total_transacoes,
    SUM(CASE WHEN f.tipo = 'receita' THEN f.valor ELSE 0 END) as receitas,
    SUM(CASE WHEN f.tipo = 'despesa' THEN f.valor ELSE 0 END) as despesas,
    SUM(CASE WHEN f.tipo = 'receita' THEN f.valor ELSE -f.valor END) as saldo
FROM escola e
LEFT JOIN financeiro f ON e.id = f.escola_id AND f.status = 'pago'
WHERE e.ativo = 1
GROUP BY e.id, e.nome
ORDER BY saldo DESC;

SELECT 
    p.nome,
    p.tipo,
    COUNT(f.id) as pendencias,
    SUM(f.valor) as valor_total
FROM pessoa p
INNER JOIN financeiro f ON p.id = f.pessoa_id
WHERE f.status = 'pendente'
GROUP BY p.id, p.nome, p.tipo
ORDER BY valor_total DESC;

SELECT e.*
FROM escola e
LEFT JOIN local l ON e.local_id = l.id
WHERE e.local_id IS NOT NULL AND l.id IS NULL;

SELECT p.*
FROM pessoa p
LEFT JOIN escola e ON p.escola_id = e.id
WHERE p.escola_id IS NOT NULL AND e.id IS NULL;

SELECT cpf, COUNT(*) as total
FROM pessoa
GROUP BY cpf
HAVING total > 1;

SELECT cnpj, COUNT(*) as total
FROM escola
WHERE cnpj IS NOT NULL
GROUP BY cnpj
HAVING total > 1;

OPTIMIZE TABLE local;
OPTIMIZE TABLE escola;
OPTIMIZE TABLE pessoa;
OPTIMIZE TABLE financeiro;

ANALYZE TABLE local;
ANALYZE TABLE escola;
ANALYZE TABLE pessoa;
ANALYZE TABLE financeiro;

SHOW INDEX FROM local;
SHOW INDEX FROM escola;
SHOW INDEX FROM pessoa;
SHOW INDEX FROM financeiro;

SELECT 
    table_name AS 'Tabela',
    ROUND(((data_length + index_length) / 1024 / 1024), 2) AS 'Tamanho (MB)'
FROM information_schema.TABLES
WHERE table_schema = 'sistema_escolar'
ORDER BY (data_length + index_length) DESC;

SELECT 'local' as tabela, id, nome, updated_at FROM local
UNION ALL
SELECT 'escola', id, nome, updated_at FROM escola
UNION ALL
SELECT 'pessoa', id, nome, updated_at FROM pessoa
UNION ALL
SELECT 'financeiro', id, descricao, updated_at FROM financeiro
ORDER BY updated_at DESC
LIMIT 20;

SELECT 
    'Locais' as tipo, COUNT(*) as total
FROM local
WHERE DATE(created_at) = CURDATE()
UNION ALL
SELECT 'Escolas', COUNT(*)
FROM escola
WHERE DATE(created_at) = CURDATE()
UNION ALL
SELECT 'Pessoas', COUNT(*)
FROM pessoa
WHERE DATE(created_at) = CURDATE()
UNION ALL
SELECT 'Transações', COUNT(*)
FROM financeiro
WHERE DATE(created_at) = CURDATE();
