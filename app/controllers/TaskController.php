<?php

class TaskController extends ApplicationController
{
	public function indexAction()
	{
		$task = new TaskModel();

		$this->view->title = 'Tareas';
		$this->view->tasks = $task->fetchAll();
    }

		public function createAction()
	{
		$this->view->title = 'Nueva tarea';
	}

	public function storeAction()
	{
		
		$task = new TaskModel();
		$task->save(array(
			'titulo'       => $this->_getParam('titulo', ''),
			'descripcion'  => $this->_getParam('descripcion', ''),
			'estado'       => $this->_getParam('estado', 'pendiente'),
			'hora_inicio'  => $this->_getParam('hora_inicio', ''),
			'hora_fin'     => $this->_getParam('hora_fin', ''),
			'usuario_id'   => 1,
			'categoria_id' => 1
		));

		header('Location: ' . $this->_baseUrl() . '/tasks');
		exit;
	}

		public function showAction()
	{
		$id = $this->_getParam('id');

		$task = new TaskModel();
		$found = $task->findById($id);

		$this->view->title = 'Detalle de la tarea';
		$this->view->task = $found;
	}

	public function editAction()
	{
		$id = $this->_getParam('id');

		$task = new TaskModel();
		$found = $task->findById($id);

		$this->view->title = 'Editar tarea';
		$this->view->task = $found;
	}

	public function updateAction()
	{
		$id = $this->_getParam('id');

		$task = new TaskModel();
		$task->updateById($id, array(
			'titulo'      => $this->_getParam('titulo', ''),
			'descripcion' => $this->_getParam('descripcion', ''),
			'estado'      => $this->_getParam('estado', 'pendiente'),
			'hora_inicio' => $this->_getParam('hora_inicio', ''),
			'hora_fin'    => $this->_getParam('hora_fin', '')
		));

		header('Location: ' . $this->_baseUrl() . '/tasks');
		exit;
	}

	public function deleteAction()
	{
		$id = $this->_getParam('id');

		$task = new TaskModel();
		$task->delete($id);

		header('Location: ' . $this->_baseUrl() . '/tasks');
		exit;
	}


}
