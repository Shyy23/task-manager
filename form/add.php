<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
require __DIR__ . '/../class/TaskCrud.php';

$crud = new TaskCrud($conn);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add-task'])) {
        $taskName = $_POST['task_name'];
        $description = $_POST['description'];
        $priority = $_POST['priority'];
        $status = $_POST['status'];
        $deadline = $_POST['deadline'];
        $result = $crud->addTask($taskName, $description, $priority, $status, $deadline);
        if ($result['success']) {
            $_SESSION['success'] = $result['message'];
        } else {
            $_SESSION['error'] = $result['message'];
        }
        header('Location: ./../index.php');
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Task</title>
    <link rel="stylesheet" href="../styles/style.css?v=<?= filemtime('../styles/style.css') ?>">
    <link rel="stylesheet" href="../styles/form.css?v=<?= filemtime('../styles/form.css') ?>">
</head>

<body>
    <main class="main">
        <div class="card">
            <h1>Add Task</h1>
            <form action="" method="post" class="add-form">
                <div class="input-group">
                    <label for="task_name">Task Name</label>
                    <input type="text" id="task_name" name="task_name" placeholder="Input a task name" required>
                </div>
                <div class="input-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" placeholder="Input your task description" required></textarea>
                </div>
                <div class="input-group">
                    <label for="priority">Priority</label>
                    <select name="priority" id="priority" required>
                        <option value="1">Urgent Important</option>
                        <option value="2">Important Not Urgent</option>
                        <option value="3">Urgent Not Important</option>
                        <option value="4">Not Urgent Not Important</option>
                    </select>
                </div>
                <div class="input-group">
                    <label for="status">Status</label>
                    <select name="status" id="status" required>
                        <option value="0" selected>Pending</option>
                        <option value="1">Completed</option>
                    </select>
                </div>
                <div class="input-group">
                    <label for="deadline">Deadline</label>
                    <input type="date" name="deadline" id="deadline">
                </div>
                <button type="submit" name="add-task">
                    Add +
                </button>
            </form>
        </div>
    </main>
</body>

</html>