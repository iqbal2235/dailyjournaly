<?php
$servername = "localhost";
$username = "root";
$password = "";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS webdailyjournal";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully or already exists<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

$conn->select_db("webdailyjournal");

// Create user table
$sql = "CREATE TABLE IF NOT EXISTS user (
    id int(11) NOT NULL AUTO_INCREMENT,
    username varchar(50) NOT NULL,
    password text NOT NULL,
    foto text NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

if ($conn->query($sql) === TRUE) {
    echo "Table 'user' created successfully<br>";
} else {
    echo "Error creating table user: " . $conn->error . "<br>";
}

// Insert default admin user if not exists
$password_md5 = md5('123456');
$check_user = "SELECT * FROM user WHERE username = 'admin'";
$result = $conn->query($check_user);

if ($result->num_rows == 0) {
    $sql = "INSERT INTO user (username, password, foto) VALUES ('admin', '$password_md5', '')";
    if ($conn->query($sql) === TRUE) {
        echo "Default admin user created successfully<br>";
    } else {
        echo "Error creating admin user: " . $conn->error . "<br>";
    }
} else {
    echo "Admin user already exists<br>";
}

// Create article table
$sql = "CREATE TABLE IF NOT EXISTS article (
    id int(11) NOT NULL AUTO_INCREMENT,
    judul text CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
    isi text CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
    gambar text CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
    tanggal datetime DEFAULT NULL,
    username varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

if ($conn->query($sql) === TRUE) {
    echo "Table 'article' created successfully<br>";
} else {
    echo "Error creating table article: " . $conn->error . "<br>";
}

// Insert sample articles
$articles = [
    [1, 'Basketan', 'lorem ipsum', 'basketan.jpg', '2025-12-10 16:12:29', 'admin'],
    [2, 'lari', '----', 'lari.jpg', '2025-12-24 15:51:49', 'admin'],
    [3, 'mantai', '--------', 'mantai.jpg', '2025-12-10 16:16:53', 'admin']
];

foreach ($articles as $article) {
    $id = $article[0];
    $check_article = "SELECT * FROM article WHERE id = $id";
    if ($conn->query($check_article)->num_rows == 0) {
        $stmt = $conn->prepare("INSERT INTO article (id, judul, isi, gambar, tanggal, username) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssss", $article[0], $article[1], $article[2], $article[3], $article[4], $article[5]);
        $stmt->execute();
    }
}
echo "Sample articles check/insert completed<br>";

$conn->close();
?>
