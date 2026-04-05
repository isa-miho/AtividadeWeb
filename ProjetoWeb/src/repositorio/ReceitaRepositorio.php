<?php

class ReceitaRepositorio
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Retorna todas as receitas (para a página inicial)
    public function listarTodasReceitas(): array
    {
        $sql = "SELECT * FROM receitas ORDER BY id DESC";
        $stmt = $this->pdo->query($sql);
        $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map([$this, 'criarObjetoReceita'], $dados);
    }

    // Busca uma receita por ID (para editar/exibir)
    public function buscarReceitaPorId(int $id): ?Receita
    {
        $sql = "SELECT * FROM receitas WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $dados = $stmt->fetch(PDO::FETCH_ASSOC);
        return $dados ? $this->criarObjetoReceita($dados) : null;
    }

    // Insere uma nova receita
    public function inserirReceita(string $nome, string $ingredientes, string $modo_preparo): void
    {
        $sql = "INSERT INTO receitas (nome, ingredientes, modo_preparo) VALUES (:nome, :ingredientes, :modo_preparo)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':nome', $nome);
        $stmt->bindValue(':ingredientes', $ingredientes);
        $stmt->bindValue(':modo_preparo', $modo_preparo);
        $stmt->execute();
    }

    // Atualiza uma receita existente
    public function atualizarReceita(int $id, string $nome, string $ingredientes, string $modo_preparo): void
    {
        $sql = "UPDATE receitas SET nome = :nome, ingredientes = :ingredientes, modo_preparo = :modo_preparo WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':nome', $nome);
        $stmt->bindValue(':ingredientes', $ingredientes);
        $stmt->bindValue(':modo_preparo', $modo_preparo);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    // Remove uma receita
    public function deletarReceita(int $id): void
    {
        $sql = "DELETE FROM receitas WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    // Método privado auxiliar
    private function criarObjetoReceita(array $dados): Receita
    {
        return new Receita(
            $dados['id'],
            $dados['nome'],
            $dados['ingredientes'],
            $dados['modo_preparo']
        );
    }
}