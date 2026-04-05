<?php

require_once __DIR__ . '/../src/conexao-bd.php';
require_once __DIR__ . '/../src/Modelo/Receita.php';
require_once __DIR__ . '/../src/Repositorio/ReceitaRepositorio.php';
require_once __DIR__ . '/../src/Controller/ReceitaController.php';

// Roteamento simples (baseado no parâmetro 'rota' via GET)
$rota = $_GET['rota'] ?? 'home';

$receitaRepositorio = new ReceitaRepositorio($pdo);
$controller = new ReceitaController($receitaRepositorio);

switch ($rota) {
    case 'home':
        $controller->exibirHome();
        break;
    case 'cadastrar':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->processarCadastro($_POST);
        } else {
            $controller->exibirFormularioCadastro();
        }
        break;
    case 'editar':
        $id = (int) ($_GET['id'] ?? 0);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->processarEdicao($id, $_POST);
        } else {
            $controller->exibirFormularioEdicao($id);
        }
        break;
    case 'deletar':
        $id = (int) ($_GET['id'] ?? 0);
        $controller->deletarReceita($id);
        break;
    default:
        $controller->exibirHome();
        break;
}