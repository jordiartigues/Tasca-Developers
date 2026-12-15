<?php

class UserController extends ApplicationController
{
    public function indexAction()
    {
        $user = new UserModel();
        $this->view->users = $user->fetchAll();
    }
}
