# Exercício 5

### **Refatorar o sistema de tarefas com MySQL**
O mesmo que o exercício 4, porém reorganizado em múltiplos arquivos, sem orientação a objetos.

#### Execução

##### Pré-requisitos

- PHP
- MySQL, instalados na máquina  

Instalando e configurando o XAMPP já basta para rodar este exercício.  
[https://www.apachefriends.org/pt_br/index.html]

Após a instalação, configurar as variáveis de ambiente PATH (podendo ser do sistema inteiro ou apenas do seu usuário) adicionando o caminho do diretório onde está instalado o PHP, dentro da pasta XAMPP.

E.g. `C:\xampp\php` -> configurado na variável de ambiente PATH, para permiter execução em terminais.

Após a configuração, abra o painel de controle do XAMPP e inicie os serviços Apache e MySQL.

Em seguida, 
clone o repositório e você poderá executar os arquivos.
```
git clone https://github.com/103ustavo/aquecendoPHP.git
cd aquecendoPHP
cd exercicios/exercicio04
php index.php
```

#### Objetivo

Deixar o código mais organizado e fácil de manter.

#### Requisitos

O programa deve exibir um menu no terminal, por exemplo:

1. Listar tarefas
2. Adicionar tarefa
3. Concluir tarefa
4. Remover tarefa
5. Sair

#### Regras

- usar PHP puro
- usar MySQL
- não usar orientação a objetos
- não usar framework
- separar o código em arquivos diferentes
- rodar com: `php index.php`

#### Estrutura esperada

- index.php
- config.php
- database.php
- tasks.php
- menu.php
- README.md

#### Pesquisar sobre

- require
- require_once
- include
- include_once