<?php
// Dentro de dao/DAO.php
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../model/FRIEREN.php';

class FRIERENDAO
{
  private \PDO $pdo;

  public function __construct()
  {
    $this->pdo = Database::getInstance()->getConnection();
  }

  public function create(FRIEREN $feitico)
  {
    // Corrigido de 'grimorios' para 'feiticos' para manter a consistência
  $sql = "INSERT INTO grimorios_comuns (nome_magia, 
  efeito_pratico, local_encontrado, raridade_livro, 
  paginas, utilidade_combate)
    VALUES (:nome_magia, :efeito_pratico, 
    :local_encontrado, :raridade_livro, 
    :paginas, :utilidade_combate)";
    
    $stmt = $this->pdo->prepare($sql);
    $stmt->bindValue(':nome_magia', $feitico->getNomeMagia());
    $stmt->bindValue(':efeito_pratico', $feitico->getEfeitoPratico());
    $stmt->bindValue(':local_encontrado', $feitico->getLocalEncontrado());
    $stmt->bindValue(':raridade_livro', $feitico->getRaridadeLivro());
    $stmt->bindValue(':paginas', $feitico->getPaginas());
    $stmt->bindValue(':utilidade_combate', $feitico->getUtilidadeCombate());

    $stmt->execute();

    return $this->pdo->lastInsertId();
  }

  public function readAll()
  {
    $sql = "SELECT * FROM grimorios_comuns ORDER BY id";
    $stmt = $this->pdo->query($sql);

    $lista = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { // Boa prática especificar o fetch mode
      $lista[] = new FRIEREN(
        $row['id'],
        $row['nome_magia'],
        $row['efeito_pratico'],
        $row['local_encontrado'],
        $row['raridade_livro'],
        $row['paginas'],
        $row['utilidade_combate']
      );
    }

    return $lista;
  }

  public function readById(int $id): ?FRIEREN
  {
    $sql = "SELECT * FROM grimorios_comuns WHERE id = :id";
    $stmt = $this->pdo->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      // CORREÇÃO: Adicionado o $row['id'] como primeiro parâmetro, igual ao readAll
      return new FRIEREN(
        $row['id'],
        $row['nome_magia'],
        $row['efeito_pratico'],
        $row['local_encontrado'],
        $row['raridade_livro'],
        $row['paginas'],
        (bool) $row['utilidade_combate']
      );
    }
    
    return null;
  }

  public function update(FRIEREN $feitico)
  {
    $sql = "UPDATE grimorios_comuns SET 
              nome_magia = :nome, 
              efeito_pratico = :efeito, 
              local_encontrado = :encontrado, 
              raridade_livro = :raridade, 
              paginas = :paginas, 
              utilidade_combate = :combate 
            WHERE id = :id";

    $stmt = $this->pdo->prepare($sql);

    // Alterado de $banda para $feitico
    $stmt->bindValue(':id', $feitico->getId(), PDO::PARAM_INT);
    $stmt->bindValue(':nome', $feitico->getNomeMagia());
    $stmt->bindValue(':efeito', $feitico->getEfeitoPratico());
    $stmt->bindValue(':encontrado', $feitico->getLocalEncontrado());
    $stmt->bindValue(':raridade', $feitico->getRaridadeLivro());
    $stmt->bindValue(':paginas', $feitico->getPaginas());
    $stmt->bindValue(':combate', $feitico->getUtilidadeCombate());
    
    return $stmt->execute();
  }

  public function delete(int $id): bool
  {
    $sql = "DELETE FROM grimorios_comuns WHERE id = :id";
    $stmt = $this->pdo->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);

    return $stmt->execute();
  }
}
