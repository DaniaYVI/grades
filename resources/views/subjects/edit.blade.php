<!DOCTYPE html>
<html>
<head>
    <title>Edit Subject</title>
</head>
<body>

<h1>Edit Subject</h1>

<form action="{{ route('subjects.update', $subject->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Name:</label>
    <input type="text" name="name" value="{{ $subject->name }}" required>

    <br><br>

    <button type="submit">Update</button>
</form>

<br>

<a href="{{ route('subjects.index') }}">Back</a>

</body>
</html>