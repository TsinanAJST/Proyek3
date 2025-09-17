<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>

    <?php if (session()->getFlashdata('error')): ?>
        <p style="color:red"><?= esc(session('error')) ?></p>
    <?php endif; ?>

    <form action="/DashboardMahasiswa/public/auth/attempt" method="post">

        <p>
            <label>Username<br>
                <input type="text" name="username" required>
            </label>
        </p>
        <p>
            <label>Password<br>
                <input type="password" name="password" required>
            </label>
        </p>
        <button type="submit">Login</button>
    </form>
</body>
</html>
