<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Kata Sandi - CaterFlow</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            brown: '#3A1C0E',
                            dark: '#2D1A10',
                            terracota: '#C07047',
                            cream: '#FAF4EE',
                            creamDark: '#E8D9CD',
                            muted: '#7A6558'
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-brand-cream font-sans text-brand-dark min-h-screen flex items-center justify-center p-6">
    <div class="bg-white rounded-3xl border border-brand-creamDark shadow-xl w-full max-w-md p-8">
        <!-- Logo Header -->
        <div class="text-center mb-6">
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-3 text-2xl font-bold text-brand-brown mb-2">
                <img src="{{ asset('assets/img/logo.jpg') }}" alt="Logo CaterFlow" class="h-10 w-10 rounded-full object-cover">
                <span>CaterFlow</span>
            </a>
            <h2 class="font-serif text-2xl font-bold text-brand-brown">Buat Kata Sandi Baru</h2>
            <p class="text-xs text-brand-muted mt-1">Masukkan kata sandi baru untuk akun Anda</p>
        </div>

        <!-- Form Reset Password (Mengarahkan ke password.update) -->
        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf

            <!-- Token Keamanan Reset Password Laravel -->
            <input type="hidden" name="token" value="{{ $token }}">

            <!-- Input Email -->
            <div>
                <label class="block text-xs font-semibold text-brand-brown mb-1.5">Alamat Email</label>
                <input type="email" name="email" value="{{ $email ?? old('email') }}" required readonly class="w-full px-4 py-2.5 rounded-xl border border-brand-creamDark bg-gray-50 text-xs focus:outline-none">
                @error('email')
                    <span class="text-rose-600 text-[10px] mt-1 block">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Input Password Baru -->
            <div>
                <label class="block text-xs font-semibold text-brand-brown mb-1.5">Kata Sandi Baru</label>
                <input type="password" name="password" required placeholder="Minimal 8 karakter" class="w-full px-4 py-2.5 rounded-xl border border-brand-creamDark text-xs focus:outline-none focus:border-brand-terracota">
                @error('password')
                    <span class="text-rose-600 text-[10px] mt-1 block">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Input Konfirmasi Password Baru -->
            <div>
                <label class="block text-xs font-semibold text-brand-brown mb-1.5">Konfirmasi Kata Sandi Baru</label>
                <input type="password" name="password_confirmation" required placeholder="Ulangi kata sandi baru" class="w-full px-4 py-2.5 rounded-xl border border-brand-creamDark text-xs focus:outline-none focus:border-brand-terracota">
            </div>

            <button type="submit" class="w-full py-3 bg-brand-terracota hover:bg-[#A85E38] text-white text-xs font-semibold rounded-xl shadow-md transition-all">
                Simpan Kata Sandi Baru
            </button>
        </form>

        <!-- Link ke Halaman Login -->
        <p class="text-center text-xs text-brand-muted mt-6">
            Batal reset? <a href="{{ route('login') }}" class="font-bold text-brand-terracota hover:underline">Kembali ke Masuk</a>
        </p>
    </div>
</body>
</html>

<!-- ---------------------------------------------------------------------------------------------------------- -->

