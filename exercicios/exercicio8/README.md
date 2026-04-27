# Exercício 8

### **Sistema de tarefas com login, edição, filtros e paginação**

#### Execução

##### Pré-requisitos

- PHP
- MySQL, instalados na máquina

Instalando e configurando o XAMPP já basta para rodar este exercício.  
[https://www.apachefriends.org/pt_br/index.html]

Após a instalação, configurar as variáveis de ambiente PATH (podendo ser do sistema inteiro ou apenas do seu usuário) adicionando o caminho do diretório onde está instalado o PHP, dentro da pasta XAMPP.

E.g. `C:\xampp\php` -> configurado na variável de ambiente PATH, para permiter execução em terminais.

Após a configuração, abra o painel de controle do XAMPP e inicie os serviços Apache e MySQL.

Em seguida, na pasta `htdocs` você podera adicionar um novo diretório chamado `exercicio8` e nele colocar todos os arquivos do exercicio8.

Com a pasta criada, digite `localhost:80/exercicio8` na barra de pesquisa de seu navegador que você irá ver a página de login do exercicio.

#### Objetivo

Evoluir o sistema do exercício 7, adicionando novas funcionalidades para deixá-lo mais completo e mais próximo de um sistema real.

#### Funcionalidades

O sistema deve permitir:
- cadastro de usuário
- login
- logout
- criar tarefa
- listar tarefas
- editar tarefa
- concluir tarefa
- remover tarefa
- filtrar tarefas por status
- buscar tarefas pelo título
- navegar entre páginas da listagem


#### Regras de negócio

- apenas usuário logado pode acessar a área de tarefa
- cada tarefa deve pertencer a um usuário
- um usuário só pode visualizar, editar, concluir e remover as próprias tarefas
- a listagem deve mostrar apenas tarefas do usuário logado
- deve ser possível filtrar por:
- todas
- pendentes
- concluídas
- deve ser possível buscar tarefas pelo título
- a listagem deve ter paginação simples
- ao remover uma tarefa, deve haver uma confirmação com JavaScript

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
- usar sessão para autenticação
- exibir as tarefas em HTML
- usar JavaScript para interações simples
- o código deve estar organizado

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
  
Opcional:
- created_at

#### Funcionalidades detalhadas

1. Edição de tarefas
O usuário deve poder editar o título de uma tarefa já existente.
Regras:
- o título não pode ser vazio
- o usuário só pode editar tarefas dele mesmo
- se a tarefa não existir, mostrar erro


2. Filtro por status
Na tela de tarefas, deve existir um filtro com as opções:
- todas
- pendentes
- concluídas


3. Busca por título
O usuário deve poder digitar um texto e buscar tarefas pelo título.

Exemplo:
- buscar por mercado
- retornar tarefas como:
  - Fazer mercado
  - Mercado da semana


4. Paginação simples
A listagem deve ser dividida em páginas.

Exemplo:
- mostrar 5 tarefas por página
- página 1, página 2, página 3…


5. Confirmação antes de remover
Antes de remover uma tarefa, deve aparecer uma confirmação em JavaScript.

Exemplo:
- “Tem certeza que deseja remover esta tarefa?”


#### Exemplo de comportamento esperado
- usuário faz login
- entra na tela de tarefas
- cadastra várias tarefas
- filtra por pendentes
- busca por uma palavra no título
- edita uma tarefa
- conclui outra
- remove outra com confirmação
- navega entre páginas
- faz logout