<?php

class TaskModel extends Model
{
    private $file;

    public function __construct()
    {
        $this->file = ROOT_PATH . '/data/tasks.json';
    }

    private function readTasks()
    {
        $content = file_get_contents($this->file);
        $data = json_decode($content);
        return $data;
    }
    private function writeTasks($tasks)
    {

        file_put_contents($this->file, json_encode($tasks, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    public function fetchAll()
    {
        return $this->readTasks();
    }

    public function save($data = array())
    {
        $tasks = $this->readTasks();

        $newId = 1;
        foreach ($tasks as $task) {
            if ($task->id >= $newId) {
                $newId = $task->id + 1;
            }
        }

        $newTask = array(
            'id' => $newId,
            'titulo' => $data['titulo'],
            'descripcion' => $data['descripcion'],
            'estado' => $data['estado'],
            'hora_inicio' => $data['hora_inicio'],
            'hora_fin' => $data['hora_fin'],
            'usuario_id' => $data['usuario_id'],
            'categoria_id' => $data['categoria_id']
        );

        $tasks[] = $newTask;

        $this->writeTasks($tasks);
    }

    public function findById($id)
    {
        $tasks = $this->readTasks();

        foreach ($tasks as $task) {
            if ($task->id == $id) {
                return $task;
            }
        }

        return null;
    }

    public function updateById($id, $data = array())
    {
        $tasks = $this->readTasks();

        foreach ($tasks as $task) {
            if ($task->id == $id) {
                $task->titulo = $data['titulo'];
                $task->descripcion = $data['descripcion'];
                $task->estado = $data['estado'];
                $task->hora_inicio = $data['hora_inicio'];
                $task->hora_fin = $data['hora_fin'];
                $task->usuario_id = $data['usuario_id'];
                $task->categoria_id = $data['categoria_id'];
            }
        }

        $this->writeTasks($tasks);
    }

    public function delete($id)
    {
        $tasks = $this->readTasks();
        $tasksRemaining = array();

        foreach ($tasks as $task) {
            if ($task->id != $id) {
                $tasksRemaining[] = $task;
            }
        }

        $this->writeTasks($tasksRemaining);
    }



}