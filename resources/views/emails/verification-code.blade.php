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
            text-align: center;
        }
        .code {
            font-size: 36px;
            font-weight: bold;
            color: #4F46E5;
            letter-spacing: 8px;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            margin: 20px 0;
        }
        .footer {
            margin-top: 30px;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Halo, {{ $userName }}!</h2>
        <p>Terima kasih telah mendaftar di Z-Health Queue System.</p>
        <p>Berikut adalah kode verifikasi email Anda:</p>
        
        <div class="code">{{ $verificationCode }}</div>
        
        <p>Kode ini akan kadaluarsa dalam 10 menit.</p>
        <p>Jika Anda tidak melakukan pendaftaran, abaikan email ini.</p>
        
        <div class="footer">
            <p>Email otomatis, mohon tidak membalas email ini.</p>
        </div>
    </div>
</body>
</html>
