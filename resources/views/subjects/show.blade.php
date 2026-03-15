<h1>{{ $subject->name }}</h1>

<a href="/activities/create?subject_id={{ $subject->id }}">Add Activity</a>

@foreach($subject->activities as $activity)

<div>

<p>Type: {{ $activity->type }}</p>
<p>Grade: {{ $activity->grade }}</p>
<p>Date: {{ $activity->date }}</p>

<a href="{{ route('activities.edit',$activity->id) }}">Edit</a>

<form action="{{ route('activities.destroy',$activity->id) }}" method="POST">
@csrf
@method('DELETE')
<button>Delete</button>
</form>

</div>

@endforeach

<a href="{{ route('subjects.index') }}">Back</a>