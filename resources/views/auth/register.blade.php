<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - SIPENA Digital Library</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Background Pattern sama dengan Login */
        .bg-pattern {
            background-color: #0f172a;
            background-image: radial-gradient(#1e293b 1px, transparent 1px);
            background-size: 20px 20px;
        }
    </style>
</head>
<body class="bg-pattern min-h-screen flex items-center justify-center p-4 overflow-y-auto">

    <div class="bg-white/10 backdrop-blur-lg border border-white/20 p-8 md:p-10 rounded-3xl shadow-2xl w-full max-w-md text-center text-white relative overflow-hidden my-8">
        
        <div class="absolute -top-10 -left-10 w-32 h-32 bg-blue-500 rounded-full blur-[80px] opacity-50"></div>
        <div class="absolute -bottom-10 -right-10 w-32 h-32 bg-purple-500 rounded-full blur-[80px] opacity-50"></div>

        <div class="relative z-10 mb-6">
            <div class="w-12 h-12 bg-gradient-to-tr from-blue-600 to-purple-600 rounded-xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-blue-500/30">
                <span class="text-2xl font-bold">S</span>
            </div>
            <h1 class="text-2xl font-bold mb-1">Buat Akun Baru</h1>
            <p class="text-gray-300 text-sm">Khusus Mahasiswa</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 bg-red-500/20 border border-red-500/50 text-red-200 text-sm rounded-lg p-3 text-left">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-4 text-left relative z-10">
            @csrf
            
            <div>
                <label class="text-xs font-bold text-gray-400 uppercase tracking-wider ml-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Raisa Andriana" required autofocus
                    class="w-full mt-1 px-4 py-3 bg-gray-800/50 border border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-white placeholder-gray-500 transition">
            </div>

            <div>
                <label class="text-xs font-bold text-gray-400 uppercase tracking-wider ml-1">Email Mahasiswa</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@ac.id" required 
                    class="w-full mt-1 px-4 py-3 bg-gray-800/50 border border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-white placeholder-gray-500 transition">
            </div>

            <div>
                <label class="text-xs font-bold text-gray-400 uppercase tracking-wider ml-1">Password</label>
                <input type="password" name="password" placeholder="Minimal 8 karakter" required minlength="8"
                    class="w-full mt-1 px-4 py-3 bg-gray-800/50 border border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-white placeholder-gray-500 transition">
            </div>

            <div>
                <label class="text-xs font-bold text-gray-400 uppercase tracking-wider ml-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" placeholder="Ulangi password..." required minlength="8"
                    class="w-full mt-1 px-4 py-3 bg-gray-800/50 border border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-white placeholder-gray-500 transition">
            </div>

            <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl shadow-lg shadow-blue-600/30 transition transform hover:-translate-y-1 mt-6">
                Daftar Sekarang
            </button>
        </form>

        <p class="text-sm text-gray-400 mt-6 relative z-10">
            Sudah punya akun? 
            <a href="{{ route('portal') }}" class="text-blue-400 hover:text-blue-300 font-bold underline transition">Masuk disini</a>
        </p>
    </div>

</body>
</html>