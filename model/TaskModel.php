<?php
class TaskModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getTasks() {
        $stmt = $this->conn->prepare("SELECT * FROM tasks");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addTask($task) {
        $stmt = $this->conn->prepare("INSERT INTO tasks (name) VALUES (?)");
        return $stmt->execute([$task]);
    }
}
?>