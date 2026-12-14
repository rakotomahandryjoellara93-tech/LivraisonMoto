<?php
namespace App\Models;

use Flight;

class UserModel
{
    public function authenticate(string $login, string $password): bool
    {
        $sql = "SELECT mot_de_passe
                FROM utilisateur
                WHERE login = :login
                LIMIT 1";

        $stmt = Flight::db()->prepare($sql);
        $stmt->execute(['login' => $login]);

        $user = $stmt->fetch();

        if (!$user) {
            return false;
        }

        return password_verify($password, $user['mot_de_passe']);
    }
}
