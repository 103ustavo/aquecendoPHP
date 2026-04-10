# Exercício 6

### **Sistema de login com interface web**

#### Objetivo

Criar um sistema de login simples usando:

- HTML
- CSS
- JavaScript
- PHP
- MySQL

#### Funcionalidades

O sistema deve permitir:

- cadastrar usuário
- fazer login
- exibir mensagem de erro se email ou senha estiverem incorretos
- exibir uma página interna simples após login
- fazer logout

#### Requisitos

- usar PHP puro
- usar MySQL
- usar HTML, CSS e JavaScript
- não usar framework
- validar campos vazios
- salvar usuários no banco
- a senha pode ser salva em texto puro se você quiser manter simples, mas o ideal é usar hash
- o sistema deve usar sessão para manter o usuário logado

#### Estrutura mínima

- index.php ou login.php
- register.php
- dashboard.php
- logout.php
- arquivos CSS e JS separados
- README.md

#### Banco de dados

Tabela users com:

- id
- name
- email
- password
