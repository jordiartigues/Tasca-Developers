<?php

class CategoryModel extends Model
{
    private $file;

    public function __construct()
    {
        $this->file = ROOT_PATH . '/data/categories.json';
    }

    public function fetchAll()
    {
        $json = file_get_contents($this->file);
        return json_decode($json, true);
    }
}
