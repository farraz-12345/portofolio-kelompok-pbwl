<!DOCTYPE html>
<html>
<head>
    <title>Data Diri</title>
</head>
<body>

<h2>Data Diri</h2>

<form action="/profile" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Nama"
        value="{{ $profile->name ?? '' }}" required><br><br>

    <textarea name="bio" placeholder="Deskripsi diri" required>
{{ $profile->bio ?? '' }}
    </textarea><br><br>

    <input type="email" name="email" placeholder="Email"
        value="{{ $profile->email ?? '' }}" required><br><br>

    <button type="submit">Simpan</button>
</form>

</body>
</html>
