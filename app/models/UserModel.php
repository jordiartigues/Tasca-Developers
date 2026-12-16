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
    public function getById($id)
    {
        $users = $this->fetchAll();

        foreach ($users as $user) {
            if ($user['id'] == $id) {
                return $user;
            }
        }

        return null;
    }

    public function create($name, $surname, $email)
    {
        $users = $this->fetchAll();

        $id = 1;
        foreach ($users as $user) {
            if ($user['id'] >= $id) {
                $id = $user['id'] + 1;
            }
        }

        $users[] = array(
            'id' => $id,
            'name' => $name,
            'surname' => $surname,
            'email' => $email
        );

        $json = json_encode($users, JSON_PRETTY_PRINT);
        file_put_contents($this->file, $json);
    }

    public function update($id, $name, $surname, $email)
    {
        $users = $this->fetchAll();

        foreach ($users as $index => $user) {
            if ($user['id'] == $id) {
                $users[$index]['name'] = $name;
                $users[$index]['surname'] = $surname;
                $users[$index]['email'] = $email;

                $json = json_encode($users, JSON_PRETTY_PRINT);
                file_put_contents($this->file, $json);

                return;
            }
        }

        throw new Exception('No se encontró el usuario para actualizar.');
    }

    public function delete($id)
    {
        $users = $this->fetchAll();
        $usersRemaining = array();

        foreach ($users as $user) {
            if ($user['id'] != $id) {
                $usersRemaining[] = $user;
            }
        }

        $json = json_encode($usersRemaining, JSON_PRETTY_PRINT);
        file_put_contents($this->file, $json);
    }
}
