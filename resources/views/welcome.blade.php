<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Canteen Inventory Management System</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @endif
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand" href="#">Canteen IMS</a>
        </div>
    </nav>

    <header>
        <div class="container text-center">
            <h1>Welcome to the Canteen Inventory Management System</h1>
            <p class="text-muted">Track products, manage suppliers, and monitor stock with ease.</p>
            <a href="{{ url('/products') }}" class="btn btn-primary btn-lg mt-3">Get Started</a>
        </div>
    </header>

    <main class="full-width my-5">
        <div class="row justify-center centered-row">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title">Products</h5>
                        <p class="card-text">View and manage all canteen products.</p>
                        <a href="{{ url('/products') }}" class="btn btn-outline-primary">Go to Products</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title">Suppliers</h5>
                        <p class="card-text">Keep track of supplier details and contacts.</p>
                        <a href="{{ url('/suppliers') }}" class="btn btn-outline-primary">Go to Suppliers</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title">Stock Entries</h5>
                        <p class="card-text">Monitor stock levels and incoming deliveries.</p>
                        <a href="{{ url('/stock-entries') }}" class="btn btn-outline-primary">Go to Stock</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} Canteen Inventory Management System. All rights reserved.</p>
    </footer>

</body>
</html>