<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Aplikasi Inventaris</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Vite -->
    @vite(['resources/css/app.css','resources/css/custom.css'])

</head>

<body style="background-color: #f4f6f9;">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm py-3">

        <div class="container">

            <!-- Logo -->
            <a class="navbar-brand fw-bold fs-4"
               href="{{ route('home') }}">

                MyInventory

            </a>

            <!-- Menu -->
            <div class="d-flex align-items-center gap-3">

                <a class="nav-link text-white"
                   href="{{ route('home') }}">

                    Home

                </a>

                <a class="nav-link text-white"
                   href="{{ route('barang.index') }}">

                    Daftar Barang

                </a>

                <a class="nav-link text-white"
                   href="{{ route('barang.create') }}">

                    Tambah Barang

                </a>

                <!-- Dropdown -->
                <div class="dropdown">

                    <button class="btn btn-light dropdown-toggle"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">

                        👤 User

                    </button>

                    <ul class="dropdown-menu dropdown-menu-end">

                        <li>
                            <a class="dropdown-item" href="#">
                                Profile
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="#">
                                Settings
                            </a>
                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>
                            <a class="dropdown-item text-danger"
                               href="#">
                                Logout
                            </a>
                        </li>

                    </ul>

                </div>

            </div>

        </div>

    </nav>

    <!-- Content -->
    <div class="container mt-4">

        @if(session('success'))

            <div class="alert alert-success alert-dismissible fade show">

                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>

            </div>

        @endif

        @if($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        @yield('content')

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>