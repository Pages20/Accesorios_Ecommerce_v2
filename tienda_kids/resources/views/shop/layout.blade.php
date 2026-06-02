<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dolce Capelli - Accessori per Capelli Bambini')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://api.fontsource.org/fonts/lato/latin.css" rel="stylesheet">
    <link href="https://api.fontsource.org/fonts/playfair-display/latin.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        rosa: { 50:'#fff0f3', 100:'#ffe0e6', 200:'#ffc8d6', 300:'#ffa0b8', 400:'#ff7599', 500:'#ff4d7a', 600:'#e6335e', 700:'#c4264a' },
                        lila: { 50:'#f5f0ff', 100:'#ebe0ff', 200:'#d4bfff', 300:'#b38fff', 400:'#9966ff', 500:'#7b3ff2', 600:'#6b21e8' },
                        crema: '#fdf9f6',
                    },
                    fontFamily: {
                        display: ['Playfair Display', 'serif'],
                        body: ['Lato', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        * { scroll-behavior: smooth; }
        body { font-family: 'Lato', sans-serif; overflow-x: hidden; }
        .font-display { font-family: 'Playfair Display', serif; }
        @keyframes fadeInUp { from { opacity:0; transform:translateY(40px); } to { opacity:1; transform:translateY(0); } }
        @keyframes float { 0%,100% { transform:translateY(0) rotate(0deg); } 25% { transform:translateY(-8px) rotate(1deg); } 75% { transform:translateY(-4px) rotate(-1deg); } }
        @keyframes floatSlow { 0%,100% { transform:translateY(0); } 50% { transform:translateY(-12px); } }
        @keyframes pulse-soft { 0%,100% { transform:scale(1); } 50% { transform:scale(1.05); } }
        @keyframes gradient-shift { 0% { background-position:0% 50%; } 50% { background-position:100% 50%; } 100% { background-position:0% 50%; } }
        @keyframes slideInCart { from { transform:translateX(100%); opacity:0; } to { transform:translateX(0); opacity:1; } }
        @keyframes heartBeat { 0% { transform:scale(1); } 15% { transform:scale(1.3); } 30% { transform:scale(1); } 45% { transform:scale(1.2); } 100% { transform:scale(1); } }
        .animate-on-scroll { opacity:0; transform:translateY(40px); transition:all 0.8s cubic-bezier(0.4,0,0.2,1); }
        .animate-on-scroll.visible { opacity:1; transform:translateY(0); }
        .product-card { transition:all 0.4s cubic-bezier(0.4,0,0.2,1); }
        .product-card:hover { transform:translateY(-12px); box-shadow:0 25px 50px rgba(255,77,122,0.12); }
        .product-img { transition:transform 0.6s cubic-bezier(0.4,0,0.2,1), opacity 0.4s ease; }
        .product-card:hover .product-img { transform:scale(1.05); }

        /* Card image swap on hover */
        .card-img-container { position:relative; overflow:hidden; }
        .card-img-container .img-product,
        .card-img-container .img-model {
            position:absolute;
            top:0; left:0;
            width:100%; height:100%;
            object-fit:cover;
            transition:opacity 0.4s ease;
        }
        .card-img-container .img-model { opacity:0; }
        .card-img-container:hover .img-model { opacity:1; }
        .card-img-container:hover .img-product { opacity:0; }
        .btn-primary {
            background:linear-gradient(135deg, #ff4d7a, #7b3ff2);
            transition:all 0.3s ease; position:relative; overflow:hidden;
        }
        .btn-primary:hover { transform:translateY(-3px); box-shadow:0 12px 30px rgba(255,77,122,0.4); }
        .btn-secondary {
            border:2px solid #ff4d7a; color:#ff4d7a;
            transition:all 0.3s ease;
        }
        .btn-secondary:hover { background:linear-gradient(135deg, #ff4d7a, #7b3ff2); color:white; border-color:transparent; }
        .glass { background:rgba(255,255,255,0.9); backdrop-filter:blur(20px); }
        .hero-gradient {
            background:linear-gradient(135deg, #fff0f3 0%, #f5f0ff 30%, #ffe0e6 60%, #ebe0ff 100%);
            background-size:400% 400%;
            animation:gradient-shift 15s ease infinite;
        }
        .gradient-text {
            background:linear-gradient(135deg, #ff4d7a, #7b3ff2, #ff4d7a);
            background-size:200% auto;
            -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;
            animation:gradient-shift 3s ease infinite;
        }
        .floating-element { animation:floatSlow 4s ease-in-out infinite; }
        .floating-element:nth-child(2) { animation-delay:1s; }
        .floating-element:nth-child(3) { animation-delay:2s; }
        .category-card { transition:all 0.5s cubic-bezier(0.4,0,0.2,1); }
        .category-card:hover { transform:translateY(-16px) scale(1.02); }
        .category-card:hover .cat-icon { transform:rotate(10deg) scale(1.1); }
        .cat-icon { transition:transform 0.5s cubic-bezier(0.4,0,0.2,1); }
        .filter-btn { transition:all 0.3s cubic-bezier(0.4,0,0.2,1); }
        .filter-btn.active { background:linear-gradient(135deg, #ff4d7a, #7b3ff2); color:white; transform:scale(1.05); box-shadow:0 4px 15px rgba(255,77,122,0.3); }

        /* Custom scrollbar for product info panel */
        .scrollbar-thin::-webkit-scrollbar { width: 4px; }
        .scrollbar-thin::-webkit-scrollbar-track { background: #f5f0ff; border-radius: 10px; }
        .scrollbar-thin::-webkit-scrollbar-thumb { background: linear-gradient(135deg, #ff4d7a, #7b3ff2); border-radius: 10px; }
        .scrollbar-thin::-webkit-scrollbar-thumb:hover { background: #ff4d7a; }
        .filter-btn:hover:not(.active) { transform:scale(1.05); box-shadow:0 4px 15px rgba(0,0,0,0.08); }
        .nav-link { position:relative; }
        .nav-link::after { content:''; position:absolute; bottom:-4px; left:0; width:0; height:2px; background:linear-gradient(135deg, #ff4d7a, #7b3ff2); transition:width 0.3s cubic-bezier(0.4,0,0.2,1); }
        .nav-link:hover::after { width:100%; }
        #navbar { background: rgba(255,255,255,0.95); }
        #navbar.navbar-small { background: rgba(255,255,255,0.88); backdrop-filter: blur(12px); box-shadow:0 18px 40px rgba(0,0,0,0.08); }
        #navbar .nav-inner { height: 5rem; transition: height 0.3s ease; }
        #navbar.navbar-small .nav-inner { height: 4.25rem; }
        .cart-overlay { background:rgba(0,0,0,0.6); backdrop-filter:blur(8px); }
        .cart-sidebar { animation:slideInCart 0.4s cubic-bezier(0.4,0,0.2,1) forwards; }
        .testimonial-card { transition:all 0.4s cubic-bezier(0.4,0,0.2,1); }
        .testimonial-card:hover { transform:translateY(-8px); box-shadow:0 20px 40px rgba(0,0,0,0.08); }

        /* Tooltip styles */
        .tooltip { position:relative; }
        .tooltip::after {
            content:attr(data-tooltip);
            position:absolute;
            bottom:120%;
            left:50%;
            transform:translateX(-50%) translateY(4px);
            background:#1f2937;
            color:white;
            padding:4px 10px;
            border-radius:6px;
            font-size:12px;
            white-space:nowrap;
            opacity:0;
            pointer-events:none;
            transition:all 0.2s ease;
            z-index:50;
        }
        .tooltip::before {
            content:'';
            position:absolute;
            bottom:calc(120% - 4px);
            left:50%;
            transform:translateX(-50%) translateY(4px);
            border:4px solid transparent;
            border-top-color:#1f2937;
            opacity:0;
            pointer-events:none;
            transition:all 0.2s ease;
            z-index:50;
        }
        .tooltip:hover::after,
        .tooltip:hover::before {
            opacity:1;
            transform:translateX(-50%) translateY(0);
        }
        ::-webkit-scrollbar { width:8px; }
        ::-webkit-scrollbar-track { background:#f5f0ff; }
        ::-webkit-scrollbar-thumb { background:linear-gradient(#ff4d7a, #7b3ff2); border-radius:4px; }
        .marquee-bar { background:linear-gradient(135deg, #ff4d7a, #7b3ff2); }
        .img-zoom-container { overflow:hidden; }
        .img-zoom-container img { transition:transform 0.5s ease; }
        .img-zoom-container:hover img { transform:scale(1.15); }
    </style>
    @stack('styles')
</head>
<body class="bg-crema text-gray-800">

    <!-- Navbar -->
    <nav id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-500 bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 nav-inner">
            <div class="flex items-center justify-between h-20">
                <a href="{{ route('shop') }}" class="flex items-center space-x-3 group">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-rosa-500 to-lila-500 flex items-center justify-center shadow-md group-hover:shadow-lg transition-shadow nav-logo-icon">
                        <span class="text-white text-2xl">✿</span>
                    </div>
                    <div>
                        <span class="font-display text-2xl font-bold gradient-text">Dolce Capelli</span>
                        <p class="text-xs text-lila-400 tracking-widest uppercase">Bambini</p>
                    </div>
                </a>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('shop') }}" class="nav-link text-gray-700 hover:text-rosa-500 font-medium transition-colors">Home</a>
                    <a href="{{ route('shop') }}#categorias" class="nav-link text-gray-700 hover:text-rosa-500 font-medium transition-colors">Categorie</a>
                    <a href="{{ route('shop') }}#productos" class="nav-link text-gray-700 hover:text-rosa-500 font-medium transition-colors">Prodotti</a>
                    <a href="{{ route('shop') }}#nosotros" class="nav-link text-gray-700 hover:text-rosa-500 font-medium transition-colors">Chi Siamo</a>
                    <a href="{{ route('shop') }}#contacto" class="nav-link text-gray-700 hover:text-rosa-500 font-medium transition-colors">Contatti</a>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('cart') }}" class="relative p-2.5 text-gray-700 hover:text-rosa-500 transition-colors rounded-full hover:bg-rosa-50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        <span id="cartCount" class="absolute -top-0.5 -right-0.5 w-5 h-5 bg-gradient-to-r from-rosa-500 to-lila-500 text-white text-xs rounded-full flex items-center justify-center font-bold">{{ session('cart') ? collect(session('cart'))->sum('quantity') : 0 }}</span>
                    </a>
                    <button onclick="document.getElementById('mobileMenu').classList.toggle('hidden')" class="md:hidden p-2.5 text-gray-700 rounded-full hover:bg-rosa-50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>
            </div>
        </div>
        <div id="mobileMenu" class="hidden md:hidden glass border-t border-rosa-100">
            <div class="px-4 py-6 space-y-1">
                <a href="{{ route('shop') }}" class="block px-4 py-3 rounded-xl text-gray-700 hover:text-rosa-500 hover:bg-rosa-50 font-medium">Home</a>
                <a href="{{ route('shop') }}#categorias" class="block px-4 py-3 rounded-xl text-gray-700 hover:text-rosa-500 hover:bg-rosa-50 font-medium">Categorie</a>
                <a href="{{ route('shop') }}#productos" class="block px-4 py-3 rounded-xl text-gray-700 hover:text-rosa-500 hover:bg-rosa-50 font-medium">Prodotti</a>
                <a href="{{ route('shop') }}#nosotros" class="block px-4 py-3 rounded-xl text-gray-700 hover:text-rosa-500 hover:bg-rosa-50 font-medium">Chi Siamo</a>
                <a href="{{ route('cart') }}" class="block px-4 py-3 rounded-xl text-gray-700 hover:text-rosa-500 hover:bg-rosa-50 font-medium">Carrello</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-20">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-rosa-500 to-lila-500 flex items-center justify-center">
                            <span class="text-white text-xl">✿</span>
                        </div>
                        <span class="font-display text-xl font-bold">Dolce Capelli</span>
                    </div>
                    <p class="text-gray-400 text-sm">Accessori artigianali per capelli, fatti con amore in Italia per le tue bambine.</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Categorie</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-rosa-400">Fiocchi</a></li>
                        <li><a href="#" class="hover:text-rosa-400">Cerchietti</a></li>
                        <li><a href="#" class="hover:text-rosa-400">Clip & Mollette</a></li>
                        <li><a href="#" class="hover:text-rosa-400">Elastici</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Assistenza</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-rosa-400">Spedizioni</a></li>
                        <li><a href="#" class="hover:text-rosa-400">Resi</a></li>
                        <li><a href="#" class="hover:text-rosa-400">FAQ</a></li>
                        <li><a href="#" class="hover:text-rosa-400">Contattaci</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Pagamenti Sicuri</h4>
                    <div class="flex gap-3 text-2xl">
                        <span>💳</span><span>🅿️</span><span>🏦</span>
                    </div>
                    <p class="text-gray-400 text-sm mt-3">Stripe, PayPal, Bonifico Bancario</p>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-12 pt-8 text-center text-sm text-gray-500">
                <p>&copy; {{ date('Y') }} Dolce Capelli. Tutti i diritti riservati. Fatto con ❤️ in Italia.</p>
            </div>
        </div>
    </footer>

    <script>
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('navbar-small');
            } else {
                navbar.classList.remove('navbar-small');
            }
        });

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.animate-on-scroll').forEach(el => observer.observe(el));
    </script>
    @stack('scripts')
</body>
</html>
