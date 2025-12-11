<?php

namespace Models;

class Task extends Database
{
  private ?int $id = null;
  private string $title;
  // ancienne ligne :
  // private ?string $description = null;
  private ?string $description = null;
  private string $status = "pending";

  // Getters
  public function getId(): ?int
  {
    return $this->id;
  }

  public function getTitle(): string
  {
    return $this->title;
  }

  public function getDescription(): ?string
  {
    return $this->description;
  }

  public function getStatus(): string
  {
    return $this->status;
  }

  // Setters avec validation
  public function setTitle(string $title): void
  {
    $title = trim($title);
    if (strlen($title) < 3) {
      throw new \Exception("Le titre doit contenir au moins 3 caractères");
    }
    if (strlen($title) > 100) {
      throw new \Exception("Le titre ne peut pas dépasser 100 caractères");
    }
    $this->title = $title;
  }

  public function setDescription(?string $description): void
  {
    if ($description !== null) {
      $description = trim($description);
      if (strlen($description) > 500) {
        throw new \Exception(
          "La description ne peut pas dépasser 500 caractères",
        );
      }
    }
    $this->description = $description;
  }

  public function setStatus(string $status): void
  {
    $validStatuses = ["pending", "done"];
    if (!in_array($status, $validStatuses)) {
      throw new \Exception("Statut invalide");
    }
    $this->status = $status;
  }

  // Méthodes CRUD
  public function create(): bool
  {
    $sql =
      "INSERT INTO `tasks` (`title`, `description`, `status`) VALUES (:title, :description, :status)";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(":title", $this->title, \PDO::PARAM_STR);
    // ancienne ligne :
    // $stmt->bindValue("description", $this->descripton, \PDO::PARAM_STR);
    $stmt->bindValue("description", $this->description, \PDO::PARAM_STR);
    $stmt->bindValue(":status", $this->status, \PDO::PARAM_STR);
    return $stmt->execute();
  }

  public function getAll(): array
  {
    $sql = "SELECT * FROM `tasks` ORDER BY `created_at` DESC";
    $stmt = $this->db->query($sql);
    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
  }

  public function getById(int $id): ?array
  {
    $sql = "SELECT * FROM `tasks` WHERE `id` = :id";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(":id", $id, \PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetch(\PDO::FETCH_ASSOC);
    return $result ?: null;
  }

  public function update(int $id): bool
  {
    $sql =
      "UPDATE `tasks` SET `title` = :title, `description` = :description, `status` = :status WHERE `id` = :id";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(":id", $id, \PDO::PARAM_INT);
    $stmt->bindValue(":title", $this->title, \PDO::PARAM_STR);
    // ancienne ligne :
    // $stmt->bindValue(":description", $this->descripton, \PDO::PARAM_STR);

    $stmt->bindValue(":description", $this->description, \PDO::PARAM_STR);
    $stmt->bindValue(":status", $this->status, \PDO::PARAM_STR);
    return $stmt->execute();
  }

  public function delete(int $id): bool
  {
    $sql = "DELETE FROM `tasks` WHERE `id` = :id";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(":id", $id, \PDO::PARAM_INT);
    return $stmt->execute();
  }

  public function toggleStatus(int $id): bool
  {
    $task = $this->getById($id);
    if (!$task) {
      throw new \Exception("Tâche introuvable");
    }
    $newStatus = $task["status"] === "pending" ? "done" : "pending";
    $sql = "UPDATE tasks SET status = :status WHERE id = :id";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(":status", $newStatus, \PDO::PARAM_STR);
    $stmt->bindValue(":id", $id, \PDO::PARAM_INT);
    return $stmt->execute();
  }
}
