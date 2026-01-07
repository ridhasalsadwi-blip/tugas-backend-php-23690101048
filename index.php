<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar API PHP</title>
</head>
<body>

    <h1>Message Form</h1>

    <form action= "submit.php" method="POST">
        <label>Nama :</label>
        <input type="text" name="nama" required> <br><br>

        <label>Pesan :</label>
        <textarea name="pesan" required></textarea> <br><br>
        
        <label>Email :</label>
        <input name="email" required></input> <br><br>

        <label>No HP :</label>
        <input name="nohp" required></input> <br><br>

        <button type="submit">submit</button>
    </form>
</body>
</html>