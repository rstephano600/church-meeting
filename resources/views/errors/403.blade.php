<!DOCTYPE html>
<html>
<head>
    <title>403 Unauthorized</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8d7da;
            color: #721c24;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }
        .error-box {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="error-box">
        <h1 class="display-3">403</h1>
        <p class="lead">Unauthorized Access</p>
        <p>You do not have permission to access this page.</p>
        <a href="{{ url('/') }}" class="btn btn-danger mt-3">Go Back Home</a>
    </div>
</body>
</html>
