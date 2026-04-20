<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Alsintan Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .agri-gradient {
            background: radial-gradient(circle at top right, #064e3b, #022c22, #064e3b);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .input-field {
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(16, 185, 129, 0.2);
        }
        .input-field:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.1);
        }
    </style>
</head>
<body class="agri-gradient text-gray-200 min-h-screen flex items-center justify-center py-12 px-6 relative overflow-x-hidden">
    
    <div class="absolute top-[-5%] left-[-5%] w-72 h-72 bg-emerald-500/10 rounded-full blur-[100px]"></div>
    <div class="absolute bottom-[10%] right-[-5%] w-96 h-96 bg-lime-500/10 rounded-full blur-[120px]"></div>

    <div class="glass-card p-8 md:p-10 rounded-3xl w-full max-w-xl shadow-2xl z-10">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-white tracking-tight">Daftar Akun Baru</h2>
            <p class="text-emerald-100/50 text-sm mt-2">Gabung dengan ekosistem Peminjaman Alsintan sekarang</p>
        </div>
        
        @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500/50 text-red-400 p-4 rounded-xl mb-6 text-sm">
                <div class="flex items-center gap-2 mb-1 font-semibold">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    Terdapat kesalahan:
                </div>
                <ul class="list-disc list-inside opacity-90 ml-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" class="space-y-5">
            @csrf
            
            <div>
                <label class="block text-xs font-semibold text-emerald-400 uppercase tracking-widest mb-2 ml-1">Nama Lengkap</label>
                <input type="text" name="full_name" value="{{ old('full_name') }}" required 
                    class="input-field w-full px-4 py-3 rounded-xl text-white outline-none transition-all placeholder:text-gray-600"
                    placeholder="Masukkan nama sesuai KTP">
            </div>

            <div>
                <label class="block text-xs font-semibold text-emerald-400 uppercase tracking-widest mb-2 ml-1">Alamat Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required 
                    class="input-field w-full px-4 py-3 rounded-xl text-white outline-none transition-all placeholder:text-gray-600"
                    placeholder="nama@email.com">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-semibold text-emerald-400 uppercase tracking-widest mb-2 ml-1">Kata Sandi</label>
                    <input type="password" name="password" required 
                        class="input-field w-full px-4 py-3 rounded-xl text-white outline-none transition-all placeholder:text-gray-600"
                        placeholder="••••••••">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-emerald-400 uppercase tracking-widest mb-2 ml-1">Konfirmasi Sandi</label>
                    <input type="password" name="password_confirmation" required 
                        class="input-field w-full px-4 py-3 rounded-xl text-white outline-none transition-all placeholder:text-gray-600"
                        placeholder="••••••••">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-emerald-400 uppercase tracking-widest mb-2 ml-1">
                    Nama Kelompok Tani <span class="text-emerald-100/30 normal-case italic ml-1">(Opsional)</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-emerald-500/40">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </span>
                    <input type="text" name="nama_kelompok_tani" value="{{ old('nama_kelompok_tani') }}" 
                        class="input-field w-full pl-12 pr-4 py-3 rounded-xl text-white outline-none transition-all placeholder:text-gray-600"
                        placeholder="Contoh: Tani Jaya Bersama">
                </div>
            </div>
            
            <button type="submit" 
                class="w-full bg-emerald-500 hover:bg-emerald-400 text-emerald-950 font-bold py-4 rounded-xl mt-4 transition-all transform active:scale-[0.98] shadow-[0_10px_20px_-5px_rgba(16,185,129,0.3)]">
                BUAT AKUN SEKARANG
            </button>
        </form>
        
        <div class="mt-8 pt-6 border-t border-white/5 text-center">
            <p class="text-sm text-emerald-100/40">
                Sudah memiliki akun? 
                <a href="{{ route('login') }}" class="text-emerald-400 hover:text-emerald-300 font-semibold transition-colors ml-1">Login di sini</a>
            </p>
        </div>
    </div>

</body>
</html>