<h1>Edit Activity</h1>

<form action="{{ route('activities.update',$activity->id) }}" method="POST">

@csrf
@method('PUT')

Type<br>
<input type="text" name="type" value="{{ $activity->type }}"><br>

Grade<br>
<input type="number" step="0.1" name="grade" value="{{ $activity->grade }}"><br>

Date<br>
<input type="date" name="date" value="{{ $activity->date }}"><br><br>

<button>Update</button>

</form>