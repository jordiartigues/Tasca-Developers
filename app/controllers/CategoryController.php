<?php

class CategoryController extends ApplicationController
{
    public function indexAction()
    {
        $category = new CategoryModel();
        $this->view->categories = $category->fetchAll();
    }
}
