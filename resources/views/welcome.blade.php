<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'MyTodo') }}</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light text-dark d-flex flex-column min-vh-100">

    <!-- Main Content -->
    <main class="container flex-grow-1 d-flex align-items-center justify-content-center mt-3 mb-3">
        <div class="row g-0 shadow-lg rounded overflow-hidden bg-white w-100">
            <!-- Left: Image -->
            <div class="col-12 col-lg-6 p-5 bg-white text-center">
                <img src="images/todo.png" alt="Todo Image" class="img-fluid mb-3">
                <h3 class="fw-semibold">Manage your tasks efficiently</h3>
                <p class="text-muted">Stay on top of your work and life with a simple to-do list.</p>
            </div>

            <!-- Right: Welcome + Buttons -->
            <div class="col-12 col-lg-6 d-flex align-items-center justify-content-center bg-dark text-white p-5">
                <div class="text-center">
                    <h2 class="fw-bold mb-3">Welcome to MyTodo</h2>
                    <p class="lead mb-4">Your tasks, simplified and organized.</p>

                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-light btn-lg px-4 me-2">
                                Go to Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4 me-2">
                                Log in
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-warning btn-lg px-4">
                                    Register
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </main>

    <!-- Footer spacing -->
    @if (Route::has('login'))
        <div class="my-4"></div>
    @endif

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
