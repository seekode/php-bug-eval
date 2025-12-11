<!-- $task est de type array et fonctionne bien. Ne pas faire attention au message orange -->
<div class="task-card <?= $task["status"] === "done" ? "task-done" : "" ?>">
    <div class="task-content">
        <h3><?= htmlspecialchars($task["title"]) ?></h3>
        <?php if (!empty($task["description"])): ?>
            <p><?= htmlspecialchars($task["description"]) ?></p>
        <?php endif; ?>
        <span class="task-date">
            Créée le <?= formatDate($task["created_at"], "d/m/Y à H:i") ?>
        </span>
    </div>
    <div class="task-actions">
        <a href="/?action=toggle&id=<?= $task["id"] ?>" class="btn btn-toggle">
            <?= $task["status"] == "pending" ? "Terminer" : "Réouvrir" ?>
        </a>
        <a href="/?action=delete&id=<?= $task[
            "id"
        ] ?>" class="btn btn-delete" onclick="return confirm('Supprimer cette tâche ?')">
            Supprimer
        </a>
    </div>
</div>