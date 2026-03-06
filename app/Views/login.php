<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #9b0000;
            --glass-bg: rgba(255, 255, 255, 0.08);
            --glass-border: rgba(255, 255, 255, 0.18);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #000000, #1a0000, #330000);
        }

        /* Floating background effect */
        body::before {
            content: "";
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(179, 0, 0, 0.4), transparent 70%);
            top: -150px;
            right: -150px;
            border-radius: 50%;
            filter: blur(80px);
        }

        /* Card */
        .card {
            position: relative;
            width: 380px;
            padding: 40px;
            border-radius: 20px;
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6);
            color: #fff;
            animation: fadeIn .6s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card h2 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: 500;
            letter-spacing: 1px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            margin-bottom: 6px;
            opacity: .8;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            outline: none;
            transition: .3s;
        }

        .form-group input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(155, 0, 0, 0.2);
        }

        .toggle {
            text-align: right;
            font-size: 12px;
            margin-top: 5px;
            cursor: pointer;
            color: #ff4d4d;
        }

        .btn {
            width: 100%;
            padding: 14px;
            margin-top: 10px;
            border: none;
            border-radius: 30px;
            background: linear-gradient(135deg, #800000, #cc0000);
            color: #fff;
            font-weight: 500;
            cursor: pointer;
            transition: .3s;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(204, 0, 0, 0.4);
        }

        .btn.loading {
            opacity: .7;
            pointer-events: none;
        }

        .alert {
            background: rgba(255, 0, 0, 0.15);
            border: 1px solid rgba(255, 0, 0, 0.3);
            padding: 10px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            opacity: .6;
        }
    </style>
</head>

<body>

    <div class="card">

        <center>
            <img src="<?php echo base_url('assets/image/DR_LOGO.png'); ?>" width="37%" height="auto" alt="Logo" />
        </center>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert">
                <?= session()->getFlashdata('error'); ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= base_url('prosesLogin'); ?>" id="loginForm">
            <?= csrf_field(); ?>

            <div class="form-group">
                <label>Username</label>
                <input type="email" name="email" value="<?= old('email'); ?>" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" id="password" required>
                <div class="toggle" id="togglePassword">Show Password</div>
            </div>

            <button type="submit" class="btn" id="loginBtn">LOGIN</button>
        </form>

    </div>

    <script>
        const toggle = document.getElementById("togglePassword");
        const password = document.getElementById("password");

        toggle.addEventListener("click", function() {
            if (password.type === "password") {
                password.type = "text";
                this.textContent = "Hide Password";
            } else {
                password.type = "password";
                this.textContent = "Show Password";
            }
        });

        document.getElementById("loginForm").addEventListener("submit", function() {
            const btn = document.getElementById("loginBtn");
            btn.classList.add("loading");
            btn.innerText = "Authenticating...";
        });
    </script>

</body>

</html>