<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;

class AuthController
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    /** 🟢 Register */
  public function register(array $data): void {
    $name = trim($data['name'] ?? '');
    $email = trim($data['email'] ?? '');
    $password = $data['password'] ?? '';

    if (!$name || !$email || !$password) {
        echo json_encode(['status'=>'error','message'=>'All fields are required']);
        return;
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $id = $this->userModel->create($name, $email, $hashed);

    echo json_encode(['status'=>'success','message'=>'User registered','id'=>$id]);
}


    /** 🟢 Login */
  /** 🟢 Login */
public function login(array $data): void
{
    if (empty($data['email']) || empty($data['password'])) {
        $this->error("Email and password are required");
        return;
    }

    $user = $this->userModel->getByEmail($data['email']); // تأكد من استخدام الدالة الصحيحة في User model
    if (!$user || !password_verify($data['password'], $user['password'])) {
        $this->error("Invalid credentials", 401);
        return;
    }

    self::startSessionOnce();
    $_SESSION['user'] = [
        'id'    => $user['id'],
        'email' => $user['email'],
        'role'  => $user['role']
    ];
echo json_encode([
    "status" => "success",
    "message" => "Login successful",
    "user" => [
        'id' => $user['id'],
        'email' => $user['email'],
        'role' => $user['role']
    ]
]);

}


    /** 🟢 Logout */
    public function logout(): void
    {
        self::startSessionOnce();
        session_destroy();
        echo json_encode(["status" => "success", "message" => "Logged out"]);
    }

    /** 🟢 Get Current User */
    public function me(): void
    {
        self::startSessionOnce();
        if (!isset($_SESSION['user'])) {
            $this->error("Unauthorized", 401);
            return;
        }
        echo json_encode(["status" => "success", "user" => $_SESSION['user']]);
    }

    /** Helper: return error response */
    private function error(string $message, int $code = 400): void
    {
        http_response_code($code);
        echo json_encode(["status" => "error", "message" => $message]);
    }

    /** Safe session starter */
    private static function startSessionOnce(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }
}
