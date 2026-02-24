# Sistema de Login e Registo - Biblioteca

Arquivos criados:
- **login.php** - Página de login
- **regist.php** - Página de registo (registro)
- **index.php** - Página inicial (após login)
- **config.php** - Configuração da base de dados
- **database.sql** - Script SQL para criar a tabela

## Setup (Configuração)

### 1. Criar a Base de Dados
- Abra o phpMyAdmin: http://localhost/phpmyadmin
- Clique em "Bases de Dados" e crie uma nova com o nome: **biblioteca**

### 2. Executar o SQL
- Abra a base de dados "biblioteca"
- Vá ao separador "SQL"
- Cole o conteúdo do ficheiro database.sql
- Clique em "Executar"

### 3. Começar a usar
- Aceda a: http://localhost/biblioteca/regist.php
- Crie uma nova conta
- Faça login com as credenciais

## Funcionalidades

✅ Registo de novos utilizadores com validação
✅ Login seguro com encriptação de senha
✅ Sessões de utilizador
✅ Interface responsiva e moderna
✅ Mensagens de erro e sucesso

## Notas

- As senhas são encriptadas com bcrypt
- Emails devem ser únicos
- Senhas mínimo 6 caracteres
- Nomes mínimo 3 caracteres
