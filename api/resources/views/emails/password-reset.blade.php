<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reset Password - Wisma Binangkit</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            padding: 20px 0;
            border-bottom: 2px solid #1AB65C;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #1AB65C;
        }
        .content {
            padding: 30px 0;
        }
        .button {
            display: inline-block;
            background-color: #1AB65C;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 25px;
            font-weight: bold;
            margin: 20px 0;
        }
        .token-box {
            background-color: #f5f5f5;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            font-size: 18px;
            font-family: monospace;
            letter-spacing: 2px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            padding: 20px 0;
            border-top: 1px solid #eee;
            color: #666;
            font-size: 12px;
        }
        .warning {
            background-color: #fff3cd;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">🏠 Wisma Binangkit</div>
    </div>
    
    <div class="content">
        <h2>Hello, {{ $user->name }}!</h2>
        
        <p>We received a request to reset your password for your Wisma Binangkit account.</p>
        
        <p>Your password reset code is:</p>
        
        <div class="token-box">
            {{ $token }}
        </div>
        
        <p>Enter this code in the app to reset your password.</p>
        
        <div class="warning">
            ⚠️ This code will expire in <strong>1 hour</strong>. If you didn't request this, please ignore this email.
        </div>
        
        <p>For security reasons, never share this code with anyone.</p>
    </div>
    
    <div class="footer">
        <p>© {{ date('Y') }} Wisma Binangkit. All rights reserved.</p>
        <p>This is an automated email. Please do not reply.</p>
    </div>
</body>
</html>
