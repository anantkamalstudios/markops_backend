<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Markops</title>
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
            max-height: 90vh;
            overflow-y: auto;
            scrollbar-width: thin; /* Firefox */
            scrollbar-color: #2b6cb0 #f1f1f1; /* Firefox: thumb color and track color */
        }
        
        .right-section::-webkit-scrollbar {
            width: 6px;
        }
        
        .right-section::-webkit-scrollbar-thumb {
            background: #2b6cb0;
            border-radius: 10px;
        }
        
        .right-section::-webkit-scrollbar-track {
            background: transparent;
        }


        .form-control {
            border-radius: 6px;
        }

        .btn-primary {
            background-color: #2b6cb0;
            border: none;
        }

        .btn-outline-secondary {
            border-radius: 6px;

        }

        .highlight {
            color: #00b386;
        }

        .heading {
            color: #fdfdfd;
            margin-top: 496px;
        }

        .razorpay-logo {
            width: 140px;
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
            {{-- Left section --}}
            <div class="col-md-6 d-flex flex-column justify-content-center align-items-start left-section">
                <h2 class="heading">
                    Offers Detailed <span class="highlight"> Campaign </span>Performance Reports, Cost Per Conversion,
                    ROAS
                </h2>
            </div>

            {{-- Right section --}}
            <div class="col-md-6 d-flex justify-content-center align-items-center">
                <div class="right-section w-100" style="max-width:400px;">
                    <div class="text-center mb-4">
                        <img src="https://img.icons8.com/ios-filled/50/2b6cb0/start.png" alt="Icon" width="40">
                        <h5 class="mt-3">Welcome to <strong>Mark&nbsp;Ops</strong></h5>
                        <h4 class="fw-bold">Get started with your email or phone number</h4>
                    </div>
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif


                    <form method="POST" action="{{ route('register') }}" id="registerForm">
                        @csrf

                        @if (session('step') === 'otp')
                            {{-- OTP input --}}
                            <input type="text" name="otp" class="form-control mb-3" placeholder="Enter OTP"
                                required>
                        @else
                            {{-- Name --}}
                            <input type="text" name="name"
                                class="form-control mb-3 @error('name') is-invalid @enderror"
                                placeholder="Enter your name" required>
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror

                            {{-- Email --}}
                            <input type="email" name="email"
                                class="form-control mb-3 @error('email') is-invalid @enderror"
                                placeholder="Enter your email" required>
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            
                            {{-- Contact (Phone) --}}
                                <input type="text" name="contact"
                                    class="form-control mb-3 @error('contact') is-invalid @enderror"
                                    placeholder="Enter your phone number" required>
                                @error('contact')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror

                            {{-- Password --}}
                            <input type="password" name="password"
                                class="form-control mb-3 @error('password') is-invalid @enderror"
                                placeholder="Enter your password" required>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror

                            {{-- Confirm --}}
                            <input type="password" name="password_confirmation" class="form-control mb-3"
                                placeholder="Confirm your password" required>
                        @endif

                        {{-- Button --}}
                        <button type="submit" class="btn btn-primary w-100 mb-3">Continue</button>

                        <div class="text-center my-2"><span>or</span></div>

                        {{-- Socials --}}
                        <!--<button class="btn btn-outline-secondary mb-2 w-100" type="button">-->
                        <!--    <img src="{{ asset('public/asset/google.png') }}" style="width:30px;margin-left:15px" />-->
                        <!--    Continue with Google-->
                        <!--</button>-->
                         <a href="{{ url('/auth/google') }}">
                            <button class="btn btn-outline-secondary mb-2 w-100" type="button">
                                <img src="{{ asset('public/asset/google.png') }}" style="width:30px;margin-left:15px" />
                                Continue with Google
                            </button>
                        </a>

                        <button class="btn btn-outline-secondary mb-2 w-100" type="button">
                            <img src="{{ asset('public/asset/facebook.png') }}" style="width:30px;margin-left:15px" />
                            Continue with Facebook
                        </button>
                        
                        <button class="btn btn-outline-secondary w-100" type="button">
                            <img src="{{ asset('public/asset/linkedin.png') }}" style="width:30px;margin-left:15px" />
                            Continue with linkedin
                        </button>

                        <p class="text-muted text-center mt-4" style="font-size:13px">
                            By continuing you agree to our
                            <a href="#" class="text-decoration-none">privacy policy</a> and
                            <a href="#" class="text-decoration-none">terms of use</a>
                        </p>
                    </form>
                    
                    <div class="center-inline">
                        <a href="{{ route('login') }}">Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
