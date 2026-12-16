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

    public function getById($id)
    {
        $categories = $this->fetchAll();

        foreach ($categories as $category) {
            if ($category['id'] == $id) {
                return $category;
            }
        }

        return null;
    }

    public function create($nombre)
    {
        $categories = $this->fetchAll();

        $id = 1;
        foreach ($categories as $category) {
            if ($category['id'] >= $id) {
                $id = $category['id'] + 1;
            }
        }

        $categories[] = array(
            'id' => $id,
            'nombre' => $nombre
        );

        $json = json_encode($categories, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        file_put_contents($this->file, $json);
    }

    public function update($id, $nombre)
    {
        $categories = $this->fetchAll();

        foreach ($categories as $index => $category) {
            if ($category['id'] == $id) {
                $categories[$index]['nombre'] = $nombre;

                $json = json_encode($categories, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                file_put_contents($this->file, $json);

                return;
            }
        }

        throw new Exception('No se encontró la categoría para actualizar.');
    }

    public function delete($id)
    {
        $categories = $this->fetchAll();
        $categoriesRemaining = array();

        foreach ($categories as $category) {
            if ($category['id'] != $id) {
                $categoriesRemaining[] = $category;
            }
        }

        $json = json_encode($categoriesRemaining, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        file_put_contents($this->file, $json);
    }
}
