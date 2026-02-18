<h2> Edit Patients</h2>

@if($errors->any())
<div>
    @foreach($errors->all() as $error)
       <p style="color:red">{{$error}}</p>
    @endforeach
</div>
@endif

<form action="{{route('patients.update',$patient->id)}}" method="post">
    @csrf
    @method('PUT')
    <label>Name</label>
    <input type="text" name="name" value="{{$patient->name}}"><br><br>
     <label>Age</label>
    <input type="number" name="age" value="{{$patient->age}}" min="0" max="999"><br><br> 
    <label>Date of Birth</label>
    <input type="date" name="date_of_birth" value="{{$patient->date_of_birth}}" max="{{date('Y-m-d')}}"><br><br> 
    <label>Government id</label>
    <input type="text" name="government_id" value="{{$patient->government_id}}"><br><br> 
    <button type="submit">Update Patient</button>
</form>