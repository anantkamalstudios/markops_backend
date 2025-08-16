<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Mark Ops - Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url('../public/asset/bg.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            height: 100vh;
        }

        .left-section {
            padding: 60px;
            height: 100vh;
        }

        .left-section h2 {
            font-weight: bold;
        }

        .right-section {
            background-color: #ffffff;
            padding: 60px 40px;
            border-radius: 10px;
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.05);
        }

        .form-control {
            border-radius: 6px;
        }

        .btn-primary {
            background-color: #2b6cb0;
            border: none;
        }

        .highlight {
            color: #00b386;
        }

        .heading {
            color: #fdfdfd;
            margin-top: 496px;
        }

        .center-inline {
            text-align: center;
            margin-top: 1rem;
        }

        .center-inline a {
            display: inline-block;
            margin: 0 8px;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">

            <div class="col-md-6 d-flex flex-column justify-content-center align-items-start left-section">
                <h2 class="heading">
                    Offers Detailed <span class="highlight"> Campaign </span>Performance Reports, Cost Per Conversion,
                    ROAS
                </h2>
            </div>

            <div class="col-md-6 d-flex justify-content-center align-items-center">
                <div class="right-section w-100" style="max-width:400px;">
                    <div class="text-center mb-4">
                        <img src="https://img.icons8.com/ios-filled/50/2b6cb0/start.png" alt="Icon" width="40">
                        <h5 class="mt-3">Welcome to <strong>Mark Ops</strong></h5>
                        <h4 class="fw-bold">
                            @if (session('step') === 'otp')
                                Enter the OTP sent to your email
                            @else
                                Login with your email
                            @endif
                        </h4>
                    </div>

                    {{-- Alerts --}}
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    {{-- Login form --}}
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        @if (session('step') === 'otp')
                            <input type="text" name="otp" class="form-control mb-3" placeholder="Enter OTP" required>
                        @else
                            <input type="email" name="email" class="form-control mb-3" placeholder="Enter your email" required>
                            <input type="password" name="password" class="form-control mb-3" placeholder="Enter your password" required>
                        @endif

                        <button type="submit" class="btn btn-primary w-100 mb-3">Continue</button>
                    </form>

                    {{-- Resend OTP button --}}
                    @if (session('step') === 'otp')
                        <form method="POST" action="{{ route('login') }}" class="text-center mt-2">
                            @csrf
                            <input type="hidden" name="resend_otp" value="1">
                            <button type="submit" class="btn btn-link p-0">Resend OTP</button>
                        </form>
                    @endif

                    <p class="text-muted text-center mt-4" style="font-size:13px">
                        By continuing you agree to our
                        <a href="#" class="text-decoration-none">privacy policy</a> and
                        <a href="#" class="text-decoration-none">terms of use</a>
                    </p>

                    <div class="center-inline">
                        <a href="{{ route('forgot') }}">Forgot Password?</a> /
                        <a href="{{ route('register') }}">Register</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>

