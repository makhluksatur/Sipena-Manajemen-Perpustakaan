<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - SIPENA Digital Library</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .bg-pattern {
            background-color: #0f172a;
            background-image: radial-gradient(#1e293b 1px, transparent 1px);
            background-size: 20px 20px;
        }
    </style>
</head>
<body class="bg-pattern h-screen flex items-center justify-center p-4">

    <div class="bg-white/10 backdrop-blur-lg border border-white/20 p-8 md:p-12 rounded-3xl shadow-2xl w-full max-w-md text-center text-white relative overflow-hidden">
        
        <div class="absolute -top-10 -left-10 w-32 h-32 bg-blue-500 rounded-full blur-[80px] opacity-50"></div>
        <div class="absolute -bottom-10 -right-10 w-32 h-32 bg-purple-500 rounded-full blur-[80px] opacity-50"></div>

        <div class="relative z-10">
            <div class="w-16 h-16 bg-gradient-to-tr from-blue-600 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg shadow-blue-500/30">
                <span class="text-3xl font-bold">S</span>
            </div>
            <h1 class="text-3xl font-bold mb-2">Selamat Datang di SIPENA</h1>
            <p class="text-gray-300 text-sm mb-8">Sistem Pustaka Elektronik Nusantara</p>

            <form method="POST" action="{{ route('login') }}" class="space-y-4 text-left">
                @csrf
                
                <div>
                    <label class="text-xs font-bold text-gray-400 uppercase tracking-wider ml-1">Email</label>
                    <input type="email" name="email" placeholder="Masukkan email..." required 
                        class="w-full mt-1 px-4 py-3 bg-gray-800/50 border border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-white placeholder-gray-500 transition">
                </div>

                <div>
                    <label class="text-xs font-bold text-gray-400 uppercase tracking-wider ml-1">Password</label>
                    <input type="password" name="password" placeholder="••••••••" required 
                        class="w-full mt-1 px-4 py-3 bg-gray-800/50 border border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-white placeholder-gray-500 transition">
                </div>

                @if ($errors->any())
                    <div class="text-red-400 text-sm text-center">
                        Email atau password salah.
                    </div>
                @endif

                <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl shadow-lg shadow-blue-600/30 transition transform hover:-translate-y-1">
                    Masuk Akun
                </button>
            </form>

            <div class="relative my-6">
                <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-600"></div></div>
                <div class="relative flex justify-center text-sm"><span class="px-2 bg-[#161e2e] text-gray-400 rounded">atau</span></div>
            </div>

            <a href="{{ route('guest.access') }}" class="block w-full py-3 bg-gray-700/50 hover:bg-gray-700 border border-gray-600 text-gray-300 font-semibold rounded-xl transition mb-4">
                Lihat sebagai Tamu
            </a>

            <p class="text-sm text-gray-400">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="text-blue-400 hover:text-blue-300 font-bold underline transition">Daftar Sekarang</a>
                <span class="block text-xs text-gray-600 mt-1">(Khusus Mahasiswa)</span>
            </p>
        </div>
    </div>

</body>
</html>