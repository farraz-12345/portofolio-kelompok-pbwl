<h1>Edit Skill</h1>

<form method="POST" action="/skills/{{ $skill->id }}">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $skill->name }}" required>
    <button type="submit">Update</button>
</form>

<a href="/skills">Kembali</a>
