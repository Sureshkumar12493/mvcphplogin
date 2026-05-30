<!DOCTYPE html>
<html>
<head><title>Edit User</title></head>
<body>
<h2>Edit User</h2>
<form action="index.php?action=edit&id=<?php echo $user['id']; ?>"
method="POST">
<input type="text" name="name" id="name" value="<?php echo
$user['name']; ?>"><br><br>
<input type="email" name="email" id="email" value="<?php echo
$user['email']; ?>"><br><br>
<button type="submit">Update</button>
<a href="index.php?action=dashboard">Cancel</a>
</form>
<script src="public/js/validation.js"></script>
</body>
</html>