<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Login</h2>

<form method="post">
    <input type="email" name="email" placeholder="Email" required>
    <br><br>

    <input type="password" name="password" placeholder="Password" required>
    <br><br>

    <button name="login">Login</button>
</form>

<p>
    <a href="register.php">Create account</a>
</p>

<?php if(isset($error)) echo "<p>$error</p>"; ?>

</body>
</html>