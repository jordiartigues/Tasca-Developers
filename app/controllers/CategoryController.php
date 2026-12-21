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
        $category = new CategoryModel();

        if ($this->getRequest()->isPost()) {
            $category->create(
                $this->_getParam('nombre'),
                $this->_getParam('color')
            );

            header('Location: ' . $this->_baseUrl() . '/categories');
            exit;
        }

        $this->view->colors = $category->colors();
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
        $this->view->colors = $categoryModel->colors();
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
            $this->_getParam('nombre'),
            $this->_getParam('color')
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
