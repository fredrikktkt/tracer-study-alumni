<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7fc; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #1e40af, #3b82f6); padding: 30px; text-align: center; color: white; }
        .header h1 { margin: 0; font-size: 24px; }
        .content { padding: 40px 30px; text-align: center; }
        .code-box { background: #eff6ff; border: 2px dashed #3b82f6; border-radius: 10px; padding: 25px; margin: 25px 0; }
        .code { font-size: 42px; font-weight: bold; color: #1e40af; letter-spacing: 8px; }
        .footer { background: #f1f5f9; padding: 20px; text-align: center; font-size: 12px; color: #64748b; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎓 Tracer Study UNIMA</h1>
            <p>Universitas Negeri Manado</p>
        </div>
        <div class="content">
            <h2>Verifikasi Email Anda</h2>
            <p>Gunakan kode berikut untuk melanjutkan pendaftaran:</p>
            <div class="code-box">
                <div class="code">{{ $code }}</div>
            </div>
            <p>Kode ini berlaku selama <strong>10 menit</strong>.</p>
            <p>Jika Anda tidak melakukan pendaftaran, abaikan email ini.</p>
        </div>
        <div class="footer">
            © {{ date('Y') }} Universitas Negeri Manado. All rights reserved.
        </div>
    </div>
</body>
</html>