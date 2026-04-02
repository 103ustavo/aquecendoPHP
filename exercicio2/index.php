<?php
$users = [
    ['name' => 'Carlos', 'email' => 'carlos@email.com', 'age' => 25],
    ['name' => 'Ana', 'email' => 'anaemail.com', 'age' => 17],
    ['name' => 'Marina', 'email' => 'marina@email.com', 'age' => 31],
    ['name' => 'João', 'email' => '', 'age' => 20],
    ['name' => 'Fernanda', 'email' => 'fernanda@email.com', 'age' => 15],
    ['name' => '', 'email' => 'teste@email.com', 'age' => 22],
];

function stringVazia(string $string) // se o tamanho da '$string' for igual a zero, ela não tem nada, é nula
{
    if (strlen($string) == 0) {
        return false;
    } else {
        return true;
    }
}

function validarNomeUsuario(string $nome) // se tamanho de '$nome' for igual a zero, é nulo
{
    return stringVazia($nome);
}

function validarEmailUsuario(string $email) // se '$email' tiver o '@' e não for nulo, email válido, caso qualquer um dos dois seja falsos, email inválido 
{
    if (str_contains($email, "@") && stringVazia($email)) {
        return true;
    } else {
        return false;
    }
}

function validarIdadeUsuario(int $idade) // se '$idade' for maior ou igual a 18, é considerado maior de idade
{
    if ($idade >= 18) {
        return true;
    } else {
        return false;
    }
}

function validarUsuario(array $user) // junta as três funções em três condições, se todas forem verdadeiras, usuário é valido, caso qualquer uma seja falsa, usuário inválido
{
    if (validarNomeUsuario($user['name']) && validarEmailUsuario($user['email']) && validarIdadeUsuario($user['age'])) {
        return true;
    } else {
        return false;
    }
}

function totalUsuarios(array $users)
{
    $total_usuarios = 0;
    for ($i = 0; $i < count($users); $i++) {
        $total_usuarios++;
    }
    return $total_usuarios;
}

function quantidadeUsuariosVerificados(array $users)
{
    $usuarios_validos = 0;
    $usuarios_invalidos = 0;
    foreach ($users as $user) {
        if (validarUsuario($user)) {
            $usuarios_validos++;
        } else {
            $usuarios_invalidos++;
        }
    }
    return ["válidos" => $usuarios_invalidos, "inválidos" => $usuarios_validos];
}

function quantidadeNomeUsuariosVerificados(array $users)
{
    $nomes_validos = [];
    $nomes_invalidos = [];
    foreach ($users as $user) {
        if (validarUsuario($user)) {
            $nomes_validos[] = $user['name'];
        } else {
            $nomes_invalidos[] = $user['name'];
        }
    }
    return ["válidos" => $nomes_validos, "inválidos" => $nomes_invalidos];
}

function quantidadeIdadeUsuarios($users)
{
    $maiores_de_idade = 0;
    $menores_de_idade = 0;
    foreach ($users as $user) {
        if (validarIdadeUsuario($user['age'])) {
            $maiores_de_idade++;
        } else {
            $menores_de_idade++;
        }
    }
    return ["maiores" => $maiores_de_idade, "menores" => $menores_de_idade];
}

function gerarRelatorio($users)
{
    echo "Total de usuários: " . totalUsuarios($users) . " Usuários válidos: " . quantidadeUsuariosVerificados($users)['válidos'] . " Usuários inválidos: " . quantidadeUsuariosVerificados($users)['inválidos'] . " Maiores de idade: " . quantidadeIdadeUsuarios($users)['maiores'] . " Menores de idade: " . quantidadeIdadeUsuarios($users)['menores'];
    echo "\nUsuários válidos:\n";
    foreach (quantidadeNomeUsuariosVerificados($users)['válidos'] as $nomes_validos) {
        echo "\t" . $nomes_validos . "\n";
    }
    echo "\nUsuários inválidos:\n";
    foreach (quantidadeNomeUsuariosVerificados($users)['inválidos'] as $nomes_invalidos) {
        echo "\t" . $nomes_invalidos . "\n";
    }
}

gerarRelatorio($users);
