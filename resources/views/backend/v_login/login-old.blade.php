<h3>{{ $judul }}</h3>

@if(session()->has('error'))
    <div style="color: red;">
        <strong>{{ session('error') }}</strong>
    </div>
@endif

<form action="{{ route('backend.login') }}" method="post">
    @csrf
    <label>User</label><br>
    <input type="text" name="email" value="{{ old('email') }}" placeholder="Masukkan Email"><br>

    <label>Password</label><br>
    <input type="password" name="password" placeholder="Masukkan Password"><br>

    <button type="submit">Login</button>
</form>
