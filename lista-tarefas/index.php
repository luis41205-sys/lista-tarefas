<?php
$db_host = '127.0.0.1';
$db_port = '3306';
$db_name = 'todo_app';
$db_user = 'root';
$db_pass = '';

try {
    $pdo = new PDO("mysql:host=$db_host;port=$db_port", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$db_name`");
    $pdo->exec("CREATE TABLE IF NOT EXISTS tasks (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        is_done TINYINT(1) NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
} catch (Exception $e) {
    die("Erro: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $stmt = $pdo->prepare("INSERT INTO tasks (title, description) VALUES (?, ?)");
        $stmt->execute([$_POST['title'], $_POST['description']]);
        exit('OK');
    }
    if ($_POST['action'] === 'toggle') {
        $stmt = $pdo->prepare("UPDATE tasks SET is_done = NOT is_done WHERE id=?");
        $stmt->execute([(int)$_POST['id']]);
        exit('OK');
    }
    if ($_POST['action'] === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM tasks WHERE id=?");
        $stmt->execute([(int)$_POST['id']]);
        exit('OK');
    }
}

$stmt = $pdo->query("SELECT * FROM tasks ORDER BY created_at DESC");
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Tarefas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4 text-center">Lista de Tarefas</h2>
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form id="taskForm">
                <div class="mb-3">
                    <input type="text" class="form-control" name="title" placeholder="Título" required>
                </div>
                <div class="mb-3">
                    <textarea class="form-control" name="description" placeholder="Descrição"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Adicionar</button>
            </form>
        </div>
    </div>
    <ul class="list-group">
        <?php foreach ($tasks as $t): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <input type="checkbox" class="form-check-input me-2 toggle" data-id="<?= $t['id'] ?>" <?= $t['is_done'] ? 'checked' : '' ?>>
                    <span class="<?= $t['is_done'] ? 'text-decoration-line-through text-muted' : '' ?>">
                        <?= htmlspecialchars($t['title']) ?>
                    </span>
                    <small class="d-block text-muted"><?= htmlspecialchars($t['description']) ?></small>
                </div>
                <button class="btn btn-danger btn-sm delete" data-id="<?= $t['id'] ?>">Excluir</button>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
<script>
$(function(){
    $('#taskForm').submit(function(e){
        e.preventDefault();
        $.post('', $(this).serialize()+'&action=add', function(){location.reload();});
    });
    $('.toggle').change(function(){
        $.post('', {action:'toggle', id:$(this).data('id')}, function(){location.reload();});
    });
    $('.delete').click(function(){
        if(confirm('Excluir tarefa?')){
            $.post('', {action:'delete', id:$(this).data('id')}, function(){location.reload();});
        }
    });
});
</script>
</body>
</html>
