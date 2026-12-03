<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-title">
                Login
            </div>
            @error('email')
                <div class="error">
                    {{ $message }}
                </div>
            @enderror
            <form action="{{ route('login') }}" method='post'>
                @csrf 
                <div class="form">
                    <label for="email">Email</label><br>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="admin@mail.com" required autofocus>
                </div>
                <div class="form">
                    <label for="password">Password</label><br>
                    <input type="password" name="password" id="password" placeholder="password">
                </div>
                <button type="submit" class="btn-login">Masuk</button>
            </form>
        </div>
    </div>
</body>
</html>