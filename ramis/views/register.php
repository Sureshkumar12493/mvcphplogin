<!DOCTYPE html>
<html>
<head><title>Register</title></head>
<body>
    <h2>Register</h2>
<form action="index.php?action=register" method="POST">
<input type="text" name="name" id="name" placeholder="Full
Name"><br><br>
<input type="email" name="email" id="email"
placeholder="Email"><br><br>
<input type="password" name="password" id="password"
placeholder="Password"><br><br>
<button type="submit" class="btn btn-success">Register</button>
</form>
<p>Already have an account? <a href="index.php?action=login">Login
here</a></p>
<script src="public/js/validation.js"></script>
</body>
</html>