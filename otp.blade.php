<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #0f172a; margin: 0; padding: 0; color: #ffffff; }
        .container { max-width: 600px; margin: 40px auto; background: #1e293b; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        .header { background: linear-gradient(135deg, #0ea5e9, #6366f1); padding: 30px; text-align: center; }
        .header h1 { margin: 0; color: white; font-size: 24px; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; }
        .content { padding: 40px; text-align: center; }
        .message { color: #94a3b8; font-size: 16px; margin-bottom: 30px; line-height: 1.6; }
        .otp-box { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 20px; display: inline-block; margin-bottom: 30px; }
        .otp-code { font-size: 48px; font-weight: 800; color: #38bdf8; letter-spacing: 5px; margin: 0; text-shadow: 0 0 20px rgba(56, 189, 248, 0.3); }
        .footer { padding: 20px; text-align: center; background: #0f172a; color: #64748b; font-size: 12px; }
        .warning { color: #f87171; font-size: 14px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Gari Ghar</h1>
        </div>
        <div class="content">
            <p class="message" style="color: #cbd5e1;">You requested a password reset. Use the verification code below to proceed.</p>
            
            <div class="otp-box">
                <p class="otp-code">{{ $otp }}</p>
            </div>
            
            <p class="message">This code will expire in <strong>2 minutes</strong>.</p>
            
            <p class="warning">If you did not request this, please ignore this email.</p>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} Gari Ghar. All rights reserved.
        </div>
    </div>
</body>
</html>
