
<!DOCTYPE html>
<html>
<head>
    <title>Staff Dashboard</title>
</head>
<body>

    <h1>Staff Dashboard</h1>

    <h3>Welcome, {{ Auth::user()->name }}</h3>

    <p>You are logged in as Staff.</p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

</body>
</html>
