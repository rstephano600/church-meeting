
<!DOCTYPE html>
<html>
<head>
    <title>ADMIN Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2>Welcome, {{ Auth::user()->fullname }}!</h2>
    <p>You are logged in to your ADMIN dashboard.</p>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="btn btn-danger">Logout</button>
    </form>
</div>
</body>
</html>
