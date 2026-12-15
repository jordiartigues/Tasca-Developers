<?php

class UserModel extends Model
{
    protected $file;

    public function __construct()
    {
        $this->file = ROOT_PATH . '/data/users.json';
    }

    public function fetchAll()
    {
        $json = file_get_contents($this->file);
        return json_decode($json, true);
    }

}