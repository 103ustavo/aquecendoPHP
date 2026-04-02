# Exercício 2
### **Validador de usuários**
#### Objetivo
Criar um programa em PHP que percorra uma lista de usuários e informe quais são válidos e quais são inválidos.
#### Dados de entrada
Array a ser utilizado:
```
$users = [
    ['name' => 'Carlos', 'email' => 'carlos@email.com', 'age' => 25],
    ['name' => 'Ana', 'email' => 'anaemail.com', 'age' => 17],
    ['name' => 'Marina', 'email' => 'marina@email.com', 'age' => 31],
    ['name' => 'João', 'email' => '', 'age' => 20],
    ['name' => 'Fernanda', 'email' => 'fernanda@email.com', 'age' => 15],
    ['name' => '', 'email' => 'teste@email.com', 'age' => 22],
];
```
#### Regras para ser um usuário válido
- o nome não estiver vazio
- o email não estiver vazio
- o email tiver o caractere @
- a idade for maior que 0

#### O programa deve mostrar
- total de usuários
- quantidade de usuários válidos
- quantidade de usuários inválidos
- lista dos nomes dos usuários válidos
- lista dos nomes dos usuários inválidos
- quantidade de maiores de idade
- quantidade de menores de idade

#### Regras

- criar pelo menos uma função para validar um usuário
- criar pelo menos uma função para gerar o relatório
- não usar orientação a objetos
- rodar com: `php index.php`

#### Estrutura esperada
- index.php
- README.md

#### Exemplo de sáida
Total de usuários: 6
Usuários válidos: 4
Usuários inválidos: 2
Maiores de idade: 4
Menores de idade: 2

Usuários válidos:
- Carlos
- Marina
- Fernanda
- ...

Usuários inválidos:
- Ana
- João
- ...
