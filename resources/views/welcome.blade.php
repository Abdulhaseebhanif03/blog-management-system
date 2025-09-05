<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Management System</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

   <!-- ================= Header ================= -->
<header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Blog Management System</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @guest
                        <!-- Guest Links -->
                        <li class="nav-item"><a class="nav-link" style="color:#fff;" href="{{ route('login') }}"><strong>Login</strong></a></li>
                        <li class="nav-item"><a class="nav-link" style="color:#fff;" href="{{ route('register') }}"><strong>Register</strong></a></li>
                        <li class="nav-item"><a class="nav-link" style="color:#fff;" href="{{ route('posts.nonfeatured') }}"><strong>Guest User</strong></a></li>
                    @else
                        <!-- Logged-in User Links -->
                        <li class="nav-item"><a class="nav-link" style="color:#fff;" href="{{ route('dashboard') }}"><strong>Dashboard</strong></a></li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-link nav-link" style="display:inline; color:#fff;"><strong>Logout</strong></button>
                            </form>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>
</header>


    <!-- ================= Body / Content ================= -->
    <main class="d-flex flex-column justify-content-center m-auto">
        <!-- Hero Section -->
<!-- Hero Section -->
<section class="bg-light text-center py-5">
    <div class="container">
        <h1 class="display-4 fw-bold">Blog Management System</h1>
        <p class="lead mt-3">Manage, Create, Approve & Explore Posts with Ease!</p>

        @guest
            <!-- Guest Users -->
            
            <a href="{{ route('register') }}" class="btn btn-primary btn-lg me-2">Get Started</a>
            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg">Login</a>
            <a href="{{ route('posts.nonfeatured') }}" class="btn btn-warning btn-lg me-2">Guest User</a>
        @else
            <!-- Logged-in Users -->
            <a href="{{ route('dashboard') }}" class="btn btn-success btn-lg">Go to Dashboard</a>
        @endguest
    </div>
</section>


        <!-- Features Section -->
        <section class="py-5">
            <div class="container">
                <div class="row text-center">
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body">
                                <h5 class="card-title">Admin Panel</h5>
                                <p class="card-text">Manage users, approve posts, assign roles & permissions.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body">
                                <h5 class="card-title">Author Panel</h5>
                                <p class="card-text">Create posts, submit for approval, and manage your own posts.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body">
                                <h5 class="card-title">User Access</h5>
                                <p class="card-text">View featured & non-featured posts, comment, and like posts.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- ================= Footer ================= -->
    <footer class="bg-dark text-white text-center py-3 mt-auto">
        &copy; {{ date('Y') }} Blog Management System. All Rights Reserved.
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
