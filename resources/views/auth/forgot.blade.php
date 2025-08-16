<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Marksopsmvp</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url('public/asset/bg.jpg');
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
                        <h5 class="mt-3">Reset your <strong>Mark Ops</strong> Password</h5>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    @php $step = session('step') ?? 'email'; @endphp

                    @if ($step === 'email')
                        <h4 class="fw-bold mb-3">Enter Your Email to Reset Password</h4>
                        <form method="POST" action="{{ route('forgot.sendOtp') }}">
                            @csrf
                            <input name="email" class="form-control mb-3" placeholder="Enter your email" required>
                            <button type="submit" class="btn btn-primary w-100 mb-3">Continue</button>
                        </form>

                    @elseif($step === 'otp')
                        <h4 class="fw-bold mb-3">Enter OTP sent to your email</h4>
                        <form method="POST" action="{{ route('forgot.verifyOtp') }}">
                            @csrf
                            <input name="otp" class="form-control mb-3" placeholder="Enter OTP" required>
                            <button type="submit" class="btn btn-primary w-100 mb-3">Verify OTP</button>
                        </form>

                        {{-- Resend OTP form --}}
                        <form method="POST" action="{{ route('forgot.resendOtp') }}" class="text-center mt-2">
                            @csrf
                            <button type="submit" class="btn btn-link p-0">Resend OTP</button>
                        </form>

                    @elseif($step === 'reset')
                        <h4 class="fw-bold mb-3">Set New Password</h4>
                        <form method="POST" action="{{ route('forgot.updatePassword') }}">
                            @csrf
                            <input type="password" name="password" class="form-control mb-3" placeholder="New Password" required>
                            <input type="password" name="password_confirmation" class="form-control mb-3" placeholder="Confirm Password" required>
                            <button type="submit" class="btn btn-primary w-100 mb-3">Update Password</button>
                        </form>
                    @endif

                    <a href="{{ route('login') }}" class="text-decoration-none text-center d-block mt-3">Login</a>

                </div>
            </div>

        </div>
    </div>
</body>

</html>


<!--<!DOCTYPE html>-->
<!--<html lang="en">-->

<!--<head>-->
<!--    <meta charset="UTF-8">-->
<!--    <title>Marksopsmvp</title>-->
<!--    <meta name="viewport" content="width=device-width, initial-scale=1">-->
    <!-- Bootstrap CSS -->
<!--    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">-->
<!--    <style>-->
<!--        body {-->
<!--            background-image: url('public/asset/bg.jpg');-->
<!--            background-size: cover;-->
<!--            background-repeat: no-repeat;-->
<!--            background-position: center;-->
<!--            height: 100vh;-->
<!--        }-->

<!--        .left-section {-->
<!--            padding: 60px;-->
<!--            height: 100vh;-->
<!--        }-->

<!--        .left-section h2 {-->
<!--            font-weight: bold;-->
<!--        }-->

<!--        .right-section {-->
<!--            background-color: #ffffff;-->
<!--            padding: 60px 40px;-->
<!--            border-radius: 10px;-->
<!--            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.05);-->
<!--        }-->

<!--        .form-control {-->
<!--            border-radius: 6px;-->
<!--        }-->

<!--        .btn-primary {-->
<!--            background-color: #2b6cb0;-->
<!--            border: none;-->
<!--        }-->

<!--        .highlight {-->
<!--            color: #00b386;-->
<!--        }-->

<!--        .heading {-->
<!--            color: #fdfdfd;-->
<!--            margin-top: 496px;-->
<!--        }-->
<!--    </style>-->
<!--</head>-->

<!--<body>-->
<!--    <div class="container-fluid">-->
<!--        <div class="row">-->

<!--            <div class="col-md-6 d-flex flex-column justify-content-center align-items-start left-section">-->
<!--                <h2 class="heading">-->
<!--                    Offers Detailed <span class="highlight"> Campaign </span>Performance Reports, Cost Per Conversion,-->
<!--                    ROAS-->
<!--                </h2>-->
<!--            </div>-->

<!--            <div class="col-md-6 d-flex justify-content-center align-items-center">-->
<!--                <div class="right-section w-100" style="max-width:400px;">-->
<!--                    <div class="text-center mb-4">-->
<!--                        <img src="https://img.icons8.com/ios-filled/50/2b6cb0/start.png" alt="Icon" width="40">-->
<!--                        <h5 class="mt-3">Reset your <strong>Mark Ops</strong> Password</h5>-->
<!--                    </div>-->

<!--                    @if (session('success'))-->
<!--                        <div class="alert alert-success">{{ session('success') }}</div>-->
<!--                    @endif-->
<!--                    @if (session('error'))-->
<!--                        <div class="alert alert-danger">{{ session('error') }}</div>-->
<!--                    @endif-->

<!--                    @php $step = session('step') ?? 'email'; @endphp-->

<!--                    @if ($step === 'email')-->
<!--                        <h4 class="fw-bold mb-3">Enter Your Email to Reset Password</h4>-->
<!--                        <form method="POST" action="{{ route('forgot.sendOtp') }}">-->
<!--                            @csrf-->
<!--                            <input name="email" class="form-control mb-3" placeholder="Enter your email" required>-->
<!--                            <button type="submit" class="btn btn-primary w-100 mb-3">Continue</button>-->
<!--                        </form>-->
<!--                    @elseif($step === 'otp')-->
<!--                        <h4 class="fw-bold mb-3">Enter OTP sent to your email</h4>-->
<!--                        <form method="POST" action="{{ route('forgot.verifyOtp') }}">-->
<!--                            @csrf-->
<!--                            <input name="otp" class="form-control mb-3" placeholder="Enter OTP" required>-->
<!--                            <button type="submit" class="btn btn-primary w-100 mb-3">Verify OTP</button>-->
<!--                        </form>-->
<!--                    @elseif($step === 'reset')-->
<!--                        <h4 class="fw-bold mb-3">Set New Password</h4>-->
<!--                        <form method="POST" action="{{ route('forgot.updatePassword') }}">-->
<!--                            @csrf-->
<!--                            <input type="password" name="password" class="form-control mb-3" placeholder="New Password"-->
<!--                                required>-->
<!--                            <input type="password" name="password_confirmation" class="form-control mb-3"-->
<!--                                placeholder="Confirm Password" required>-->
<!--                            <button type="submit" class="btn btn-primary w-100 mb-3">Update Password</button>-->
<!--                        </form>-->
<!--                    @endif-->

<!--                    <a href="{{ route('login') }}" class="text-decoration-none text-center d-block mt-3">Login</a>-->

<!--                </div>-->
<!--            </div>-->

<!--        </div>-->
<!--    </div>-->
<!--</body>-->

<!--</html>-->
