<?php

class ReceitaController
{
    private ReceitaRepositorio $repositorio;

    public function __construct(ReceitaRepositorio $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    public function exibirHome(): void
    {
        $receitas = $this->repositorio->listarTodasReceitas();
        require_once __DIR__ . '/../../views/home.php';
    }

    public function exibirFormularioCadastro(): void
    {
        require_once __DIR__ . '/../../views/cadastrar.php';
    }

    public function processarCadastro(array $dados): void
    {
        $this->repositorio->inserirReceita(
            $dados['nome'],
            $dados['ingredientes'],
            $dados['modo_preparo']
        );
        header('Location: index.php?rota=home');
        exit;
    }

    public function exibirFormularioEdicao(int $id): void
    {
        $receita = $this->repositorio->buscarReceitaPorId($id);
        if (!$receita) {
            header('Location: index.php?rota=home');
            exit;
        }
        require_once __DIR__ . '/../../views/editar.php';
    }

    public function processarEdicao(int $id, array $dados): void
    {
        $this->repositorio->atualizarReceita(
            $id,
            $dados['nome'],
            $dados['ingredientes'],
            $dados['modo_preparo']
        );
        header('Location: index.php?rota=home');
        exit;
    }

    public function deletarReceita(int $id): void
    {
        $this->repositorio->deletarReceita($id);
        header('Location: index.php?rota=home');
        exit;
    }
}