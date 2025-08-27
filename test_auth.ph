<?php
// تضمين نفس autoload الموجود في index.php
require_once __DIR__ . '/index.php'; // هذا سيضمن تحميل Autoload وكل الـ classes

use App\Controllers\AuthController;

// ----------------------
// دوال الاختبار
function testRegister(array $data) {
    $auth = new AuthController();

    // إنشاء مستخدم مباشرة عبر userModel
    $hashed = password_hash($data['password'], PASSWORD_DEFAULT);
    $id = $auth->userModel->create($data['name'], $data['email'], $hashed);

    echo "----- REGISTER -----\n";
    echo json_encode(["status"=>"success","message"=>"User registered","id"=>$id])."\n";
}

function testLogin(array $data) {
    $auth = new AuthController();
    $user = $auth->userModel->getByEmail($data['email']);

    echo "\n----- LOGIN -----\n";
    if (!$user || !password_verify($data['password'], $user['password'])) {
        echo json_encode(["status"=>"error","message"=>"Invalid credentials"])."\n";
        return;
    }
    echo json_encode(["status"=>"success","message"=>"Login successful","user"=>$user])."\n";
}

function testGetUser(int $id) {
    $auth = new AuthController();
    $user = $auth->userModel->getById($id);

    echo "\n----- GET USER -----\n";
    if ($user) {
        echo json_encode(["status"=>"success","data"=>$user])."\n";
    } else {
        echo json_encode(["status"=>"error","message"=>"User not found"])."\n";
    }
}

// ----------------------
// تجربة التسجيل
testRegister([
    "name" => "Aya Basher",
    "email" => "aya@example.com",
    "password" => "123456"
]);

// تجربة تسجيل الدخول
testLogin([
    "email" => "aya@example.com",
    "password" => "123456"
]);

// تجربة جلب بيانات المستخدم
testGetUser(1);
