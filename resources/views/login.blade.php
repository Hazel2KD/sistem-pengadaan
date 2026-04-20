<!DOCTYPE html>
<html>

<head>
    <title>Login Sistem Pengadaan</title>
</head>

<body>

    <h2>Login Sistem Pengadaan Barang</h2>

    @if(session('error'))
    <p style="color:red">{{ session('error') }}</p>
    @endif

    <form action="/login" method="POST">
        @csrf

        <label>Email</label><br>
        <input type="email" name="email"><br><br>

        <label>Password</label><br>
        <input type="password" name="password"><br><br>

        <button type="submit"
            class="w-full py-4 bg-[#1a3a32] hover:bg-[#244d42] text-white font-black text-sm uppercase tracking-widest rounded-xl shadow-xl transition-all">
            Masuk Ke Sistem
        </button>

        <div class="h-1.5 w-16 bg-[#1a3a32] mx-auto mt-2 rounded-full"></div>
    </form>

</body>

</html>