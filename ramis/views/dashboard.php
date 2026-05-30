<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
<h2>Welcome, <?php echo $_SESSION['user_name']; ?>!</h2>
        <a href="index.php?action=logout">Logout</a>
                    <h3>Registered Users (CRUD Operations)</h3>
<table border="1" cellpadding="10" class="text-info">
<tr>
<th>ID</th><th>Name</th><th>Email</th><th>Actions</th>
</tr>
<?php foreach ($users as $user): ?>
<tr>
<td><?php echo $user['id']; ?></td>
<td><?php echo $user['name']; ?></td>
<td><?php echo $user['email']; ?></td>
<td>
<a href="index.php?action=edit&id=<?php echo
$user['id']; ?>">Edit</a> |
<a href="index.php?action=delete&id=<?php echo
$user['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
</td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>