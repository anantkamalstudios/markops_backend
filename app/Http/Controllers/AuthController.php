<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use PHPMailer\PHPMailer\PHPMailer;

class AuthController extends Controller
{
    public function showLoginForm()
    { 
        // exit;
        
        return view('auth.login');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

   

        public function register(Request $request)
        {
            
            if ($request->has('email') && !$request->has('otp')) {
                $validated = $request->validate([
                    'name' => 'required|string|max:255',
                    'email' => 'required|email|unique:users,email',
                    'password' => 'required|min:6|confirmed',
                ]);

                $otp = rand(1000, 9999);
                Session::put('register_name', $validated['name']);
                Session::put('register_email', $validated['email']);
                Session::put('register_password', $validated['password']);
                Session::put('register_otp', $otp);

                $mail = new PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'shankar.anantkamalstudios@gmail.com';
                    $mail->Password = 'lmee dbja xxxw xzdy';
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;

                    $mail->setFrom('shankar.anantkamalstudios@gmail.com', 'Mark Ops');
                    $mail->addAddress($validated['email']);
                    $mail->isHTML(true);
                    $mail->Subject = 'Welcome to MarkOpsMVP — Your Registration OTP';
                    $mail->Body = "
                        <h2>Welcome to MarkOpsMVP!</h2>
                        <p>Thank you for registering with MarkOpsMVP.</p>
                        <p>Your One-Time Password (OTP) to complete your registration is:</p>
                        <h3 style='color: #00b386;'>$otp</h3>
                        <p>This OTP is valid for 10 minutes. Please do not share this code with anyone to keep your account secure.</p>
                        <br>
                        <p>We're excited to have you onboard!</p>
                        <hr>
                        <small>If you did not initiate this registration, please ignore this email or contact our support team immediately.</small>
                    ";


                    $mail->send();

                    return redirect()->back()->with('step', 'otp')->with('success', 'OTP sent to your email!');
                } catch (\Exception $e) {
                    return redirect()->back()->with('error', "Mailer Error: {$mail->ErrorInfo}");
                }
            }

            if ($request->has('otp')) {
                $request->validate([
                    'otp' => 'required|numeric',
                ]);

                if ($request->otp == Session::get('register_otp')) {
                    $user = User::create([
                        'name' => Session::get('register_name'),
                        'email' => Session::get('register_email'),
                        'password' => Hash::make(Session::get('register_password')),
                        'membership' => 'Free',
                        'action' => ' ',
                    ]);

                    Auth::login($user);

                    Session::forget('register_name');
                    Session::forget('register_email');
                    Session::forget('register_password');
                    Session::forget('register_otp');

                    return redirect()->route('register.userinfo');
                }

                return redirect()->back()->with('step', 'otp')->with('error', 'Invalid OTP. Try again.');
            }

            return redirect()->back()->with('error', 'Please fill the form correctly.');
        }

        // 
        public function showUserInfoForm()
{
    return view('auth.userinfo'); 
}

public function saveUserInfo(Request $request)
{
    $request->validate([
        'purpose' => 'required',
        'companyType' => 'required',
        'domain' => 'required',
        'website' => 'required|url',
        'researchCategory' => 'required',

    ]);

    $user = Auth::user(); // ✅ get current user

    $user->purpose = $request->purpose;
    $user->company_type = $request->companyType;
    $user->domain = $request->domain;
    $user->website = $request->website;
    $user->research_category = $request->researchCategory;

    // Add the optional fields if needed:
    $user->din = $request->din;
    $user->gst = $request->gst;
    $user->tan = $request->tan;
    $user->company_reg = $request->companyReg;
    $user->deed = $request->deed;
    $user->pancard = $request->pancard;
    $user->equiv_details = $request->equivDetails;

    $user->fb_ad_manager = $request->fbAdManager;
    $user->google_ad_manager = $request->googleAdManager;
    $user->bing = $request->Bing;
    $user->linkedin = $request->linkedin;
    $user->quora = $request->quora;
    $user->medium = $request->medium;
    $user->tiktok = $request->tiktok;
    $user->pintrest = $request->pintrest;

    $user->facebook_url = $request->facebookUrl;
    $user->instagram_url = $request->instagramUrl;
    $user->youtube_url = $request->youtubeUrl;
    $user->tiktok_url = $request->tiktokurl;
    $user->pinterest_url = $request->pinterestUrl;

    $user->cms_tools = $request->cmsTools;
    $user->php_tools = $request->phpTools;
    $user->seo_details = $request->seoDetails;

    $user->save(); //  

    return redirect()->route('dashboard')->with('success', 'Details updated!');
}


