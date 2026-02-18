<h2> Add Patients</h2>

@if($errors->any())
<div>
    @foreach($errors->all() as $error)
       <p style="color:red">{{$error}}</p>
    @endforeach
</div>
@endif

<form action="{{route('patients.store')}}" method="post">
    @csrf
    <label>Name</label>
    <input type="text" name="name"><br><br>
     <label>Age</label>
    <input type="number" name="age" min="0" max="999"><br><br> 
    <label>Date of Birth</label>
    <input type="date" name="date_of_birth" max="{{date('Y-m-d')}}"><br><br> 
    <label>Government id</label>
    <input type="text" name="government_id"><br><br> 
    <button type="submit">Save Patient</button>
</form>