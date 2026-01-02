
<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<style>
body { font-family: Arial; background:#f4e9d8; display:flex; justify-content:center; align-items:center; height:100vh; }
form { background:white; padding:25px; border-radius:8px; width:300px; box-shadow:0 4px 12px rgba(0,0,0,0.2); }
input { width:100%; padding:10px; margin-bottom:12px; border-radius:6px; border:1px solid #aaa; }
button { width:100%; padding:10px; background:#b8860b; border:none; color:white; border-radius:6px; cursor:pointer; }
button:hover { background:#a5790a; }
</style>
</head>
<body>

<form action="login_check.php" method="POST">
<h3 style="text-align:center; margin-bottom:15px;">Admin Login</h3>
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
</form>

</body>
</html>