        // 

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
    
    public function showForgotForm()
    {
        return view('auth.forgot');
    }

    

public function login(Request $request)
{
    // If user requests to resend OTP
    if ($request->has('resend_otp')) {
        if (!Session::has('login_user_id')) {
            return redirect()->back()->with('error', 'No login process found to resend OTP.');
        }

        $user = User::find(Session::get('login_user_id'));
        if (!$user) {
            return redirect()->back()->with('error', 'User not found.');
        }

        $otp = rand(1000, 9999);
        Session::put('login_otp', $otp);

        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'shankar.anantkamalstudios@gmail.com';
            $mail->Password = 'lmee dbja xxxw xzdy';  
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('shankar.anantkamalstudios@gmail.com', 'Mark Ops');
            $mail->addAddress($user->email);
            $mail->isHTML(true);
            $mail->Subject = 'Your MarkOpsMVP Login OTP - Resent';
            $mail->Body = "
                <h2>Login Verification - Resent OTP</h2>
                <p>Your new One-Time Password (OTP) to complete your login is:</p>
                <h3 style='color: #00b386;'>$otp</h3>
                <p>This OTP is valid for 10 minutes. Please do not share this code with anyone.</p>
                <br>
                <p>If you did not try to log in, please secure your account immediately.</p>
            ";

            $mail->send();

            return redirect()->back()->with('step', 'otp')->with('success', 'OTP resent to your email!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', "Mailer Error: {$mail->ErrorInfo}");
        }
    }

    // Normal login flow with email+password (no OTP param)
    if ($request->has('email') && $request->has('password') && !$request->has('otp')) {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $otp = rand(1000, 9999);
            Session::put('login_otp', $otp);
            Session::put('login_user_id', Auth::id());
            Session::put('step', 'otp');  

            $user = Auth::user();

            try {
                $mail = new PHPMailer(true);
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'shankar.anantkamalstudios@gmail.com';
                $mail->Password = 'lmee dbja xxxw xzdy';  
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                $mail->setFrom('shankar.anantkamalstudios@gmail.com', 'Mark Ops');
                $mail->addAddress($user->email);
                $mail->isHTML(true);
                $mail->Subject = 'Your MarkOpsMVP Login OTP';
                $mail->Body = "
                    <h2>Login Verification</h2>
                    <p>Your One-Time Password (OTP) to complete your login is:</p>
                    <h3 style='color: #00b386;'>$otp</h3>
                    <p>This OTP is valid for 10 minutes. Please do not share this code with anyone.</p>
                    <br>
                    <p>If you did not try to log in, please secure your account immediately.</p>
                ";

                $mail->send();
            } catch (\Exception $e) {
                Auth::logout();
                return redirect()->back()->with('error', "Mailer Error: {$mail->ErrorInfo}");
            }

            Auth::logout();  

            return redirect()->back()->with('success', 'OTP sent to your email!');
        } else {
            return redirect()->back()->withErrors(['email' => 'Invalid email or password']);
        }
    }

    // OTP verification
    if ($request->has('otp')) {
        $request->validate([
            'otp' => 'required|numeric',
        ]);

        if ($request->otp == Session::get('login_otp')) {
            $user = User::find(Session::get('login_user_id'));
            if ($user) {
                Auth::login($user);

                Session::forget('login_otp');
                Session::forget('login_user_id');
                Session::forget('step');

                return redirect()->route('dashboard')->with('success', 'Logged in successfully!');
            }
        }

        return redirect()->back()->with('error', 'Invalid OTP. Try again.');
    }

    return redirect()->back()->withErrors(['email' => 'Please enter your email and password.']);
}

}
