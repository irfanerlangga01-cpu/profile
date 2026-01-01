<!DOCTYPE html>
<html lang="en">
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya</title>
</head>

<body>

    <h1>Profil Saya</h1>

    <hr>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <td><strong>Nama Lengkap</strong></td>
            <td>:</td>
            <td>{{ $nama }}</td>
        </tr>
        <tr>
            <td><strong>NIM</strong></td>
            <td>:</td>
            <td>{{ $nim }}</td>
        </tr>
        <tr>
            <td><strong>Email</strong></td>
            <td>:</td>
            <td>{{ $email }}</td>
        </tr>
        <tr>
            <td><strong>No. Handphone</strong></td>
            <td>:</td>
            <td>{{ $no_hp }}</td>
        </tr>
    </table>

    <h2>Biografi Singkat</h2>
    <p>{{ $bio }}</p>
</body>

</html>
