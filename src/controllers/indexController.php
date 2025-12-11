<?php

$error = [];
$success = "";
$task = new Models\Task();

// Gestion des actions (toggle, delete)
if (isset($_GET["action"]) && isset($_GET["id"])) {
  $id = $_GET["id"];

  try {
    if ($_GET["action"] === "toggle") {
      $task->toggleStatus($id);
      $success = "Statut de la tâche mis à jour !";
    } elseif ($_GET["action"] = "delete") {
      $task->delete($id);
      $success = "Tâche supprimée !";
    }
  } catch (\Exception $e) {
    $error["action"] = $e->getMessage();
  }
}

// Gestion de l'ajout d'une tâche
if (!empty($_POST)) {
  try {
    $task->setTitle($_POST["title"] ?? "");
  } catch (\Exception $e) {
    $error["title"] = $e->getMessage();
  }

  try {
    $task->setDescription($_POST["description"] ?? null);
  } catch (\Exception $e) {
    $error["description"] = $e->getMessage();
  }

  if (empty($error)) {
    try {
      $task->create();
      $success = "Tâche ajoutée avec succès !";
      $_POST = [];
    } catch (\Exception $e) {
      $error["db"] = "Erreur lors de l'ajout de la tâche";
    }
  }
}

// Récupérer toutes les tâches
$tasks = $task->getAll();

render("index", false, [
  "title" => "Gestionnaire de Tâches",
  "css" => "index",
  "error" => $error,
  "success" => $success,
  "tasks" => $tasks,
]);
