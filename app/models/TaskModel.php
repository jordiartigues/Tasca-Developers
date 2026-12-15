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

    public function fetchAll()
    {
        return $this->readTasks();
    }
}