<?php
namespace App\Models;

use App\Core\Model;

class User extends Model
{
    protected static $table = 'users';

    public static function findByEmail($email) {
        $stmt = self::db()->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}
