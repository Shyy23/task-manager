<?php
class TaskCrud
{
    private $conn;
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function addTask($taskName, $description, $priority, $status, $deadline)
    {
        try {
            $sql = "INSERT INTO tasks (task_name, description, priority, status, deadline) VALUES (:task_name, :description, :priority, :status, :deadline)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':task_name', $taskName);
            $stmt->bindValue(':description', $description);
            $stmt->bindValue(':priority', $priority);
            $stmt->bindValue(':status', $status);
            $stmt->bindValue(':deadline', $deadline);

            if ($stmt->execute()) {
                return [
                    'success' => true,
                    'message' => 'Add Task Successfull'
                ];
            } else {
                $errorInfo = $stmt->errorInfo();
                error_log("Add Task Failed :" . print_r($errorInfo, true));
                return [
                    'success' => false,
                    'message' => 'Add Task Failed'
                ];
            }
        } catch (PDOException $e) {
            error_log("Error PDO: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'System Error'
            ];
        }
    }

    public function getTasks($sort = null, $search = null)
    {


        if ($sort) {
            $sortAsc = $sort == true ? 'ASC' : 'DESC';
            $sql = "SELECT * FROM tasks ORDER BY $sort $sortAsc";
            $stmt = $this->conn->prepare($sql);
        } else if ($search) {
            $sql = "SELECT * FROM tasks WHERE task_name LIKE :searchName OR description LIKE :searchDescription";
            $stmt = $this->conn->prepare($sql);
            $likeSearch = '%' . $search . '%';
            $stmt->bindParam(':searchName', $likeSearch);
            $stmt->bindParam(':searchDescription', $likeSearch);
        } else {
            $sql = "SELECT * FROM tasks";
            $stmt = $this->conn->prepare($sql);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getTasksById($id)
    {
        $sql = "SELECT * FROM tasks WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function deleteTask($id)
    {

        try {
            $sql = "DELETE FROM tasks WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':id', $id);
            if ($stmt->execute()) {
                return [
                    'success' => true,
                    'message' => 'Task berhasil dihapus'
                ];
            } else {
                $errorInfo = $stmt->errorInfo();
                error_log("Gagal menghapus task :" . print_r($errorInfo, true));
                return [
                    'success' => false,
                    'message' => 'Gagal menghapus task'
                ];
            }
        } catch (PDOException $e) {
            error_log("Error PDO: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Terjadi Kesalahan Sistem'
            ];
        }
    }
    public function editTask($taskName, $description, $priority, $status, $deadline, $id)
    {
        try {
            $sql = "UPDATE tasks SET task_name = :task_name, description = :description, priority = :priority, status = :status, deadline = :deadline WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':task_name', $taskName);
            $stmt->bindValue(':description', $description);
            $stmt->bindValue(':priority', $priority);
            $stmt->bindValue(':status', $status);
            $stmt->bindValue(':deadline', $deadline);
            $stmt->bindValue(':id', $id);
            var_dump($stmt);
            if ($stmt->execute()) {
                return [
                    'success' => true,
                    'message' => 'Status buku berhasil diupdate'
                ];
            } else {
                $errorInfo = $stmt->errorInfo();
                error_log("Gagal update status Buku :" . print_r($errorInfo, true));
                return [
                    'success' => false,
                    'message' => 'Gagal update status buku'
                ];
            }
        } catch (PDOException $e) {
            error_log("Error PDO: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Terjadi Kesalahan Sistem'
            ];
        }
    }
}
