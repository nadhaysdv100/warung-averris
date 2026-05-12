<?php
include '../connection.php';

if (isset($_GET['aksi'])) {

    $aksi = $_GET['aksi'];

    // INSERT
    if ($aksi == 'insert') {

        $nama_role = $_POST['nama_role'];

        insertRole($conn, $nama_role);

    // EDIT
    } elseif ($aksi == 'edit') {

        $id = $_GET['id'];

        $data = showDataEditRole($conn, $id);

    // UPDATE
    } elseif ($aksi == 'update') {

        $id = $_POST['id'];
        $nama_role = $_POST['nama_role'];

        updateRole($conn, $nama_role, $id);

    // DELETE
    } elseif ($aksi == 'delete') {

        $id = $_GET['id'];

        deleteRole($conn, $id);
    }
}

// READ
function readRole($conn)
{
    $query = "SELECT * FROM role";

    return $conn->query($query);
}

// INSERT
function insertRole($conn, $nama_role)
{
    $query = "INSERT INTO role (nama_role)
              VALUES ('$nama_role')";

    if ($conn->query($query)) {

        header("Location: index.php");
        exit;

    } else {

        echo "Gagal insert data";
    }
}

// SHOW DATA EDIT
function showDataEditRole($conn, $id)
{
    $query = "SELECT * FROM role WHERE id='$id'";

    return $conn->query($query)->fetch_assoc();
}

// UPDATE
function updateRole($conn, $nama_role, $id)
{
    $query = "UPDATE role
              SET nama_role='$nama_role'
              WHERE id='$id'";

    if ($conn->query($query)) {

        header("Location: index.php");
        exit;

    } else {

        echo "Gagal update data";
    }
}

// DELETE
function deleteRole($conn, $id)
{
    $query = "DELETE FROM role WHERE id='$id'";

    if ($conn->query($query)) {

        header("Location: index.php");
        exit;

    } else {

        echo "Gagal hapus data";
    }
}
?>