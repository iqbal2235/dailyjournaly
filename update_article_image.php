<?php
include "koneksi.php";

$id = 1;
$gambar = "my_photo.png";

$stmt = $conn->prepare("UPDATE article SET gambar=? WHERE id=?");
$stmt->bind_param("si", $gambar, $id);

if ($stmt->execute()) {
    echo "Article $id updated with image $gambar";
} else {
    echo "Error updating article: " . $conn->error;
}

$conn->close();
?>
