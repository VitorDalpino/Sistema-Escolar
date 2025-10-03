# 📚 Sistema de Gerenciamento Escolar

Sistema completo de gerenciamento escolar desenvolvido em PHP com POO, MySQL, HTML5 e CSS3, seguindo o padrão MVC.

## 🎯 Funcionalidades

- ✅ **CRUD Completo** para 4 entidades:

  - 📍 Locais (salas, prédios, laboratórios, etc.)
  - 🏫 Escolas
  - 👥 Pessoas (alunos, professores, funcionários, responsáveis)
  - 💰 Financeiro (receitas e despesas)

- 🎨 **Interface Moderna**:

  - Menu lateral responsivo e retrátil
  - Design clean e tecnológico
  - Alertas animados
  - Badges coloridos por status
  - Dashboard com estatísticas

- 🔒 **Segurança**:
  - PDO com prepared statements
  - Sanitização de inputs
  - Tratamento de erros

## 📋 Requisitos

- PHP 8.0 ou superior
- MySQL 5.7 ou superior
- Servidor web (Apache, Nginx, ou PHP built-in server)
- Extensão PDO para MySQL habilitada

## 🚀 Instalação

### 1. Clonar/Copiar o Projeto

Copie todos os arquivos para o diretório do seu servidor web (ex: `htdocs`, `www`, etc.).

### 2. Configurar o Banco de Dados

#### 2.1. Criar o Banco de Dados

Acesse o phpMyAdmin ou MySQL CLI e execute o script:

```bash
database/schema.sql
```

Ou via linha de comando:

```bash
mysql -u root -p < database/schema.sql
```

#### 2.2. Inserir Dados Iniciais (Opcional)

Para popular o banco com dados de exemplo:

```bash
mysql -u root -p sistema_escolar < database/seed.sql
```

### 3. Configurar a Conexão

Edite o arquivo `config/database.php` e ajuste as credenciais:

```php
private static $host = 'localhost';
private static $dbname = 'sistema_escolar';
private static $username = 'root';  // Seu usuário
private static $password = '';      // Sua senha
```

### 4. Configurar a URL Base (Opcional)

Edite o arquivo `config/config.php` e ajuste a URL base se necessário:

```php
define('BASE_URL', 'http://localhost/Trabalho02');
```

### 5. Iniciar o Servidor

#### Opção 1: Apache/Nginx

Acesse via navegador:

```
http://localhost/Trabalho02
```

#### Opção 2: PHP Built-in Server

Execute no terminal na pasta do projeto:

```bash
php -S localhost:8000
```

Depois acesse:

```
http://localhost:8000
```

## 📁 Estrutura do Projeto

```
Trabalho02/
│
├── assets/
│   ├── css/
│   │   └── style.css          # Estilos do sistema
│   └── js/
│       └── script.js          # JavaScript (máscaras, validações)
│
├── config/
│   ├── config.php             # Configurações gerais
│   └── database.php           # Conexão com banco de dados
│
├── Controllers/
│   ├── LocalController.php    # Controller de Locais
│   ├── EscolaController.php   # Controller de Escolas
│   ├── PessoaController.php   # Controller de Pessoas
│   └── FinanceiroController.php # Controller de Financeiro
│
├── Models/
│   ├── Local.php              # Model de Locais
│   ├── Escola.php             # Model de Escolas
│   ├── Pessoa.php             # Model de Pessoas
│   └── Financeiro.php         # Model de Financeiro
│
├── Views/
│   ├── layout/
│   │   └── template.php       # Template base com menu lateral
│   ├── local/                 # Views de Locais
│   │   ├── index.php
│   │   ├── create.php
│   │   └── edit.php
│   ├── escola/                # Views de Escolas
│   │   ├── index.php
│   │   ├── create.php
│   │   └── edit.php
│   ├── pessoa/                # Views de Pessoas
│   │   ├── index.php
│   │   ├── create.php
│   │   └── edit.php
│   ├── financeiro/            # Views de Financeiro
│   │   ├── index.php
│   │   ├── create.php
│   │   └── edit.php
│   └── dashboard.php          # Dashboard principal
│
├── database/
│   ├── schema.sql             # Script de criação do banco
│   └── seed.sql               # Dados iniciais
│
└── index.php                  # Ponto de entrada (roteador)
```

## 🎮 Como Usar

### Dashboard

- Acesse a página inicial para ver estatísticas gerais
- Visualize totais de locais, escolas, pessoas e saldo financeiro
- Veja transações pendentes

### Gerenciar Entidades

1. Clique no item do menu lateral (Locais, Escolas, Pessoas ou Financeiro)
2. Use o botão "+ Novo" para criar registros
3. Use "Editar" para modificar registros existentes
4. Use "Excluir" para remover registros (com confirmação)

### Menu Lateral

- Clique no ícone ☰ para recolher/expandir o menu
- O estado do menu é salvo no navegador

## 🛠️ Tecnologias Utilizadas

- **Backend**: PHP 8+ (POO)
- **Banco de Dados**: MySQL 8.0
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Padrão**: MVC (Model-View-Controller)
- **Segurança**: PDO com Prepared Statements

## 📊 Modelo de Dados

### Tabelas e Relacionamentos

- **local**: Armazena locais físicos (salas, prédios, etc.)
- **escola**: Escolas cadastradas (relaciona com `local`)
- **pessoa**: Alunos, professores, funcionários e responsáveis (relaciona com `escola`)
- **financeiro**: Receitas e despesas (relaciona com `pessoa` e `escola`)

### Características

- Integridade referencial com chaves estrangeiras
- Campos de auditoria (created_at, updated_at)
- Índices para otimização de consultas
- ENUMs para campos com valores fixos

## 🎨 Recursos da Interface

### Menu Lateral

- Responsivo e retrátil
- Ícones intuitivos
- Estado persistente (localStorage)
- Destaque de página ativa

### Formulários

- Validação client-side e server-side
- Máscaras automáticas (CPF, CNPJ, telefone, CEP)
- Feedback visual de erros/sucessos
- Layout responsivo em grid

### Tabelas

- Ordenação por colunas
- Badges coloridos por status
- Ações inline (editar/excluir)
- Confirmação de exclusão

### Dashboard

- Cards com estatísticas
- Gráficos de distribuição
- Lista de pendências
- Design moderno com gradientes

## 🔧 Resolução de Problemas

### Erro: "Não foi possível conectar ao banco de dados"

- Verifique se o MySQL está rodando
- Confirme as credenciais em `config/database.php`
- Certifique-se de que o banco `sistema_escolar` foi criado

### Erro: "Call to undefined function PDO::\_\_construct"

- Habilite a extensão PDO do PHP
- No php.ini, descomente: `extension=pdo_mysql`

### CSS/JS não carregam

- Verifique a constante `BASE_URL` em `config/config.php`
- Certifique-se de que a pasta `assets/` existe

### Erro ao excluir registro

- Pode haver registros relacionados em outras tabelas
- Verifique as chaves estrangeiras

## 📝 Licença

Este projeto foi desenvolvido para fins educacionais.

## 👨‍💻 Autor

Desenvolvido como trabalho acadêmico de Programação Web II.

---

**Data de Criação**: Outubro de 2025
**Versão**: 1.0.0
