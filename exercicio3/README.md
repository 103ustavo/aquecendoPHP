# Exercício 3
### **Sistema simples de tarefas no terminal**
#### Objetivo
Criar um programa em PHP para gerenciar tarefas, rodando apenas no terminal.
#### Funcionalidades
O sistema deve permitir:
- listar tarefas
- adicionar nova tarefa
- marcar tarefa como concluída
- remover tarefa
#### Como os dados devem ser armazenados
As tarefas devem ficar dentro de um array no próprio código, inicialmente com estes dados:
```
$tasks = [
    ['id' => 1, 'title' => 'Estudar PHP', 'done' => false],
    ['id' => 2, 'title' => 'Treinar', 'done' => true],
    ['id' => 3, 'title' => 'Ler 10 páginas', 'done' => false],
];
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
- não usar banco de dados
- não usar framework
- tudo deve rodar com: `php index.php`

#### Regras de negócio

- ao adicionar tarefa, o título não pode ser vazio
- ao concluir tarefa, deve buscar pelo id
- ao remover tarefa, deve buscar pelo id
- se o id não existir, mostrar mensagem de erro
- ao listar, mostrar se a tarefa está pendente ou concluída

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
