<?php

namespace managers;

use PDO;
use PDOException;
abstract class AbstractManager
{
    protected PDO $db;

    public function __construct()
    {

        $host = 'localhost';
        $dbname = 'coda_bph_j6_blog';
        $username = 'root';
        $password = 'root';

        try {
            $this->db = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8",
                $username,
                $password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        } catch (PDOException $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }
    }
}