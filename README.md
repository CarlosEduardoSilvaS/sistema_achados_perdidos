📦 Sistema de Achados e Perdidos

Aplicação web desenvolvida como trabalho final da disciplina de Desenvolvimento Web (6º Período — Bacharelado em Sistemas de Informação, IFNMG Campus Januária).

O sistema centraliza o registro e o controle de objetos esquecidos no campus, substituindo anotações manuais e separando claramente os itens que ainda aguardam o dono dos que já foram devolvidos, tudo dentro de uma área restrita protegida por Cookies.

Equipe: Carlos Eduardo Silva Santana, Emanuelle Ferreira Castilho e Larissa Ribeiro da Silva

🛠️ Tecnologias Utilizadas

Back-end: PHP Estruturado (sem frameworks)

Banco de Dados: MySQL com extensão MySQLi no modo procedural (mysqli_prepare, mysqli_stmt_bind_param, etc.)

Autenticação: Controle de acesso exclusivamente via Cookies (setcookie e $_COOKIE) assinados com HMAC SHA-256

Front-end: HTML5, CSS3 customizado, Bootstrap 5.3 e Bootstrap Icons

📂 Estrutura do Projeto

achados_perdidos/
├── assets/
│   └── style.css               # Estilos complementares ao Bootstrap
├── config/
│   ├── auth.php                # Criação, assinatura HMAC e validação dos cookies
│   └── conexao.php             # Conexão procedural com o banco MySQL
├── includes/
│   ├── footer.php              # Rodapé e scripts do Bootstrap
│   ├── header.php              # Cabeçalho, barra de navegação e alertas flash
│   └── verifica_login.php      # Bloqueio de acesso direto às páginas restritas
├── cadastrar.php               # Create: cadastro de novos objetos encontrados
├── cadastro_usuario.php        # Cadastro de novos operadores do sistema
├── database.sql                # Script de criação do banco, tabelas e dados iniciais
├── editar.php                  # Update: edição de dados e registro de devolução
├── excluir.php                 # Delete: exclusão segura via POST com confirmação
├── index.php                   # Read: painel com contadores, busca e tabelas por status
├── login.php                   # Tela de autenticação com opção de cookie persistente (7 dias)
└── logout.php                  # Encerramento de sessão destruindo os cookies


🚀 Como Executar o Projeto Localmente

Pré-requisitos

XAMPP (ou Laragon / WAMP) instalado com suporte a PHP 8+ e MySQL / MariaDB.

Passo 1: Iniciar os serviços no XAMPP

Abra o XAMPP Control Panel.

Clique em Start no módulo MySQL (e também no Apache, caso vá utilizar o phpMyAdmin ou rodar via htdocs).

Passo 2: Criar e importar o Banco de Dados

Acesse http://localhost/phpmyadmin no navegador (ou clique no botão Admin na linha do MySQL no XAMPP).

Vá na aba Importar, clique em Escolher arquivo, selecione o arquivo database.sql da raiz do projeto e clique em Importar (ou Executar).

Solução de problemas na importação:

Caso ocorra erro de permissão ou conflito ao criar o banco automaticamente, crie manualmente um banco chamado achados_perdidos (com collation utf8mb4_unicode_ci), clique sobre ele no menu esquerdo e importe o database.sql novamente (ou copie e execute apenas os comandos CREATE TABLE e INSERT na aba SQL).

Evite importar o database.sql mais de uma vez no mesmo banco para não duplicar os 5 itens de demonstração.

Se o seu MySQL utilizar senha no usuário root ou outra porta, ajuste a variável $senha no arquivo config/conexao.php.

Passo 3: Iniciar o servidor PHP e abrir no navegador

Você pode executar o sistema de duas formas:

Opção A — Pelo terminal do VS Code (Servidor embutido do PHP):

Abra a pasta do projeto no VS Code e abra o terminal (Ctrl + ').

Execute o comando apontando para o PHP do XAMPP (atenção ao -S maiúsculo):

C:\xampp\php\php.exe -S localhost:8000


(Se o PHP já estiver configurado nas variáveis de ambiente do sistema, basta rodar php -S localhost:8000.)

Acesse no navegador: http://localhost:8000

Opção B — Pela pasta htdocs do XAMPP:

Copie a pasta do projeto para C:\xampp\htdocs\achados_perdidos.

Com o Apache e o MySQL ligados no XAMPP, acesse: http://localhost/achados_perdidos

🔐 Credenciais de Teste

O script database.sql já cria automaticamente um usuário administrador para avaliação:

E-mail: admin@ifnmg.edu.br

Senha: password

Também é possível criar um novo operador clicando em "Cadastre-se aqui" na tela de login.
