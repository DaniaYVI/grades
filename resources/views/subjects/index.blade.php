<h1>Subjects</h1>

<a href="{{ route('subjects.create') }}">Add Subject</a>

@foreach($subjects as $subject)

<p>
{{ $subject->name }}

<a href="{{ route('subjects.show',$subject->id) }}">View grades</a>
<a href="{{ route('subjects.edit',$subject->id) }}">Edit</a>

<form action="{{ route('subjects.destroy',$subject->id) }}" method="POST">
@csrf
@method('DELETE')
<button>Delete</button>
</form>

</p>

@endforeach