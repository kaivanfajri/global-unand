<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verifikasi</title>
    <style>
        @import url('https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css');

        body {
            font-family: Arial, sans-serif;
            background-color: #f3f4f6;
            margin: 0;
            padding: 5px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-top: 40px;
        }

        .header {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
        }

        .header img {
            height: 48px;
        }

        .content {
            padding: 20px;
        }

        .content h2 {
            font-size: 24px;
            color: #333333;
            margin-bottom: 16px;
            margin-top: 16px;
        }

        .content p {
            font-size: 16px;
            color: #666666;
            margin-bottom: 24px;
        }

        .button {
            display: inline-block;
            background-color: #418B49;
            color: #ffffff;
            font-weight: bold;
            padding: 12px 24px;
            border-radius: 4px;
            text-decoration: none;
            text-align: center;
            font-size: 16px;
        }

        .button:hover {
            background-color: #357a41;
        }

        .footer {
            padding: 20px;
            text-align: left;
            margin-bottom: 16px
        }

        .footer p {
            font-size: 14px;
            color: #999999;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="https://www.unand.ac.id/images/konten/unand-emas-small.png" alt="Logo">
        </div>
        <div class="content">
            <h2>Halo, {{ $notifiable->nama }}</h2>
            <p>Akun Anda Telah Diverifikasi oleh Admin, silakan Melakukan Login.</p>
            <a href="{{ url('https://global.unand.ac.id/sub-wcu/dosen') }}" class="button">LOGIN SEKARANG</a>
        </div>
        <div class="footer">
            <p>Terimakasih telah mendaftar</p>
        </div>
    </div>
</body>
</html>
