<?php include('action.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Product</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', sans-serif;
}

body {
    height: 100vh;
    background: radial-gradient(circle at top left, #0f2027, #203a43, #2c5364);
    display: flex;
    justify-content: center;
    align-items: center;
}

/* CONTAINER GLASS */
.container {
    width: 95%;
    max-width: 500px;
    padding: 30px;
    border-radius: 25px;

    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(25px);

    border: 1px solid rgba(255,255,255,0.15);
    box-shadow: 
        0 10px 40px rgba(0,0,0,0.4),
        inset 0 0 20px rgba(255,255,255,0.05);

    color: white;
}

/* TITLE */
h1 {
    text-align: center;
    margin-bottom: 25px;
    font-weight: 600;
}

/* INPUT GROUP */
.form-group {
    margin-bottom: 18px;
    display: flex;
    flex-direction: column;
}

label {
    margin-bottom: 6px;
    font-size: 14px;
    color: rgba(255,255,255,0.7);
}

/* INPUT STYLE */
input, select {
    padding: 10px 12px;
    border-radius: 10px;
    border: none;
    outline: none;

    background: rgba(255,255,255,0.1);
    color: white;

    backdrop-filter: blur(10px);
    transition: 0.3s;
}

input:focus, select:focus {
    background: rgba(255,255,255,0.2);
    box-shadow: 0 0 10px rgba(0, 200, 255, 0.5);
}

/* BUTTON */
button {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 12px;

    background: linear-gradient(135deg, #00c6ff, #0072ff);
    color: white;

    font-size: 15px;
    cursor: pointer;

    box-shadow: 0 5px 20px rgba(0, 114, 255, 0.4);
    transition: 0.3s;
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0, 114, 255, 0.6);
}

/* BACK LINK */
.back {
    display: block;
    text-align: center;
    margin-top: 15px;
    font-size: 14px;
    color: rgba(255,255,255,0.7);
    text-decoration: none;
}

.back:hover {
    color: white;
}
</style>
</head>

<body>

<div class="container">
    <h1>Tambah Product</h1>

    <form action="action.php?aksi=insert" method="POST">

        <div class="form-group">
            <label>Nama Product</label>
            <input type="text" name="nama_product" required>
        </div>

        <div class="form-group">
            <label>Harga</label>
            <input type="number" name="harga" required>
        </div>

        <div class="form-group">
            <label>Role</label>
            <select name="id_role">
                <?php
                $data = showDataRole($conn);
                while($row = $data->fetch_assoc()){
                ?>
                <option value="<?= $row['id'] ?>">
                    <?= $row['name'] ?>
                </option>
                <?php } ?>
            </select>
        </div>

        <button type="submit">Simpan Product</button>
    </form>

    <a href="index.php" class="back">← Kembali</a>
</div>

</body>
</html>