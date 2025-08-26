<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller
{
    // تسجيل حساب جديد
    public function register($req, $res) {
        $name = $req->input('name');
        $email = $req->input('email');
        $password = $req->input('password');

        // التحقق من البريد إذا كان موجود
        if (User::findByEmail($email)) {
            return $res->json(['error' => 'Email already registered'], 400);
        }

        // تشفير كلمة المرور
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => $hashedPassword,
            'role' => 'user'
        ]);

        return $res->json(['message' => 'User registered successfully', 'user' => $user], 201);
    }

    // تسجيل الدخول
    public function login($req, $res) {
        $email = $req->input('email');
        $password = $req->input('password');

        $user = User::findByEmail($email);
        if (!$user || !password_verify($password, $user['password'])) {
            return $res->json(['error' => 'Invalid credentials'], 401);
        }

        // توليد توكن (مؤقتًا نستعمل Session)
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        return $res->json([
            'message' => 'Login successful',
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'role' => $user['role']
            ]
        ]);
    }

    // تسجيل الخروج
    public function logout($req, $res) {
        session_destroy();
        return $res->json(['message' => 'Logged out successfully']);
    }
}
