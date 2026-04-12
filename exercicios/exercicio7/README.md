# Exercício 7

### **Sistema de tarefas com login**

#### Execução

##### Pré-requisitos

- PHP
- MySQL, instalados na máquina

Instalando e configurando o XAMPP já basta para rodar este exercício.  
[https://www.apachefriends.org/pt_br/index.html]

Após a instalação, configurar as variáveis de ambiente PATH (podendo ser do sistema inteiro ou apenas do seu usuário) adicionando o caminho do diretório onde está instalado o PHP, dentro da pasta XAMPP.

E.g. `C:\xampp\php` -> configurado na variável de ambiente PATH, para permiter execução em terminais.

Após a configuração, abra o painel de controle do XAMPP e inicie os serviços Apache e MySQL.

Em seguida, na pasta `htdocs` você podera adicionar um novo diretório chamado `exercicio7` e nele colocar todos os arquivos do exercicio6.

Com a pasta criada, digite `localhost:80/exercicio7` na barra de pesquisa de seu navegador que você irá ver a página de login do exercicio.

#### Objetivo

Juntar o sistema de tarefas com o sistema de login.

Agora cada usuário deve acessar sua própria área e visualizar suas próprias tarefas em uma interface web.

#### Funcionalidades

O sistema deve permitir:
- cadastro de usuário
- login
- logout
- criar tarefa
- listar tarefas
- concluir tarefa
- remover tarefa

#### Regras de negócio

- apenas usuário logado pode acessar as tarefas
- cada tarefa deve pertencer a um usuário
- um usuário só pode visualizar e alterar as próprias tarefas
- as tarefas devem ser exibidas em HTML
- usar JavaScript para interações simples na tela

#### Tecnologias

- HTML
- CSS
- JavaScript
- PHP
- MySQL

#### Requisitos
- usar PHP puro
- usar MySQL
- não usar framework
- usar sessão
- interface web simples
- tarefas listadas na tela, não no terminal

#### Banco de dados

Tabela users:
- id
- name
- email
- password
Tabela tasks:
- id
- user_id
- title
- done

#### Exemplo de comportamento

- usuário faz login
- entra na página de tarefas
- cadastra uma tarefa
- vê a lista de tarefas na tela
- marca uma como concluída
- remove outra
- faz logout

#### O que será avaliado

- integração entre login e tarefas
- uso correto de sessão
- relação entre usuário e tarefa
- organização do código
- validações
- HTML/CSS/JS básico
- lógica no PHP