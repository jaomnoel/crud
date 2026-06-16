<?php

class FRIEREN
{
  private ?int $id;
  private ?string $nome_magia;
  private ?string $efeito_pratico;
  private ?string $local_encontrado;
  private ?string $raridade_livro;
  private ?int $paginas;
  private ?bool $utilidade_combate;

  // O construtor agora recebe exatamente os 7 parâmetros que o banco/DAO enviam
  public function __construct(
    ?int $id = null, 
    ?string $nome_magia = null, 
    ?string $efeito_pratico = null, 
    ?string $local_encontrado = null, 
    ?string $raridade_livro = null, 
    ?int $paginas = null, 
    ?bool $utilidade_combate = null
  ) {
    $this->id = $id;
    $this->nome_magia = $nome_magia;
    $this->efeito_pratico = $efeito_pratico;
    $this->local_encontrado = $local_encontrado;
    $this->raridade_livro = $raridade_livro;
    $this->paginas = $paginas;
    $this->utilidade_combate = $utilidade_combate;
  }

  // ==================== GETTERS ====================
  
  public function getId(): ?int
  {
    return $this->id;
  }

  public function getNomeMagia(): ?string
  {
    return $this->nome_magia;
  }

  public function getEfeitoPratico(): ?string
  {
    return $this->efeito_pratico;
  }

  public function getLocalEncontrado(): ?string
  {
    return $this->local_encontrado;
  }

  public function getRaridadeLivro(): ?string
  {
    return $this->raridade_livro;
  }

  public function getPaginas(): ?int
  {
    return $this->paginas;
  }

  public function getUtilidadeCombate(): ?bool
  {
    return $this->utilidade_combate;
  }

  // ==================== SETTERS ====================

  public function setId(?int $id): void
  {
    $this->id = $id;
  }

  public function setNomeMagia(?string $nome_magia): void
  {
    $this->nome_magia = $nome_magia;
  }

  public function setEfeitoPratico(?string $efeito_pratico): void
  {
    $this->efeito_pratico = $efeito_pratico;
  }

  public function setLocalEncontrado(?string $local_encontrado): void
  {
    $this->local_encontrado = $local_encontrado;
  }

  public function setRaridadeLivro(?string $raridade_livro): void
  {
    $this->raridade_livro = $raridade_livro;
  }

  public function setPaginas(?int $paginas): void
  {
    $this->paginas = $paginas;
  }

  public function setUtilidadeCombate(?bool $utilidade_combate): void
  {
    $this->utilidade_combate = $utilidade_combate;
  }
}