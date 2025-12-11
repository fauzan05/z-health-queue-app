<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .container {
            background-color: #f9f9f9;
            border-radius: 8px;
            padding: 30px;
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            background-color: #4F46E5;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 6px;
            margin: 20px 0;
            font-weight: bold;
        }
        .button:hover {
            background-color: #4338CA;
        }
        .footer {
            margin-top: 30px;
            font-size: 12px;
            color: #666;
        }
        .link {
            color: #4F46E5;
            word-break: break-all;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Halo, {{ $userName }}!</h2>
        <p>Anda menerima email ini karena kami menerima permintaan reset password untuk akun Anda.</p>
        
        <div style="text-align: center;">
            <a href="{{ $url }}" class="button">Reset Password</a>
        </div>
        
        <p>Link reset password ini akan kadaluarsa dalam {{ $count }} menit.</p>
        
        <p>Jika Anda tidak melakukan permintaan reset password, abaikan email ini.</p>
        
        <p style="margin-top: 30px; font-size: 13px; color: #666;">
            Jika tombol di atas tidak berfungsi, copy dan paste URL berikut ke browser Anda:
        </p>
        <p class="link" style="font-size: 12px;">{{ $url }}</p>
        
        <div class="footer">
            <p>Email otomatis, mohon tidak membalas email ini.</p>
        </div>
    </div>
</body>
</html>
