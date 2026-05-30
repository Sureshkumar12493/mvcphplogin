<?php
// models/User.php
class User {
private $conn;
private $table_name = "users";
public function __construct($db) {
$this->conn = $db;
}
// Create User
public function register($name, $email, $password) {
$query = "INSERT INTO " . $this->table_name . " (name, email,
password) VALUES (:name, :email, :password)";
$stmt = $this->conn->prepare($query);
$hashed_password = password_hash($password, PASSWORD_BCRYPT);

$stmt->bindParam(":name", $name);
$stmt->bindParam(":email", $email);
$stmt->bindParam(":password", $hashed_password);
return $stmt->execute();
}
// Read/Login Check
public function login($email, $password) {
$query = "SELECT * FROM " . $this->table_name . " WHERE email
= :email LIMIT 0,1";
$stmt = $this->conn->prepare($query);
$stmt->bindParam(":email", $email);
$stmt->execute();
if($stmt->rowCount() > 0) {
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if(password_verify($password, $row['password'])) {
return $row;
}
}
return false;
}
// Read All Users (CRUD - Read)
public function getAllUsers() {
$query = "SELECT id, name, email, created_at FROM " .
$this->table_name;
$stmt = $this->conn->prepare($query);
$stmt->execute();
return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
// Read Single User
public function getUserById($id) {
$query = "SELECT id, name, email FROM " . $this->table_name .
" WHERE id = :id";
$stmt = $this->conn->prepare($query);
$stmt->bindParam(":id", $id);
$stmt->execute();
return $stmt->fetch(PDO::FETCH_ASSOC);
}
// Update User (CRUD - Update)
public function updateUser($id, $name, $email) {
$query = "UPDATE " . $this->table_name . " SET name = :name,
email = :email WHERE id = :id";

$stmt = $this->conn->prepare($query);
$stmt->bindParam(":name", $name);
$stmt->bindParam(":email", $email);
$stmt->bindParam(":id", $id);
return $stmt->execute();
}
// Delete User (CRUD - Delete)
public function deleteUser($id) {
$query = "DELETE FROM " . $this->table_name . " WHERE id =
:id";
$stmt = $this->conn->prepare($query);
$stmt->bindParam(":id", $id);
return $stmt->execute();
}
}
?>
