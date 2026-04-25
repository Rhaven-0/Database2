<?php
    include "/config/config.php";
    include "oop.php";
    session_start();
    $pdo = new PDO;
    $urbankey = new urbankey();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method = 'post'>
        <table>
            <tr>
                <td>
                    <input type = 'text' name = 'username'>
                </td>
            </tr>
            <tr>
                <td>
                    <input type = 'text' name = 'password'>
                </td>
            </tr>
            <tr>
                <td>
                    <button name ='login'>Login</button>
                </td>
            </tr>
        </table>
    </form>
</body> iyot
</html>

<?php
    if(isset($_POST['login'])){
        $_SESSION["username"] = $_POST['username'];
        $_SESSION["password"] = $_POST['password'];
        $result = $urbankey->login($_SESSION["username"], $_SESSION["password"]);
        if($result->rowCount() > 0){
            echo "Login successful";
            header("Location: dashboard.php");
        }
        else{
            echo "Login failed";
        }
    }
?>