<h1>Daftar Akun</h1>

<form method="POST" action="/register">
    @csrf

    <label>Nama</label>
    <input type="text" name="name" value="{{ old('name') }}">
    @error('name') <p style="color:red">{{ $message }}</p> @enderror

    <label>Email</label>
    <input type="email" name="email" value="{{ old('email') }}">
    @error('email') <p style="color:red">{{ $message }}</p> @enderror

    <label>Password</label>
    <input type="password" name="password">
    @error('password') <p style="color:red">{{ $message }}</p> @enderror

    <label>Konfirmasi Password</label>
    <input type="password" name="password_confirmation">

    <button type="submit">Daftar</button>

</form>

<p>Sudah punya akun? <a href="/login">Silahkan login.</a></p>