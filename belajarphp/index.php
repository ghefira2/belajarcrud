<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XI RPL 2</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
</head>

<body>
    <?php include 'config.php'; ?>
    <div class="container">
        <div class="card">
            <h2>Input Data Siswa</h2>
            <form action="prosesinput.php" method="post">
                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="nama" required>
                </div>

                <div class="form-group">
                    <label>Kelas</label>
                    <input type="text" name="kelas" required>
                </div>

                <div class="form-group">
                    <label>No HP</label>
                    <input type="text" name="nohp" required>
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <input type="text" name="alamat" required>
                </div>

                <button class="btn" type="submit">Kirim</button>
            </form>
        </div>
    </div>
</body>

</html>