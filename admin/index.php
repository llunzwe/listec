<?php
/**
 * LISTEC – Public Landing Page
 * No login required.
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LISTEC – Limpopo Institute of Science & Technology</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700;900&display=swap');
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Lato',sans-serif; background:linear-gradient(135deg,#062958,#0a3d7a); min-height:100vh; display:flex; align-items:center; justify-content:center; }
        .container { text-align:center; color:white; padding:40px 20px; max-width:600px; }
        .logo { font-size:48px; margin-bottom:20px; }
        h1 { font-size:36px; font-weight:800; margin-bottom:10px; }
        p { font-size:18px; opacity:0.9; margin-bottom:30px; }
        .btn-group { display:flex; gap:20px; justify-content:center; flex-wrap:wrap; }
        .btn { padding:16px 40px; border-radius:12px; font-size:16px; font-weight:700; text-decoration:none; transition:all 0.3s; display:inline-flex; align-items:center; gap:10px; }
        .btn-primary { background:#F01E00; color:white; }
        .btn-primary:hover { background:#d01700; transform:translateY(-2px); box-shadow:0 10px 30px rgba(240,30,0,0.3); }
        .btn-outline { background:transparent; color:white; border:2px solid rgba(255,255,255,0.5); }
        .btn-outline:hover { background:rgba(255,255,255,0.1); border-color:white; }
        .footer { margin-top:40px; font-size:14px; opacity:0.7; }
    </style>
</head>
<body>
<div class="container">
    <div class="logo"><i class="fas fa-graduation-cap"></i></div>
    <h1>Limpopo Institute of Science & Technology</h1>
    <p>Student Registration & Administration Portal</p>
    <div class="btn-group">
        <a href="../public/register.php" class="btn btn-primary"><i class="fas fa-user-plus"></i> Register New Student</a>
        <a href="../admin/login.php" class="btn btn-outline"><i class="fas fa-sign-in-alt"></i> Admin Login</a>
    </div>
    <div class="footer">© 2026 LISTEC – All Rights Reserved</div>
</div>
</body>
</html>