<?php
// config/database.php
class Database {
private $host = "localhost";
private $db_name = "student";
private $username = "root";
private $password = "";
public $conn;
public function getConnection() {
$this->conn = null;
try {
$this->conn = new PDO("mysql:host=" . $this->host .
";dbname=" . $this->db_name, $this->username, $this->password);
$this->conn->setAttribute(PDO::ATTR_ERRMODE,
PDO::ERRMODE_EXCEPTION);
} catch(PDOException $exception) {
echo "Connection error: " . $exception->getMessage();
}
return $this->conn;
}
}
?>
<html>
    <head>
    bootstrap-5.3.3-dist
    <link rel="stylesheet" href="bootstrap-5.3.3-dist\css\bootstrap.min.css">
  <link rel="stylesheet" href="bootstrap-5.3.3-dist\css\bootstrap-grid.css">
  <link rel="stylesheet" href="bootstrap-5.3.3-dist\css\bootstrap-grid.min.css">
  <link rel="stylesheet" href="bootstrap-5.3.3-dist\css\bootstrap-reboot.css">
  <link rel="stylesheet" href="bootstrap-5.3.3-dist\css\bootstrap-reboot.min.css">

  <script src="bootstrap-5.3.3-dist\js\bootstrap.bundle.js"></script>
  <script src="bootstrap-5.3.3-dist\js\bootstrap.bundle.min.js"></script>
  <script src="bootstrap-5.3.3-dist\js\bootstrap.js"></script>
  <script src="bootstrap-5.3.3-dist\js\bootstrap.min.js"></script>
    </head>
    <body></body>

</html>
<?php
?>