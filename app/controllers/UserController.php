<?php

class UserController extends ApplicationController
{
    public function indexAction()
    {
        $user = new UserModel();
        $this->view->users = $user->fetchAll();
    }
    public function createAction()
    {
        if ($this->getRequest()->isPost()) {
            $user = new UserModel();

            $user->create(
                $this->_getParam('name'),
                $this->_getParam('surname'),
                $this->_getParam('email')
            );

            header('Location: ' . $this->_baseUrl() . '/users');
            exit;
        }
    }
    public function editAction()
    {
        $userModel = new UserModel();
        $id = $this->_getParam('id');

        $this->view->user = $userModel->getById($id);
    }

    public function updateAction()
    {
        if (!$this->getRequest()->isPost()) {
            header('Location: ' . $this->_baseUrl() . '/users');
            exit;
        }

        $userModel = new UserModel();

        $userModel->update(
            $this->_getParam('id'),
            $this->_getParam('name'),
            $this->_getParam('surname'),
            $this->_getParam('email')
        );

        header('Location: ' . $this->_baseUrl() . '/users');
        exit;
    }

    public function showAction()
    {
        $userModel = new UserModel();
        $id = $this->_getParam('id');

        $this->view->user = $userModel->getById($id);
    }

    public function deleteAction()
    {
        if ($this->getRequest()->isPost()) {
            $userModel = new UserModel();
            $userModel->delete($this->_getParam('id'));
        }

        header('Location: ' . $this->_baseUrl() . '/users');
        exit;
    }
    public function tasksAction()
    {
        $id = $this->_getParam('id');

        $userModel = new UserModel();
        $user = $userModel->getById($id);
        $this->view->user = $user;

        $userTasks = array();

        if ($user !== null) {
            $taskModel = new TaskModel();

            foreach ($taskModel->fetchAll() as $task) {
                if ($task->usuario_id == $user['id']) {
                    $userTasks[] = $task;
                }
            }
        }

        $this->view->tasks = $userTasks;
    }
}
