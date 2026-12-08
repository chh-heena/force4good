<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Force4Good — Admin Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>

<body>
    <div id="login-screen">
        <div class="login-card">
            <div class="login-logo">Force4Good</div>
            <div class="login-sub">Admin Dashboard — authorised access only</div>
            <form action="{{ route('admin.login.submit') }}" method="POST">
                @csrf
                <label class="login-label">Username</label>
                <input class="login-input" id="la-user" name="email" type="email" placeholder="admin email"
                    autocomplete="username" value="{{ old('email') }}" required>
                <label class="login-label">Password</label>
                <input class="login-input" id="la-pass" name="password" type="password" placeholder="••••••••"
                    autocomplete="current-password" required>
                <button class="login-btn" type="submit">Sign in to dashboard →</button>
                @if ($errors->any())
                    <div class="login-error" style="display:block;">{{ $errors->first() }}</div>
                @endif
            </form>
        </div>
    </div>

</body>

</html>