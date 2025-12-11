<?php

namespace Models;

use Exception;
use PDO;

class Database
{
  protected $db;

  public function __construct()
  {
    try {
      $this->db = new PDO(
        "mysql:host=mysql-con-2;dbname=database;charset=utf8",
        "user",
        "password",
      );
    } catch (Exeption $e) {
      die("Erreur : " . $e->getMessage());
    }
  }

  public function __destruct()
  {
    $this->db = null;
  }
}
