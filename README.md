# Have I seen it? – Já vi?

Aplicação web para organizar filmes e séries que o usuário deseja assistir, está assistindo ou já concluiu.

## Funcionalidades

- Cadastro de usuários e autenticação com Firebase Authentication.
- Cadastro, consulta, edição e exclusão de filmes e séries.
- Organização das produções por tipo e status.
- Pesquisa por título.
- Filtros por tipo e status.
- Avaliação das produções de 0 a 10.
- Registro de gênero, ano de lançamento, diretor ou criador, duração ou temporadas, data de visualização e observações.
- Painel com resumo das produções cadastradas.

## Tecnologias utilizadas

- HTML5
- CSS3
- JavaScript
- PHP
- Firebase Authentication
- SQLite
- PDO
- Composer
- Biblioteca Kreait Firebase PHP

## Arquitetura do sistema

O projeto utiliza Firebase e SQLite com responsabilidades diferentes:

**Firebase Authentication**
- Responsável pelo cadastro, login e autenticação dos usuários.
- A autenticação é realizada diretamente pelo JavaScript.
- O identificador do usuário autenticado é utilizado para associar suas produções.

**SQLite**
- Armazena os dados dos filmes e séries cadastrados.
- É acessado exclusivamente pelo PHP através do PDO.
- Cada produção fica associada ao identificador do usuário.

**PHP**
- Recebe as requisições feitas pelo JavaScript.
- Valida os dados recebidos.
- Verifica os tokens de autenticação do Firebase.
- Executa as operações no SQLite utilizando PDO.

**JavaScript e AJAX**
- Controlam as interações da interface.
- Utilizam `fetch()` para se comunicar com os arquivos PHP sem recarregar a página.
- Atualizam a interface conforme as respostas recebidas.

## Estrutura do projeto

```text
have-i-seen-it/
├── css/
│   └── style.css
├── database/
│   └── schema.sql
├── js/
│   ├── config/
│   │   └── firebase-config.js
│   └── app.js
├── php/
│   ├── api/
│   │   ├── atualizar-producao.php
│   │   ├── cadastrar-producao.php
│   │   ├── excluir-producao.php
│   │   └── listar-producoes.php
│   └── config/
│       ├── database.php
│       └── firebase.php
├── .gitignore
├── composer.json
├── composer.lock
├── index.html
└── README.md
```

## Requisitos para execução

- XAMPP com Apache.
- PHP com as extensões PDO e PDO SQLite habilitadas.
- Composer instalado.
- Projeto Firebase configurado com o provedor de autenticação por e-mail e senha habilitado.

## Como executar localmente

1. Clone o repositório dentro da pasta `htdocs` do XAMPP.
2. Acesse a pasta do projeto pelo terminal.
3. Instale as dependências:

   ```bash
   composer install
   ```

4. Configure os dados do projeto Firebase em `js/config/firebase-config.js`.
5. Disponibilize o arquivo de credenciais da conta de serviço do Firebase no caminho esperado pela aplicação:

   ```text
   C:/xampp/private/firebase-service-account.json
   ```

6. Crie o banco SQLite no caminho esperado pela aplicação:

   ```text
   C:/xampp/private/have_i_seen_it.db
   ```

7. Execute o script `database/schema.sql` no banco SQLite para criar a tabela necessária.
8. Inicie o Apache pelo XAMPP.
9. Acesse a aplicação pelo navegador:

   `http://localhost/have-i-seen-it/`

## Segurança

- As operações no banco SQLite são realizadas pelo PHP utilizando consultas preparadas com PDO.
- As rotas da API verificam a autenticação do usuário.
- As produções são associadas ao identificador do usuário autenticado.
- O banco de dados e o arquivo de credenciais do Firebase ficam fora da pasta pública `htdocs`.
- Arquivos de credenciais e dependências não devem ser enviados ao repositório.

## Objetivo acadêmico

Projeto desenvolvido como trabalho acadêmico, com o objetivo de aplicar conhecimentos de desenvolvimento web, integração entre tecnologias, autenticação de usuários, manipulação de banco de dados e comunicação assíncrona entre frontend e backend.