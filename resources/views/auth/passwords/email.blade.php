<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi - CaterFlow</title>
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
            <a href="{{ route('login') }}" class="inline-flex items-center gap-3 text-2xl font-bold text-brand-brown mb-2">
                <img src="{{ asset('assets/img/logo.jpg') }}" alt="Logo CaterFlow" class="h-10 w-10 rounded-full object-cover">
                <span>CaterFlow</span>
            </a>
            <h2 class="font-serif text-2xl font-bold text-brand-brown">Reset Kata Sandi</h2>
            <p class="text-xs text-brand-muted mt-1">Masukkan email Anda untuk menerima instruksi reset kata sandi</p>
        </div>

        @if (session('status'))
            <div class="mb-4 p-3 rounded-xl bg-emerald-100 text-emerald-800 text-xs border border-emerald-200">
                {{ session('status') }}
            </div>
        @endif

        <!-- Form Reset Password -->
        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
           @csrf
        <div>
           <label class="block text-xs font-semibold text-brand-brown mb-1.5">Alamat Email</label>
           <input type="email" name="email" required placeholder="nama@email.com" class="w-full px-4 py-2.5 rounded-xl border border-brand-creamDark text-xs focus:outline-none focus:border-brand-terracota">
        @error('email')
            <span class="text-xs text-rose-600 mt-1 block" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
        </div>

            <button type="submit" class="w-full py-3 bg-brand-terracota hover:bg-[#A85E38] text-white text-xs font-semibold rounded-xl shadow-md transition-all">
                Kirim Tautan Reset
            </button>
        </form>

        <p class="text-center text-xs text-brand-muted mt-6">
            Ingat kata sandi Anda? <a href="{{ route('login') }}" class="font-bold text-brand-terracota hover:underline">Kembali ke Masuk</a>
        </p>
    </div>
</body>
</html>

<!-- -------------------------------------------------------------------------------------------------------- -->


