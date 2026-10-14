<!doctype html>
    <html>
    <head>
        <meta charset="utf-8">
        <title>Login - Questionnaire POC</title>
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <style>
            body{font-family:Arial,Helvetica,sans-serif;background:#f6f9fb;padding:18px;display:flex;align-items:center;justify-content:center;height:100vh;margin:0}
            .card{background:white;padding:30px;border-radius:10px;box-shadow:0 12px 30px rgba(0,0,0,0.06);width:100%;max-width:400px}
            input{width:100%;padding:10px;margin:10px 0;border:1px solid #ddd;border-radius:5px;box-sizing:border-box}
            button{width:100%;padding:10px;background:#0ea5a4;color:white;border:none;border-radius:5px;cursor:pointer;font-size:16px}
            .error{color:red;margin-bottom:10px;font-size:14px}
            .logo{height:56px;display:block;margin:0 auto 20px}
        </style>
    </head>
    <body>
        <div class="card">
            <img src="<?php echo htmlspecialchars($logoPath); ?>" class="logo" alt="logo">
            <h2 style="text-align:center;margin-top:0">Login</h2>
            <?php if($loginError): ?><div class="error"><?php echo htmlspecialchars($loginError); ?></div><?php endif; ?>
            <form method="post">
                <input type="hidden" name="action" value="login">
                <label>Username</label>
                <input type="text" name="username" required>
                <label>Password</label>
                <input type="password" name="password" required>
                <button type="submit">Sign In</button>
            </form>
        </div>
    </body>
</html>