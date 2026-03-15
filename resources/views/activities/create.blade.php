<h1>Add Activity</h1>

<form action="{{ route('activities.store') }}" method="POST">

@csrf

<input type="hidden" name="subject_id" value="{{ $subject->id }}">

Type<br>
<input type="text" name="type"><br>

Grade<br>
<input type="number" step="0.1" name="grade"><br>

Date<br>
<input type="date" name="date"><br><br>

<button>Save</button>

</form>