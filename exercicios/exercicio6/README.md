# Exercício 6

### **Sistema de login com interface web**

#### Execução

##### Pré-requisitos

- PHP
- MySQL, instalados na máquina

Instalando e configurando o XAMPP já basta para rodar este exercício.  
[https://www.apachefriends.org/pt_br/index.html]

Após a instalação, configurar as variáveis de ambiente PATH (podendo ser do sistema inteiro ou apenas do seu usuário) adicionando o caminho do diretório onde está instalado o PHP, dentro da pasta XAMPP.

E.g. `C:\xampp\php` -> configurado na variável de ambiente PATH, para permiter execução em terminais.

Após a configuração, abra o painel de controle do XAMPP e inicie os serviços Apache e MySQL.

Em seguida, na pasta `htdocs` você podera adicionar um novo diretório chamado `exercicio6` e nele colocar todos os arquivos do exercicio6.

Com a pasta criada, digite `localhost:80/exercicio6` na barra de pesquisa de seu navegador que você irá ver a página de login do exercicio.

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
