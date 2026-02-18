<h2> Patients List</h2>

<a href="{{route('patients.create')}}">Add Patients</a>

@if(session('sucess'))
<p style="color:green">{{session('sucess')}}</p>
@endif

<table border="2">
    <tr>
        <th>Name</th>
        <th>Age</th>
        <th>DOB</th>
        <th>Gov ID</th>
        <th>Action</th>
    </tr>
    @foreach($patients as $patient)
    <tr>
        <td>{{$patient->name}}</td>
        <td>{{$patient->age}}</td>
        <td>{{$patient->date_of_birth}}</td>
        <td>{{$patient->government_id}}</td>
        <td>
            <a href="{{route('patients.edit',$patient->id)}}">Edit</a>
            <a href="{{route('patients.show',$patient->id)}}">View</a>

            <form action="{{route('patients.destroy',$patient->id)}}" method="post" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
<br>
{{$patients->links()}}


