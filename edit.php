<?php
include 'db.php';

$id = isset($_GET['id']) ? $_GET['id'] : 0;
$book = null;

// Ambil data buku yang akan diedit
$selectSql = "SELECT * FROM books WHERE id=$id";
$selectResult = mysqli_query($conn, $selectSql);
if (mysqli_num_rows($selectResult) > 0) {
    $book = mysqli_fetch_assoc($selectResult);
} else {
    die('Data buku tidak ditemukan.');
}

if (isset($_POST['submit'])) {
    $isbn = $_POST['isbn'];
    $title = $_POST['title'];
    $author = $_POST['author'];
    $price = $_POST['price'];
    $old_image = $_POST['old_image']; 

    $new_image = $old_image;

    // Cek apakah ada file baru yang diupload
    if (!empty($_FILES['cover_image']['name'])) {
        $image_file = $_FILES['cover_image']['name'];
        $target = 'uploads/' . basename($image_file);
        
        // Coba upload file baru
        if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $target)) {
            $new_image = $image_file;
            // Hapus file lama
            if (!empty($old_image) && file_exists('uploads/' . $old_image)) {
                unlink('uploads/' . $old_image);
            }
        } else {
            die('Gagal mengunggah file baru!');
        }
    }

    // Query UPDATE
    $updateSql = "UPDATE books SET 
                  isbn='$isbn', 
                  title='$title', 
                  author='$author', 
                  price='$price', 
                  cover_image='$new_image' 
                  WHERE id=$id";

    if (mysqli_query($conn, $updateSql)) {
        header('Location: index.php');
        exit;
    } else {
        echo 'Error updating record: ' . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Buku</title></head>
<body>

<h1>Edit Buku: <?php echo htmlspecialchars($book['title']); ?></h1>

<form method='POST' enctype='multipart/form-data'>
  <input type='hidden' name='old_image' value='<?php echo htmlspecialchars($book['cover_image']); ?>'>

  ISBN: <input type='text' name='isbn' value='<?php echo htmlspecialchars($book['isbn']); ?>' required><br>
  Judul: <input type='text' name='title' value='<?php echo htmlspecialchars($book['title']); ?>' required><br>
  Penulis: <input type='text' name='author' value='<?php echo htmlspecialchars($book['author']); ?>' required><br>
  Harga: <input type='number' step='0.01' name='price' value='<?php echo htmlspecialchars($book['price']); ?>' required><br>
  
  <p>Cover Saat Ini: 
    <img src='uploads/<?php echo htmlspecialchars($book['cover_image']); ?>' width='80'>
  </p>
  Cover Baru (Ganti): <input type='file' name='cover_image'><br>
  
  <button type='submit' name='submit'>Simpan Perubahan</button>
  <a href="index.php">Batal</a>
</form>

</body>
</html>