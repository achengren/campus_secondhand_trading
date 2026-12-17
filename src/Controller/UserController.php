<?php

namespace App\Controller;

use App\Core\Auth;
use App\Model\User;

class UserController extends Controller
{
    public function loginForm(): void
    {
        if (Auth::userId()) {
            $this->redirect('/');
        }
        $this->render('login', ['page_title' => '登录', 'show_categories' => false, 'hide_header' => true]);
    }

    public function loginSubmit(): void
    {
        if (!Auth::validateCsrf($_POST[Auth::CSRF_FIELD] ?? '')) {
            $this->render('login', ['page_title' => '登录', 'show_categories' => false, 'hide_header' => true, 'error' => 'CSRF 验证失败']);
            return;
        }

        $studentId = trim($_POST['student_id'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($studentId === '' || $password === '') {
            $this->render('login', ['page_title' => '登录', 'show_categories' => false, 'hide_header' => true, 'error' => '学号和密码不能为空']);
            return;
        }

        $user = User::findByStudentId($studentId);

        if (!$user || !Auth::verifyPassword($password, $user['password'])) {
            $this->render('login', ['page_title' => '登录', 'show_categories' => false, 'hide_header' => true, 'error' => '学号或密码错误']);
            return;
        }

        Auth::login((int) $user['id'], $user['name'], $user['phone']);
        $this->redirect('/');
    }

    public function registerForm(): void
    {
        if (Auth::userId()) {
            $this->redirect('/');
        }
        $this->render('register', ['page_title' => '注册', 'show_categories' => false, 'hide_header' => true]);
    }

    public function registerSubmit(): void
    {
        if (!Auth::validateCsrf($_POST[Auth::CSRF_FIELD] ?? '')) {
            $this->render('register', ['page_title' => '注册', 'show_categories' => false, 'hide_header' => true, 'error' => 'CSRF 验证失败']);
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $studentId = trim($_POST['student_id'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';

        if ($name === '' || $studentId === '' || $phone === '' || $password === '') {
            $this->render('register', ['page_title' => '注册', 'show_categories' => false, 'hide_header' => true, 'error' => '所有字段均为必填']);
            return;
        }

        if ($password !== $passwordConfirm) {
            $this->render('register', ['page_title' => '注册', 'show_categories' => false, 'hide_header' => true, 'error' => '两次密码输入不一致']);
            return;
        }

        if (mb_strlen($password) < 6) {
            $this->render('register', ['page_title' => '注册', 'show_categories' => false, 'hide_header' => true, 'error' => '密码至少需要6位']);
            return;
        }

        if (User::existsByStudentId($studentId)) {
            $this->render('register', ['page_title' => '注册', 'show_categories' => false, 'hide_header' => true, 'error' => '该学号已被注册']);
            return;
        }

        if (User::existsByPhone($phone)) {
            $this->render('register', ['page_title' => '注册', 'show_categories' => false, 'hide_header' => true, 'error' => '该手机号已被绑定']);
            return;
        }

        try {
            User::create($studentId, Auth::hashPassword($password), $phone, $name);
            $this->render('register', ['page_title' => '注册', 'show_categories' => false, 'hide_header' => true, 'success' => '注册成功！请登录']);
        } catch (\Exception $e) {
            $this->render('register', ['page_title' => '注册', 'show_categories' => false, 'hide_header' => true, 'error' => '注册失败，请重试']);
        }
    }

    public function logout(): void
    {
        Auth::logout();
        $this->redirect('/user/login');
    }
}
