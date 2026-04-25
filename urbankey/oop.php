<?php
    include "config.php";
    private $pdo;
    class urbankey{
        function __construct($pdo){
            return $this->pdo=$pdo;
        }
        function registration($name, $email, $password, $role){
            $register = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)";
            $result = $this->pdo->prepare($register);
            $result->execute([
                $name,
                $email,
                $password,
                $role
            ]);
            return $result;
        }
        function login($email, $password){
			$get_account = "SELECT * FROM users WHERE email = ? AND Password = ? ";
            $result = $this->pdo->prepare($get_account);
            $result->execute([
                $email,
                $password
            ]);
			return $result;
		}
    }
?>