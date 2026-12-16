<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <h1>Login Inventaris Sembako</h1>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <p>
            <label>Email</label><br>
            <input type="email" name="email" value="{{ old('email') }}" required>
            @error('email')
                <br><strong>{{ $message }}</strong>
            @enderror
        </p>

        <p>
            <label>Password</label><br>
            <input type="password" name="password" required>
            @error('password')
                <br><strong>{{ $message }}</strong>
            @enderror
        </p>

        <p>
            <label><input type="checkbox" name="remember"> Ingat saya</label>
        </p>

        <button type="submit">Masuk</button>
    </form>
</body>
</html>