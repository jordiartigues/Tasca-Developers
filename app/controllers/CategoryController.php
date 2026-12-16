<?php

class CategoryController extends ApplicationController
{
    public function indexAction()
    {
        $category = new CategoryModel();
        $this->view->categories = $category->fetchAll();
    }

    public function createAction()
    {
        if ($this->getRequest()->isPost()) {
            $category = new CategoryModel();
            $category->create($this->_getParam('nombre'));

            header('Location: ' . $this->_baseUrl() . '/categories');
            exit;
        }
    }

    public function showAction()
    {
        $categoryModel = new CategoryModel();
        $id = $this->_getParam('id');

        $this->view->category = $categoryModel->getById($id);
    }

    public function editAction()
    {
        $categoryModel = new CategoryModel();
        $id = $this->_getParam('id');

        $this->view->category = $categoryModel->getById($id);
    }

    public function updateAction()
    {
        if (!$this->getRequest()->isPost()) {
            header('Location: ' . $this->_baseUrl() . '/categories');
            exit;
        }

        $categoryModel = new CategoryModel();

        $categoryModel->update(
            $this->_getParam('id'),
            $this->_getParam('nombre')
        );

        header('Location: ' . $this->_baseUrl() . '/categories');
        exit;
    }

    public function deleteAction()
    {
        if ($this->getRequest()->isPost()) {
            $categoryModel = new CategoryModel();
            $categoryModel->delete($this->_getParam('id'));
        }

        header('Location: ' . $this->_baseUrl() . '/categories');
        exit;
    }
}
