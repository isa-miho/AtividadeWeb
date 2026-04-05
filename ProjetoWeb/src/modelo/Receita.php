<?php

class Receita
{
    private int $id;
    private string $nome;
    private string $ingredientes;
    private string $modo_preparo;

    public function __construct(int $id, string $nome, string $ingredientes, string $modo_preparo)
    {
        $this->id = $id;
        $this->nome = $nome;
        $this->ingredientes = $ingredientes;
        $this->modo_preparo = $modo_preparo;
    }

    // Getters
    public function getId(): int { return $this->id; }
    public function getNome(): string { return $this->nome; }
    public function getIngredientes(): string { return $this->ingredientes; }
    public function getModoPreparo(): string { return $this->modo_preparo; }
}