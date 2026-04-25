<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>Register</h2>

<form method="post">

    <input type="text" name="name" placeholder="Name" required>
    <br><br>

    <input type="email" name="email" placeholder="Email" required>
    <br><br>

    <input type="password" name="password" placeholder="Password" required>
    <br><br>

    <select name="role">
        <option value="tenant">Tenant</option>
        <option value="host">Host</option>
    </select>

    <br><br>

    <button name="register">Register</button>
</form>

</body>
</html>