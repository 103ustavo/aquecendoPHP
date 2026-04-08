# Exercício 4

### **Sistema de tarefas no terminal com banco de dados**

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

Criar um programa em PHP para gerenciar tarefas, rodando apenas no terminal, mas agora salvando os dados em um banco de dados MySQL.

#### Funcionalidades

O sistema deve permitir:

- listar tarefas
- adicionar nova tarefa
- marcar tarefa como concluída
- remover tarefa

#### Como os dados devem ser armazenados

As tarefas _não devem ficar em array fixo no código_.

Agora elas devem ser salvas em uma tabela no banco de dados.

##### Estrutura da tabela

Criar uma tabela chamada tasks com os seguintes campos:

- id
- title
- done

##### Sugestão de SQL

```
CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    done TINYINT(1) NOT NULL DEFAULT 0
);
```

#### Requisitos

O programa deve exibir um menu no terminal, por exemplo:

1. Listar tarefas
2. Adicionar tarefa
3. Concluir tarefa
4. Remover tarefa
5. Sair

#### Regras

- usar readline() para ler opções do usuário
- usar funções para separar as responsabilidades
- não usar orientação a objetos
- não usar framework
- usar PHP puro
- conectar no MySQL com PHP
- tudo deve rodar com: `php index.php`

#### Regras de negócio

- criar uma função para conectar no banco
- criar uma função para listar tarefas
- criar uma função para adicionar tarefa
- criar uma função para concluir tarefa
- criar uma função para remover tarefa
- usar SQL para buscar, inserir, atualizar e remover dados
- o código deve ficar organizado e legível

#### Estrutura esperada

- index.php
- README.md

#### Exemplo de sáida

1 - Listar tarefas  
2 - Adicionar tarefa  
3 - Concluir tarefa  
4 - Remover tarefa  
5 - Sair

Escolha uma opção: 1

[1] Estudar PHP - Pendente  
[2] Treinar - Concluída  
[3] Ler 10 páginas - Pendente


