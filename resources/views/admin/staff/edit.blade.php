<!DOCTYPE html>
<html>
<head>
    <title>Edit Staff</title>
</head>
<body>

    <h1>Edit Staff Member</h1>

    <form action="{{ route('admin.staff.update', $staff->id) }}" method="POST">

        @csrf
        @method('PUT')

        <h3>Login Details</h3>

        <label>Full Name:</label>
        <input type="text" name="name" value="{{ old('name', $staff->name) }}" required>
        <br><br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email', $staff->email) }}" required>
        <br><br>

        <h3>Personal and Professional Details</h3>

        <label>Staff Number:</label>
        <input type="text" name="staff_number" value="{{ old('staff_number', $staff->staffDetail?->staff_number) }}" required>
        <br><br>

        <label>Phone:</label>
        <input type="text" name="phone" value="{{ old('phone', $staff->staffDetail?->phone) }}">
        <br><br>

        <label>Address:</label>
        <textarea name="address">{{ old('address', $staff->staffDetail?->address) }}</textarea>
        <br><br>

        <label>Gender:</label>
        <select name="gender">
            <option value="">Select Gender</option>
            <option value="Male" {{ old('gender', $staff->staffDetail?->gender) == 'Male' ? 'selected' : '' }}>Male</option>
            <option value="Female" {{ old('gender', $staff->staffDetail?->gender) == 'Female' ? 'selected' : '' }}>Female</option>
            <option value="Other" {{ old('gender', $staff->staffDetail?->gender) == 'Other' ? 'selected' : '' }}>Other</option>
        </select>
        <br><br>

        <label>Date of Birth:</label>
        <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $staff->staffDetail?->date_of_birth) }}">
        <br><br>

        <label>Designation:</label>
        <input type="text" name="designation" value="{{ old('designation', $staff->staffDetail?->designation) }}" required>
        <br><br>

        <label>Joining Date:</label>
        <input type="date" name="joining_date" value="{{ old('joining_date', $staff->staffDetail?->joining_date) }}">
        <br><br>

        <button type="submit">Update Staff</button>

    </form>

    <br>

    <a href="{{ route('admin.staff.index') }}">Back to Staff List</a>

</body>
</html>