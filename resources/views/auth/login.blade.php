<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke CaterFlow</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome Ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom Palette CaterFlow -->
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

<body class="bg-brand-cream font-sans antialiased text-brand-dark">

    <div class="min-h-screen flex flex-col md:flex-row">

        <!-- SISI KIRI (Branding Banner - Brown Background) -->
        <div class="md:w-1/2 bg-brand-brown text-amber-50 p-8 md:p-16 flex flex-col justify-between relative bg-cover bg-center"
            style="background-image: linear-gradient(rgba(58, 28, 14, 0.9), rgba(58, 28, 14, 0.92)), url('assets/images/auth-bg.jpg');">

            <!-- Kembali ke Beranda -->
            <div>
                <a href="{{ route('landing') }}"
                    class="inline-flex items-center gap-2 text-xs md:text-sm text-brand-creamDark hover:text-white transition-colors">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke beranda
                </a>
            </div>

            <!-- Content Utama Banner -->
            <div class="my-12 md:my-0 max-w-md">
                <div class="text-2xl md:text-3xl font-bold text-white flex items-center gap-3 mb-8">
                    <img src="assets/img/logo.jpg" alt="Logo CaterFlow" class="h-20 w-15 rounded-full object-cover">
                    CaterFlow
                </div>
                <h1 class="font-serif text-3xl md:text-5xl font-normal leading-tight mb-4 text-amber-50">
                    Setiap acara layak mendapat sajian <span class="italic text-[#E6AA8E]">yang istimewa.</span>
                </h1>
                <p class="text-sm md:text-base text-[#D4B9AC] leading-relaxed">
                    Rencanakan menu, atur budget, dan pantau pesanan dalam satu tempat.
                </p>
            </div>

            <!-- Footer Banner -->
            <div class="text-xs text-[#A88B7D]">
                Dipercaya lebih dari 500 pelanggan di Jabodetabek.
            </div>
        </div>

        <!-- SISI KANAN (Form Login - Cream Background) -->
        <div class="md:w-1/2 bg-brand-cream p-8 md:p-16 flex items-center justify-center">
            <div class="w-full max-w-md">

                <span class="text-xs font-bold tracking-widest text-brand-terracota uppercase block mb-2">SELAMAT
                    DATANG</span>
                <h2 class="font-serif text-3xl text-brand-brown font-medium mb-1">Masuk ke CaterFlow</h2>
                <p class="text-xs md:text-sm text-brand-muted mb-8">Lanjutkan merencanakan sajian spesial Anda.</p>

                <!-- Tab Line Header (Garis Full Selebar Form & Tulisan Login di Tengah) -->
                <div class="border-b-2 border-brand-terracota mb-8 text-center">
                    <span class="inline-block pb-3 text-sm font-semibold text-brand-terracota">
                        Login
                    </span>
                </div>

                <!-- Form Login -->
                <form action="{{ route('login')}}" method="POST" class="space-y-5">
                   @csrf
                    <div>
                        <label for="email" class="block text-xs font-semibold text-brand-dark mb-1.5">Email</label>
                        <input type="email" id="email" name="email" placeholder="Masukkan email Anda" required
                            class="w-full px-4 py-3 rounded-lg border border-[#E2D5CB] bg-white text-sm focus:outline-none focus:border-brand-terracota transition-colors">
                            @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                            @enderror
                    </div>

                    <div>
                        <label for="password"
                            class="block text-xs font-semibold text-brand-dark mb-1.5">Password</label>
                        <input type="password" id="password" name="password" placeholder="Masukkan password" required
                            class="w-full px-4 py-3 rounded-lg border border-[#E2D5CB] bg-white text-sm focus:outline-none focus:border-brand-terracota transition-colors">
                            @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                            @enderror
                    </div>

                    <div class="text-right">
                        <a href="{{ route('password.request') }}" class="text-xs text-brand-muted hover:underline">Forgot your password?</a>
                    </div>

                    <button type="submit"
                        class="w-full py-3.5 bg-brand-terracota text-white rounded-lg font-semibold text-sm hover:bg-[#A85E38] transition-all shadow-md flex items-center justify-center gap-2">
                        Masuk ke Akun <i class="fa-solid fa-arrow-right text-xs"></i>
                    </button>
                </form>

                <div class="text-center mt-6 text-xs text-brand-muted">
                    Don't have an account? <a href="{{ route('register') }}"
                        class="text-brand-terracota font-semibold hover:underline">Sign Up</a>
                </div>

            </div>
        </div>

    </div>

</body>

</html>

<!-- ------------------------------------------------------------------------------------------------------ -->


