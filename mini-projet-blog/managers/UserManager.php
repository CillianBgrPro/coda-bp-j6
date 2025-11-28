<?php

namespace managers;


use User;
use PDO;
use DateTime;

class UserManager extends AbstractManager
{
    public function __construct()
    {
        parent::__construct();
    }

    public function findAll(): array
    {
        $query = $this->db->query("SELECT * FROM users");
        $usersData = $query->fetchAll();

        $users = [];
        foreach ($usersData as $userData) {
            $user = new User(
                $userData['username'],
                $userData['email'],
                $userData['password'],
                $userData['role'],
                new DateTime($userData['created_at'])
            );
            $user->setId($userData['id']);
            $users[] = $user;
        }

        return $users;
    }

    public function findOne(int $id): ?User
    {
        $query = $this->db->prepare("SELECT * FROM users WHERE id = :id");
        $query->execute(['id' => $id]);
        $userData = $query->fetch();

        if (!$userData) {
            return null;
        }

        $user = new User(
            $userData['username'],
            $userData['email'],
            $userData['password'],
            $userData['role'],
            new DateTime($userData['created_at'])
        );
        $user->setId($userData['id']);

        return $user;
    }

    public function create(User $user): void
    {
        $query = $this->db->prepare(
            "INSERT INTO users (username, email, password, role, created_at) 
             VALUES (:username, :email, :password, :role, :created_at)"
        );

        $query->execute([
            'username' => $user->getUsername(),
            'email' => $user->getEmail(),
            'password' => $user->getPassword(),
            'role' => $user->getRole(),
            'created_at' => $user->getCreatedAt()->format('Y-m-d H:i:s')
        ]);

        $user->setId((int)$this->db->lastInsertId());
    }

    public function update(User $user): void
    {
        $query = $this->db->prepare(
            "UPDATE users 
             SET username = :username, 
                 email = :email, 
                 password = :password, 
                 role = :role, 
                 created_at = :created_at 
             WHERE id = :id"
        );

        $query->execute([
            'id' => $user->getId(),
            'username' => $user->getUsername(),
            'email' => $user->getEmail(),
            'password' => $user->getPassword(),
            'role' => $user->getRole(),
            'created_at' => $user->getCreatedAt()->format('Y-m-d H:i:s')
        ]);
    }

    public function delete(int $id): void
    {
        $query = $this->db->prepare("DELETE FROM users WHERE id = :id");
        $query->execute(['id' => $id]);
    }
}