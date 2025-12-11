<?php ob_start(); ?>

<div class="container">
    <h1>Gestionnaire de Tâches</h1>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if (!empty($error["action"])): ?>
        <div class="alert alert-error"><?= htmlspecialchars(
                                            $error["action"],
                                        ) ?></div>
    <?php endif; ?>

    <!-- Formulaire d'ajout -->
    <div class="form-card">
        <h2>Ajouter une tâche</h2>
        <form method="POST" action="/">
            <div class="form-group">
                <label for="title">Titre *</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="<?= htmlspecialchars($_POST["title"] ?? "") ?>"
                    placeholder="Entrez le titre de la tâche">
                <?php if (!empty($error["title"])): ?>
                    <span class="error"><?= htmlspecialchars(
                                            $error["title"],
                                        ) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    placeholder="Entrez une description (optionnel)"><?= htmlspecialchars($_POST["description"] ?? "") ?></textarea>
                <?php if (!empty($error["description"])): ?>
                    <span class="error"><?= htmlspecialchars(
                                            $error["description"],
                                        ) ?></span>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary">Ajouter la tâche</button>
        </form>
    </div>

    <!-- Liste des tâches -->
    <div class="tasks-list">
        <h2>Mes tâches (<?= count($tasks) ?>)</h2>

        <?php if (empty($tasks)): ?>
            <p class="no-tasks">Aucune tâche pour le moment. Ajoutez-en une !</p>
        <?php else: ?>
            <?php foreach ($tasks as $task): ?>
                <?php component("task-card", ["task" => $task]); ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
render("default", true, [
    "title" => 'Index',
    "css" => 'index',
    "content" => $content,
]);

?>