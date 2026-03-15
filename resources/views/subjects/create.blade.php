<!DOCTYPE html>
<html>
<head>
    <title>Create Subject</title>
</head>
<body>

<h1>Create Subject</h1>

<form action="{{ route('subjects.store') }}" method="POST">
    @csrf

    <label>Subject name:</label>
    <input type="text" name="name" required>

    <br><br>

    <button type="submit">Save</button>
</form>

<br>

<a href="{{ route('subjects.index') }}">Back</a>

</body>
</html>