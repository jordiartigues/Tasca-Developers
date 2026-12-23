<?php

class TaskController extends ApplicationController
{
	public function indexAction()
	{
		$task = new TaskModel();
		$user = new UserModel();
		$category = new CategoryModel();

		$userNames = array();
		foreach ($user->fetchAll() as $u) {
			$userNames[$u['id']] = $u['name'] . ' ' . $u['surname'];
		}

		$categoryNames = array();
		$categoryColors = array();
		foreach ($category->fetchAll() as $c) {
			$categoryNames[$c['id']] = $c['nombre'];
			$categoryColors[$c['id']] = '#e5e7eb';
			if (isset($c['color'])) {
				$categoryColors[$c['id']] = $c['color'];
			}
		}

		$this->view->title = 'Tareas';
		$this->view->tasks = $task->fetchAll();
		$this->view->userNames = $userNames;
		$this->view->categoryNames = $categoryNames;
		$this->view->categoryColors = $categoryColors;
	}

	public function createAction()
	{

		$user = new UserModel();
		$category = new CategoryModel();

		$this->view->title = 'Nueva tarea';
		$this->view->users = $user->fetchAll();
		$this->view->categories = $category->fetchAll();

	}

	public function storeAction()
	{

		$task = new TaskModel();
		$task->save(array(
			'titulo' => $this->_getParam('titulo', ''),
			'descripcion' => $this->_getParam('descripcion', ''),
			'estado' => $this->_getParam('estado', 'pendiente'),
			'hora_inicio' => $this->_getParam('hora_inicio', ''),
			'hora_fin' => $this->_getParam('hora_fin', ''),
			'usuario_id' => (int) $this->_getParam('usuario_id', 0),
			'categoria_id' => (int) $this->_getParam('categoria_id', 0)
		));

		header('Location: ' . $this->_baseUrl() . '/tasks');
		exit;
	}

	public function showAction()
	{
		$id = $this->_getParam('id');

		$task = new TaskModel();
		$user = new UserModel();
		$category = new CategoryModel();

		$found = $task->findById($id);

		$userName = 'Sin usuario';
		foreach ($user->fetchAll() as $u) {
			if ($u['id'] == $found->usuario_id) {
				$userName = $u['name'] . ' ' . $u['surname'];
			}
		}

		$categoryName = 'Sin categoría';
		$categoryColor = '#e5e7eb';
		foreach ($category->fetchAll() as $c) {
			if ($c['id'] == $found->categoria_id) {
				$categoryName = $c['nombre'];
				$categoryColor = $c['color'];
			}
		}

		$this->view->title = 'Detalle de la tarea';
		$this->view->task = $found;
		$this->view->userName = $userName;
		$this->view->categoryName = $categoryName;
		$this->view->categoryColor = $categoryColor;
	}

	public function editAction()
	{
		$id = $this->_getParam('id');

		$task = new TaskModel();
		$user = new UserModel();
		$category = new CategoryModel();
		$found = $task->findById($id);

		$this->view->title = 'Editar tarea';
		$this->view->task = $found;
		$this->view->users = $user->fetchAll();
		$this->view->categories = $category->fetchAll();
	}

	public function updateAction()
	{
		$id = $this->_getParam('id');

		$task = new TaskModel();
		$task->updateById($id, array(
			'titulo' => $this->_getParam('titulo', ''),
			'descripcion' => $this->_getParam('descripcion', ''),
			'estado' => $this->_getParam('estado', 'pendiente'),
			'hora_inicio' => $this->_getParam('hora_inicio', ''),
			'hora_fin' => $this->_getParam('hora_fin', ''),
			'usuario_id' => (int) $this->_getParam('usuario_id', 0),
			'categoria_id' => (int) $this->_getParam('categoria_id', 0)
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
