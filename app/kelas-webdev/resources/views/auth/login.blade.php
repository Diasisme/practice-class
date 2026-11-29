<h1>Login</h1>

<form method="POST" action="/login">
    @csrf

    <label>Email</label>
    <input type="email" name="email" value="{{ old('email') }}">
    @error('email') <p style="color:red">{{ $message }}</p> @enderror

    <label>Password</label>
    <input type="password" name="password">

    <button type="submit">Daftar</button>

</form>

<p>Belum punya akun? <a href="/register">Daftar di sini.</a></p>