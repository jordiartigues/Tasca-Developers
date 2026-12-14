<?php

class TaskController extends ApplicationController
{
	public function indexAction()
	{
		$task = new TaskModel();

		$this->view->title = 'Tareas';
		$this->view->tasks = $task->fetchAll();
    }

}
