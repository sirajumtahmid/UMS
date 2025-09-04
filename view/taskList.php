<!DOCTYPE html>
<html>
<head>
    <title>To-Do List</title>
    <link rel="stylesheet" href="/public/style.css">
</head>
<body>
    <h1>Tasks</h1>
    <ul>
        <?php foreach ($tasks as $task): ?>
            <li><?= htmlspecialchars($task['name']) ?></li>
        <?php endforeach; ?>
    </ul>

<form method="POST" action="/MVCWebApp/public/index.php">
        <input type="text" name="task" required>
        <button type="submit">Add Task</button>
    </form>
</body>
</html>