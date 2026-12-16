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
}
