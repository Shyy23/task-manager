<?php
session_start();
require_once __DIR__ . '/config/koneksi.php';
require __DIR__ . '/class/TaskCrud.php';
require __DIR__ . '/class/Login.php';

$sort = $_GET['sortBy'] ?? null;
$login = new Login($conn);
if ($sort) {
    $sort = trim($sort);
    if ($sort === '') {
        $sort = null;
    }
}

$search = $_GET['search'] ?? null;
if ($search) {
    $search = trim($search);
    if ($search === '') {
        $search = null;
    }
}

$crud = new TaskCrud($conn);
$tasks = $crud->getTasks($sort, $search);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete-task'])) {
        $id = $_POST['id'];
        $result = $crud->deleteTask($id);
        if ($result['success']) {
            $_SESSION['success'] = $result['message'];
        } else {
            $_SESSION['error'] = $result['message'];
        }

        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
    if (isset($_POST['logout'])) {

        if ($login->logout()) {
            header('Location: auth/login.php');
            exit;
        }
    }
}

?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styles/style.css?v=<?= filemtime('styles/style.css') ?>">

</head>

<body>
    <header class="header">

        <h1 class="title">Task Manager</h1>
        <!-- Logout Button -->
        <form action="" method="POST">
            <button
                class="btn btn-logout"
                name="logout"
                type="submit"
                onclick="return confirm('Yakin anda ingin logout?')">
                <span class="">Logout</span>
            </button>
        </form>
    </header>
    <main class="main">

        <?php if (isset($_SESSION['success'])) : ?>
            <div class="notif success">
                <p><?= $_SESSION['success'] ?></p>
            </div>
        <?php
            unset($_SESSION['success']);
        endif; ?>
        <?php if (isset($_SESSION['error'])) : ?>
            <div class="notif error">
                <p><?= $_SESSION['error'] ?></p>
            </div>
        <?php
            unset($_SESSION['error']);
        endif; ?>

        <a href="./form/add.php" class="btn add-btn">Add Task +</a>
        <form action="" method="get" class="search-form">
            <input type="search" name="search" placeholder="Cari Tugas atau deskripsi" required>
            <button type="submit" class="btn search-btn">Cari</button>
        </form>
        <div class="sort-group">
            Sort By
            <form action="" method="get">
                <button type="submit" name="sortBy" value="priority">Priority</button>
                <button type="submit" name="sortBy" value="created_at">Created At</button>
                <button type="submit" name="sortBy" value="deadline">Deadline</button>
            </form>

        </div>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Tugas</th>
                    <th>Deskripsi</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                    <th>tanggal jatuh tempo</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($tasks)) : ?>
                    <?php $no = 0 ?>
                    <?php foreach ($tasks as $task) :
                        $no++;

                        $priority = '';
                        switch ($task['priority']) {
                            case '1':
                                $priority = 'Urgent Important';
                                break;
                            case '2':
                                $priority = 'Important Not Urgent';
                                break;
                            case '3':
                                $priority = 'Urgent Not Important';
                                break;
                            case '4':
                                $priority = 'Not Urgent Not Important';
                                break;
                            default:
                                $priority = 'Tanpa Status';
                                break;
                        }
                    ?>
                        <tr>
                            <td class="<?= $task['status'] == 1 ? 'completed' : '' ?>"><?= htmlspecialchars($no) ?></td>
                            <td class="<?= $task['status'] == 1 ? 'completed' : '' ?>"><?= htmlspecialchars($task['task_name']) ?></td>
                            <td class="<?= $task['status'] == 1 ? 'completed' : '' ?>"><?= htmlspecialchars($task['description']) ?></td>
                            <td class="<?= $task['status'] == 1 ? 'completed' : '' ?>"><?= htmlspecialchars($priority) ?></td>
                            <td class="<?= $task['status'] == 1 ? 'completed' : '' ?>"><?= htmlspecialchars($task['status'] == 1 ? 'completed' : 'pending') ?></td>
                            <td class="<?= $task['status'] == 1 ? 'completed' : '' ?>"><?= date('y-m-d H:i', strtotime($task['deadline'])) ?></td>
                            <td class="action">
                                <div class="action-group">
                                    <form action="" method="post">
                                        <input type="hidden" name="id" value="<?= $task['id'] ?>">
                                        <button type="submit" name="delete-task" class="btn delete-btn" onclick="return confirm('Apakah anda yakin ingin menghapus tugas <?= $task['task_name'] ?> ?')">hapus</button>
                                    </form>
                                    <a href="./form/edit.php?id=<?= $task['id'] ?>" class="btn edit-btn green">Edit</a>
                                </div>

                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
        <img src="assets/img/aquavalor.png" class="logo" alt="logo">
    </main>
</body>

</html>