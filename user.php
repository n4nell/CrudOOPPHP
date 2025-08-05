<?php
include("db.php");

class User extends DB {
    private $connection;

    public function __construct($hostname, $username, $password, $database)
    {
        parent::__construct($hostname, $username, $password, $database);
        $this->connection = $this->connect(); 
    }

    public function getAll()
    {
        return $this->connection->query("SELECT * FROM users")->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id)
    {
        return $this->connection->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();
    }

    public function create($data)
    {
        $name = $data['name'];
        $username = $data['username'];
        $password = $data['password'];
        return $this->connection->query("INSERT INTO users (name, username, password) VALUES ('$name', '$username', '$password')");
    }

    public function delete($id)
    {
        return $this->connection->query("DELETE FROM users WHERE id=$id");
    }

    public function update($data)
    {
        $id = $data['id'];
        $name = $data['name'];
        $username = $data['username'];
        $password = $data['password'];
        return $this->connection->query("UPDATE users SET name='$name', username='$username', password='$password' WHERE id=$id");
    }

    public function read($id)
    {
        return $this->getById($id);
    }
}
?>