
<!DOCTYPE html>
<html>
<head>
    <title>Staff List</title>
</head>
<body>

    <h1>Staff Management </h1>
    <a href="{{ route('admin.staff.create') }}"> Add new staff </a>

    <h3>All Staff Members</h3>

    @if($staffMembers->isEmpty())

        <p>No staff members found.</p>

    @else

        <table border="1" cellpadding="10">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Staff Number</th>
                    <th>Phone</th>
                    <th>Designation</th>
                    <th>Action</th>
                </tr>
            </thead> 

            <tbody>
                @foreach($staffMembers as $staff) 
                    <tr>
                        <td>{{ $staff->id }}</td>
                        <td>{{ $staff->name }}</td>
                        <td>{{ $staff->email }}</td>
                        <td>{{ $staff->staffDetail?->staff_number }}</td>
                        <td>{{ $staff->staffDetail?->phone }}</td>
                        <td>{{ $staff->staffDetail?->designation }}</td>
                        <td>      
                    <a href="{{ route('admin.staff.show',$staff->id) }}">View</a>
                    <a href="{{ route('admin.staff.edit',$staff->id) }}">Edit</a>
                    <form action="{{ route('admin.staff.destroy', $staff->id)}}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure? You want to delete this staff member?')"> Delete

                        </button>

                    </form>
                </td>
                    </tr>
                @endforeach

                
            </tbody>
        </table>

    @endif

</body>
</html>
