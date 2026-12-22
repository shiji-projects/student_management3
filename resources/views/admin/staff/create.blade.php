
<!DOCTYPE html>
<html>
<head>
    <title>Create Staff</title>
</head>
<body>

    <h1>Add New Staff Member</h1>
    @if ($errors->any())
    <div style="color: red;">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

    <form action="{{ route('admin.staff.store') }}" method="POST">

        @csrf

        <h3>Login Details</h3>

        <label>Full Name:</label>
        <input type="text" name="name" required>
        <br><br>

        <label>Email:</label>
        <input type="email" name="email" required>
        <br><br>

        <label>Password:</label>
        <input type="password" name="password" required>
        <br><br>

        <h3>Personal and Professional Details</h3>

        <label>Staff Number:</label>
        <input type="text" name="staff_number" required>
        <br><br>

        <label>Phone:</label>
        <input type="text" name="phone">
        <br><br>

        <label>Address:</label>
        <textarea name="address"></textarea>
        <br><br>

        <label>Gender:</label>
        <select name="gender">
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>
        <br><br>

        <label>Date of Birth:</label>
        <input type="date" name="date_of_birth">
        <br><br>

        <label>Designation:</label>
        <input type="text" name="designation" required>
        <br><br>

        <label>Joining Date:</label>
        <input type="date" name="joining_date">
        <br><br>

        <button type="submit">Save Staff</button>

    </form>

    <br>

    <a href="{{ route('admin.staff.index') }}">Back to Staff List</a>

</body>
</html>
