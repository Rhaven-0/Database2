<?php
require_once __DIR__ . "/../models/User.php";

class AuthController {

    // LOGIN
    public function login() {
        session_start();

        if(isset($_POST['login'])) {

            $email = $_POST['email'];
            $password = $_POST['password'];

            $userModel = new User();
            $user = $userModel->login($email, $password);

            if($user) {
                $_SESSION['user'] = $user;

                // ROLE-BASED REDIRECT
                if($user['role'] == 'admin') {
                    header("Location: dashboard.php?role=admin");
                } elseif($user['role'] == 'host') {
                    header("Location: dashboard.php?role=host");
                } else {
                    header("Location: dashboard.php?role=tenant");
                }

                exit();
            } else {
                $error = "Invalid login";
            }
        }

        require __DIR__ . "/../views/auth/login.php";
    }

    // REGISTER
    public function register() {
        if(isset($_POST['register'])) {

            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $role = $_POST['role'];

            $userModel = new User();
            $userModel->register($name, $email, $password, $role);

            header("Location: index.php");
            exit();
        }

        require __DIR__ . "/../views/auth/register.php";
    }
}