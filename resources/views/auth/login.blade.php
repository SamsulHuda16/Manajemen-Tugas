<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>M-Tugas | Login</title>

    <!-- Custom fonts for this template-->
    <link href="{{ asset('sbadmin2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="{{ asset('sbadmin2/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <style>
        /* PERBAIKAN: CSS untuk responsive dan center */
        html, body {
            height: 100%;
            margin: 0;
        }
        
        .bg-gradient-primary {
            background: linear-gradient(87deg, #5e72e4 0, #825ee4 100%) !important;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        
        .login-container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            width: 100%;
        }
        
        .card {
            border-radius: 1rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }
        
        /* Responsive untuk mobile */
        @media (max-width: 768px) {
            .card {
                margin: 1rem;
                border-radius: 0.5rem;
            }
            .p-5 {
                padding: 2rem !important;
            }
        }
        
        @media (max-width: 576px) {
            .p-5 {
                padding: 1.5rem !important;
            }
            .btn-user {
                padding: 0.75rem;
            }
        }
        
        /* Fix untuk form input */
        .form-control-user {
            border-radius: 10rem;
            padding: 1rem 1.5rem;
            font-size: 0.9rem;
        }
        
        .btn-user {
            border-radius: 10rem;
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
        }
    </style>
</head>

<body class="bg-gradient-primary">
    
    <!-- PERBAIKAN: Container utama -->
    <div class="container-fluid login-container">
        <div class="row justify-content-center w-100 mx-0">
            <div class="col-11 col-sm-9 col-md-7 col-lg-5 col-xl-4 px-0">
                <div class="card o-hidden border-0 shadow-lg">
                    <div class="card-body p-0">
                        <!-- Nested row untuk konten -->
                        <div class="row">
                            <div class="col-12">
                                <div class="p-4 p-sm-5">
                                    <div class="text-center mb-4">
                                        <h1 class="h4 text-gray-900 mb-3">
                                            <i class="fas fa-tasks mr-2"></i>
                                            M-Tugas Login
                                        </h1>
                                        <p class="text-muted small">Masukkan email dan password Anda</p>
                                    </div>
                                    
                                    <!-- FORM LOGIN -->
                                    <form class="user" method="POST" action="{{ route('loginProses') }}">
                                        @csrf
                                        <div class="form-group mb-3">
                                            <input type="email" class="form-control form-control-user 
                                                    @error('email')
                                                       is-invalid 
                                                    @enderror" 
                                                   placeholder="Masukkan Email" 
                                                   name="email" 
                                                   value="{{ old('email') }}"
                                                   required
                                                   autofocus>
                                            @error('email')
                                                <div class="invalid-feedback d-block mt-1">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        
                                        <div class="form-group mb-4">
                                            <input type="password" class="form-control form-control-user 
                                               @error('password')
                                                   is-invalid 
                                               @enderror" 
                                                   placeholder="Masukkan Password" 
                                                   name="password" 
                                                   required>
                                            @error('password')
                                                <div class="invalid-feedback d-block mt-1">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                       
                                        <button type="submit" class="btn btn-primary btn-user btn-block py-3 mb-3">
                                            <strong>Login</strong>
                                        </button>
                                        
                                        <div class="text-center mt-3">
                                            <small class="text-muted">
                                                Kembali Ke Beranda 
                                                <a href="{{ route('welcome') }}" class="text-decoration-none">
                                                    <strong>Klik Di Sini</strong>
                                                </a>
                                            </small>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Footer copyright -->
                <div class="text-center mt-4">
                    <small class="text-white">
                        &copy; {{ date('Y') }} M-Tugas. All rights reserved.
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('sbadmin2/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('sbadmin2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('sbadmin2/js/sb-admin-2.min.js') }}"></script>

    <script src="{{ asset('sweetalert2/dist/sweetalert2.all.min.js') }}"></script>
    
    @session('success')
    <script>
        Swal.fire({
            title: "Sukses",
            text: "{{ session('success') }}", 
            icon: "success"
        });
    </script>
    @endsession
    
    @session('error')
    <script>
        Swal.fire({
            title: "Gagal",
            text: "{{ session('error') }}",
            icon: "error"
        });
    </script>
    @endsession
</body>
</html>