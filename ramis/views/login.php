<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<body>
<h2>Login</h2>
<form action="index.php?action=login" method="POST">
<input type="email" name="email" id="email"
placeholder="Email"><br><br>
<input type="password" name="password" id="password"
placeholder="Password"><br><br>
<button type="submit" class="btn btn-success">Login</button>
</form>
<p>Don't have an account? <a
href="index.php?action=register">Register here</a></p>
<script src="public/js/validation.js"></script>
</body>
</html>