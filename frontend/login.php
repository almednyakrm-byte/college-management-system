<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(to bottom, #1a1d23, #2c2f36);
            background-size: 100% 300px;
            background-position: 0% 100%;
            transition: background-position 1s linear;
        }
        .glassmorphic {
            background: linear-gradient(90deg, #1a1d23 0%, #2c2f36 100%);
            background-clip: padding-box;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .glassmorphic::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, #1a1d23 0%, #2c2f36 100%);
            background-clip: padding-box;
            border-radius: 10px;
            opacity: 0.5;
        }
        .glassmorphic::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, #1a1d23 0%, #2c2f36 100%);
            background-clip: padding-box;
            border-radius: 10px;
            opacity: 0.5;
            transform: scale(1.05);
            z-index: -1;
        }
    </style>
</head>
<body class="bg-gray-900">
    <div class="max-w-md mx-auto p-8 mt-24 glassmorphic">
        <h2 class="text-3xl text-slate-900 font-bold mb-4">Login</h2>
        <form id="login-form">
            <div class="mb-4">
                <label for="username" class="block text-slate-100 font-bold mb-2">Username</label>
                <input type="text" id="username" name="username" class="w-full p-2 text-slate-100 border border-slate-600 rounded-lg focus:outline-none focus:ring focus:ring-indigo-500" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" required>
                <div id="username-error" class="text-red-500 hidden"></div>
            </div>
            <div class="mb-4">
                <label for="password" class="block text-slate-100 font-bold mb-2">Password</label>
                <input type="password" id="password" name="password" class="w-full p-2 text-slate-100 border border-slate-600 rounded-lg focus:outline-none focus:ring focus:ring-indigo-500" required>
                <div id="password-error" class="text-red-500 hidden"></div>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">Login</button>
            <p class="text-slate-100 mt-4">Don't have an account? <a href="register.php" class="text-indigo-500 hover:text-indigo-700">Register</a></p>
        </form>
    </div>

    <script>
        const form = document.getElementById('login-form');
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            const response = await fetch('../backend/auth.php?action=login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ username, password })
            });
            const data = await response.json();
            if (data.success) {
                window.location.href = 'dashboard.php';
            } else {
                if (data.username_error) {
                    document.getElementById('username-error').textContent = data.username_error;
                    document.getElementById('username-error').classList.remove('hidden');
                } else {
                    document.getElementById('username-error').classList.add('hidden');
                }
                if (data.password_error) {
                    document.getElementById('password-error').textContent = data.password_error;
                    document.getElementById('password-error').classList.remove('hidden');
                } else {
                    document.getElementById('password-error').classList.add('hidden');
                }
            }
        });
    </script>
</body>
</html>