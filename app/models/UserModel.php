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
}
