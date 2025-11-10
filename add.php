<?php
include 'db.php';

if (isset($_POST['submit'])) { 
    $isbn = $_POST['isbn'];
    $title = $_POST['title'];
    $author = $_POST['author'];
    $price = $_POST['price'];
    
    // File Upload Handling
    $image = $_FILES['cover_image']['name'];
    $target = 'uploads/' . basename($image); 
    
    if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $target)) { 
        $sql = "INSERT INTO books (isbn, title, author, price, cover_image) 
                VALUES ('$isbn', '$title', '$author', '$price', '$image')"; 

        if (mysqli_query($conn, $sql)) {
            header('Location: index.php');
            exit;
        } else {
            // Tampilkan error database jika INSERT gagal
            echo 'Gagal menyimpan data ke database. MySQL Error: ' . mysqli_error($conn); 
            
            // Hapus file jika query gagal
            if (file_exists($target)) {
                unlink($target);
            }
        }
    } else {
        echo 'File upload failed! Pastikan folder uploads ada dan memiliki izin tulis.';
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Tambah Buku</title></head>
<body>

<h1>Tambah Buku Baru</h1>

<form method='POST' enctype='multipart/form-data'>
  ISBN: <input type='text' name='isbn' required><br>
  Judul: <input type='text' name='title' required><br>
  Penulis: <input type='text' name='author' required><br>
  Harga: <input type='number' step='0.01' name='price' required><br>
  Cover Image: <input type='file' name='cover_image' required><br>
  <button type='submit' name='submit'>Simpan</button>
</form>

</body>
</html>