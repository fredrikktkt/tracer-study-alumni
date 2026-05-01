<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Tracer Study UNIMA</title>
<link rel="icon" type="image/png" href="{{ asset('images/logounima.png') }}">
<link rel="shortcut icon" type="image/png" href="{{ asset('images/logounima.png') }}">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); padding: 20px; }
        .auth-container { background: white; border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,0.2);
            width: 100%; max-width: 450px; padding: 40px; }
        .brand { text-align: center; margin-bottom: 25px; }
        .brand .logo { width: 85px; height: 85px; margin: 0 auto 15px; display: block; object-fit: contain; }
        .brand h1 { font-size: 22px; color: #1e3a8a; margin-bottom: 5px; }
        .brand p { color: #64748b; font-size: 13px; }
        h2 { font-size: 20px; margin-bottom: 8px; color: #1e293b; }
        .subtitle { color: #64748b; font-size: 13px; margin-bottom: 25px; }
        .form-group { margin-bottom: 18px; }
        .form-label { display: block; margin-bottom: 6px; font-size: 13px; font-weight: 500; color: #334155; }
        .form-control { width: 100%; padding: 12px 14px; border: 1.5px solid #e2e8f0; border-radius: 8px;
            font-size: 14px; font-family: inherit; transition: all 0.2s; }
        .form-control:focus { border-color: #3b82f6; outline: none; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
        .btn-primary { width: 100%; padding: 13px; background: linear-gradient(135deg, #1e40af, #3b82f6);
            color: white; border: none; border-radius: 8px; font-weight: 600; font-size: 14px;
            cursor: pointer; transition: all 0.2s; font-family: inherit; }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 18px rgba(30,64,175,0.3); }
        .alert { padding: 11px 15px; border-radius: 8px; margin-bottom: 16px; font-size: 13px; }
        .alert-danger { background: #fee2e2; color: #991b1b; }
        .alert-success { background: #dcfce7; color: #166534; }
        .text-danger { color: #dc2626; font-size: 12px; margin-top: 4px; display: block; }
        .link-text { text-align: center; margin-top: 18px; font-size: 13px; color: #64748b; }
        .link-text a { color: #1e40af; text-decoration: none; font-weight: 500; }
        .link-text a:hover { text-decoration: underline; }
        .steps { display: flex; justify-content: space-between; margin-bottom: 25px; position: relative; }
        .steps::before { content: ''; position: absolute; top: 14px; left: 0; right: 0; height: 2px; background: #e2e8f0; z-index: 0; }
        .step { background: white; width: 30px; height: 30px; border-radius: 50%; display: flex;
            align-items: center; justify-content: center; font-size: 12px; font-weight: 600;
            border: 2px solid #e2e8f0; color: #94a3b8; position: relative; z-index: 1; }
        .step.active { background: #1e40af; color: white; border-color: #1e40af; }
        .step.done { background: #10b981; color: white; border-color: #10b981; }
        .password-rules { background: #eff6ff; border-radius: 8px; padding: 12px; margin-top: 10px; font-size: 12px; }
        .password-rules li { list-style: none; padding: 3px 0; color: #64748b; }
        .password-rules li.valid { color: #16a34a; }
        @media (max-width: 480px) { .auth-container { padding: 30px 22px; } }
    </style>
</head>
<body>
    <div class="auth-container">
        @yield('content')
    </div>
    @stack('scripts')
</body>
</html>