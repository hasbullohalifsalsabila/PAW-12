<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // 1. Ambil nama file cover
    $sql_select = "SELECT cover_image FROM books WHERE id=$id";
    $result_select = mysqli_query($conn, $sql_select);
    $row = mysqli_fetch_assoc($result_select);
    $file_name = $row['cover_image'];
    $file_to_delete = 'uploads/' . $file_name;

    // 2. Hapus record dari database
    $sql_delete = "DELETE FROM books WHERE id=$id";
    if (mysqli_query($conn, $sql_delete)) {
        // 3. Hapus file fisik
        if (!empty($file_name) && file_exists($file_to_delete)) {
            unlink($file_to_delete); 
        }
        header('Location: index.php');
        exit;
    } else {
        echo 'Error deleting record: ' . mysqli_error($conn);
    }
} else {
    header('Location: index.php');
}