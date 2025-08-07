<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Illuminate\Support\Facades\Session;

class ForgotPasswordController extends Controller
{
    // public function sendOtp(Request $request)
    // {
    //     $request->validate([
    //         'email' => 'required|email',
    //     ]);

    //     $email = $request->email;
    //     $otp = rand(1000, 9999);

    //     // Save OTP and email in session for later verification
    //     Session::put('otp', $otp);
    //     Session::put('otp_email', $email);

    //     $mail = new PHPMailer(true);

    //     try {
    //         $mail->isSMTP();
    //         $mail->Host = 'smtp.gmail.com';   
    //         $mail->SMTPAuth = true;
    //         $mail->Username = 'shankar.anantkamalstudios@gmail.com'; 
    //         $mail->Password = 'kxkf hquq fnbx hhhs';   
    //         $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    //         $mail->Port = 587;

    //         $mail->setFrom('shankar.anantkamalstudios@gmail.com', 'test');
    //         $mail->addAddress($email);

    //         $mail->isHTML(true);
    //         $mail->Subject = 'Your OTP Code';
    //         $mail->Body = "Your OTP code is <b>$otp</b>. It will expire in 10 minutes.";

    //         $mail->send();

    //         return redirect()->back()->with('success', 'OTP sent to your email!');
    //     } catch (Exception $e) {
    //         return redirect()->back()->with('error', "Mailer Error: {$mail->ErrorInfo}");
    //     }
    // }

    public function sendOtp(Request $request)
{
    $request->validate([
        'email' => 'required|email',
    ]);

    $email = $request->email;
    $otp = rand(1000, 9999);

    Session::put('otp', $otp);
    Session::put('otp_email', $email);

    $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'shankar.anantkamalstudios@gmail.com';
        $mail->Password = 'kxkf hquq fnbx hhhs';
        $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('shankar.anantkamalstudios@gmail.com', 'test');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'MarkOpsMVP Password Reset OTP';
        $mail->Body = "
            <h2>Password Reset Request - MarkOpsMVP</h2>
            <p>We received a request to reset the password for your MarkOpsMVP account.</p>
            <p>Your One-Time Password (OTP) to proceed is:</p>
            <h3 style='color: #00b386;'>$otp</h3>
            <p>This OTP is valid for 10 minutes. If you did not request a password reset, please ignore this email or contact our support immediately.</p>
            <br>
            <p>Thank you,<br>MarkOpsMVP Team</p>
        ";


        $mail->send();

        return redirect()->back()->with('step', 'otp')->with('success', 'OTP sent to your email!');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', "Mailer Error: {$mail->ErrorInfo}");
    }
}

public function verifyOtp(Request $request)
{
    $request->validate([
        'otp' => 'required|numeric',
    ]);

    if ($request->otp == Session::get('otp')) {
        return redirect()->back()->with('step', 'reset')->with('success', 'OTP verified! Set your new password.');
    } else {
        return redirect()->back()->with('step', 'otp')->with('error', 'Invalid OTP. Please try again.');
    }
}

public function updatePassword(Request $request)
{
    $request->validate([
        'password' => 'required|min:6|confirmed',
    ]);

    $email = Session::get('otp_email');

    $user = \App\Models\User::where('email', $email)->first();

    if ($user) {
        $user->password = bcrypt($request->password);
        $user->save();

        Session::forget('otp');
        Session::forget('otp_email');

        return redirect()->back()->with('success', 'Password updated successfully. You can login now.');
    } else {
        return redirect()->back()->with('step', 'reset')->with('error', 'User not found.');
    }
}

    
}