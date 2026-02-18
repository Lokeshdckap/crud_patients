<h2> Patients Details</h2>

<p><span>Name: </span>{{$patient->name}}</p>
<p><span>Age: </span>{{$patient->age}}</p>
<p><span>dob: </span>{{$patient->date_of_birth}}</p>
<p><span>Gov Id: </span>{{$patient->government_id}}</p>
<a href="{{route('patients.index')}}">Back to List</a>