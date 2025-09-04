<?php
require_once __DIR__ . '/../model/TaskModel.php';

class TaskController {
    private $model;

    public function __construct($db) {
        $this->model = new TaskModel($db);
    }

    public function handleRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['task'])) {
            $this->model->addTask($_POST['task']);
        }

        $tasks = $this->model->getTasks();
        include __DIR__ . '/../view/taskList.php';
    }
}
?>