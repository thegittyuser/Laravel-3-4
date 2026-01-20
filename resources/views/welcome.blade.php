<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container vh-100 d-flex justify-content-center align-items-center">
        <div class="card shadow-sm p-4 text-center" style="max-width: 400px;">
            <h1 class="mb-3">Welcome</h1>
            <h4 class="text-primary">Welcome Username</h4>
            <p class="text-muted mt-3">
                This is a demo welcome page built using Bootstrap.
            </p>
            <a href="{{ route('logout') }}"><button class="btn btn-primary mt-2">Logout</button></a>
        </div>
    </div>

    <!-- Bootstrap JS (optional) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>