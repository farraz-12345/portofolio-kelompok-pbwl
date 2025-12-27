<!DOCTYPE html>
<html>
<head>
    <title>Skills</title>
</head>
<body>

<h1>Data Skills</h1>

<form action="/skills" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Nama Skill" required>
    <input type="number" name="level" placeholder="Level (0-100)" required>
    <button type="submit">Tambah</button>
</form>

<hr>

<ul>
@foreach ($skills as $skill)
    <li>{{ $skill->name }} - {{ $skill->level }}</li>
@endforeach
</ul>

</body>
</html>
