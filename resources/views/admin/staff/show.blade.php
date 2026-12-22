<!DOCTYPE html>
<html>
<head>
    <title>Staff Details</title>
</head>
<body>

    <h1>Staff Member Details</h1>

    <h3>Login Information</h3>

    <p>Name: {{ $staff->name }}</p>
    <p>Email: {{ $staff->email }}</p>

    <h3>Personal and Professional Information</h3>

    <p>Staff Number: {{ $staff->staffDetail?->staff_number }}</p>
    <p>Phone: {{ $staff->staffDetail?->phone }}</p>
    <p>Address: {{ $staff->staffDetail?->address }}</p>
    <p>Gender: {{ $staff->staffDetail?->gender }}</p>
    <p>Date of Birth: {{ $staff->staffDetail?->date_of_birth }}</p>
    <p>Designation: {{ $staff->staffDetail?->designation }}</p>
    <p>Joining Date: {{ $staff->staffDetail?->joining_date }}</p>

    <br>

    <a href="{{ route('admin.staff.index') }}">Back to Staff List</a>

</body>
</html>