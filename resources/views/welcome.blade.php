<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JAVA Cake & Catering - Surabaya</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,400&family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --jawa-dark: #1A0F05;
            --jawa-gold: #D4AF37;
            --jawa-brown: #3d2b1f;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--jawa-dark); color: #f3f4f6; overflow-x: hidden; }
        h1, h2, h3, .font-jawa { font-family: 'Playfair Display', serif; }

        .bg-pattern {
            background-image: url('https://www.transparenttextures.com/patterns/dark-matter.png');
            animation: moveBg 50s linear infinite;
        }
        @keyframes moveBg { from { background-position: 0 0; } to { background-position: 1000px 1000px; } }

        .glass { background: rgba(26, 15, 5, 0.8); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(212, 175, 55, 0.2); }

        .product-card {
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(212, 175, 55, 0.1);
        }
        .product-card:hover {
            transform: scale(1.05) translateY(-10px);
            border-color: var(--jawa-gold);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6), 0 0 20px rgba(212, 175, 55, 0.2);
        }
    </style>
</head>
<body class="bg-pattern">

    <nav class="glass fixed w-full z-[100] transition-all duration-300">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 border-2 border-amber-500 rounded-full flex items-center justify-center font-jawa text-amber-500 font-bold text-2xl shadow-[0_0_15px_rgba(212,175,55,0.3)]">J</div>
                <div class="leading-none">
                    <span class="block text-xl font-black tracking-tighter text-amber-500">JAVA</span>
                    <span class="text-[10px] uppercase tracking-[0.3em] text-gray-400">Cake & Catering</span>
                </div>
            </div>
            <div class="hidden md:flex gap-10 text-sm font-bold tracking-widest text-gray-300">
                <a href="#home" class="hover:text-amber-500 transition-all duration-300">HOME</a>
                <a href="#about" class="hover:text-amber-500 transition-all duration-300">ABOUT</a>
                <a href="#product" class="hover:text-amber-500 transition-all duration-300">PRODUCT</a>
                <a href="#contact" class="hover:text-amber-500 transition-all duration-300">CONTACT</a>
            </div>
        </div>
    </nav>

    <section id="home" class="relative min-h-screen flex items-center pt-20 overflow-hidden">
        <div class="container mx-auto px-6 grid md:grid-cols-2 gap-12 items-center relative z-10">
            <div data-aos="fade-right" data-aos-duration="1000">
                <span class="text-amber-500 font-bold tracking-[0.5em] mb-4 block uppercase">Est. 2016 • Surabaya</span>
                <h1 class="text-4xl md:text-6xl font-bold leading-tight">
    <span class="text-white">JAVA</span> 
    <span class="text-amber-500">Cake & Catering</span>
</h1>
                <p class="text-gray-400 text-lg mb-10 leading-relaxed max-w-md">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Deleniti officiis omnis quasi eum quisquam tempora, soluta quas ut, distinctio dolore blanditiis aliquam vel eaque neque tempore facere, consequuntur nobis explicabo.</p>
                <div class="flex gap-4">
                    <a href="#product" class="bg-amber-600 hover:bg-amber-700 text-black font-extrabold px-8 py-4 rounded-full transition-all hover:shadow-[0_0_30px_rgba(212,175,55,0.4)]">LIHAT KATALOG</a>
                </div>
            </div>
            <div class="relative" data-aos="zoom-in" data-aos-duration="1500">
                <div class="absolute inset-0 bg-amber-500/10 rounded-full blur-[100px]"></div>
                <img src="{{ asset('img/homepict.jpeg') }}" class="relative rounded-[40px] border-b-8 border-r-8 border-amber-600 shadow-2xl rotate-3 hover:rotate-0 transition-all duration-700">
            </div>
        </div>
    </section>

    <section id="about" class="py-32 bg-black/30 backdrop-blur-sm">
        <div class="container mx-auto px-6 text-center md:text-left">
            <div class="grid md:grid-cols-2 gap-20 items-center">
                <div class="order-2 md:order-1 grid grid-cols-2 gap-4" data-aos="fade-up">
                    <img src="https://images.unsplash.com/photo-1556910103-1c02745aae4d?q=80&w=500" class="rounded-2xl mt-10 shadow-xl">
                    <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?q=80&w=500" class="rounded-2xl shadow-2xl border border-amber-900/50">
                </div>
                <div class="order-1 md:order-2" data-aos="fade-left">
                    <h2 class="text-4xl font-black text-amber-500 mb-6 italic">Tentang JAVA Catering</h2>
                    <p class="text-gray-400 leading-loose text-lg mb-6">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Et, deserunt veritatis nulla eum necessitatibus maxime, tempore cupiditate consequatur laboriosam earum quisquam culpa voluptatum officiis sint aliquid dolorum, fugiat nostrum distinctio doloribus adipisci nobis aliquam quos! Cumque commodi sequi temporibus architecto! Harum inventore voluptatibus repudiandae, et adipisci magnam similique laudantium velit?
                    </p>
                    <div class="grid grid-cols-2 gap-6">
                        <div class="p-6 bg-white/5 rounded-2xl border-l-4 border-amber-600 hover:bg-white/10 transition">
                            <h4 class="font-bold text-amber-500">Lorem, ipsum.</h4>
                            <p class="text-xs text-gray-500">Lorem ipsum dolor sit amet consectetur.</p>
                        </div>
                        <div class="p-6 bg-white/5 rounded-2xl border-l-4 border-amber-600 hover:bg-white/10 transition">
                            <h4 class="font-bold text-amber-500">Lorem, ipsum.</h4>
                            <p class="text-xs text-gray-500">Lorem ipsum dolor sit.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="product" class="py-32 relative">
    <div class="container mx-auto px-6">
        <div class="text-center mb-20" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-black text-white mb-4 italic">Menu Kami</h2>
            <div class="w-20 h-1 bg-amber-500 mx-auto"></div>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 md:gap-10">
            @foreach ($products as $item)
            <div class="product-card group bg-[#1F140A] rounded-[20px] md:rounded-[30px] p-3 md:p-4 flex flex-col h-full" data-aos="fade-up">
                <div class="relative h-40 md:h-64 mb-4 overflow-hidden rounded-[15px] md:rounded-[20px]">
                    <img src="{{ asset('storage/' . $item->image) }}" class="w-full h-full object-cover">
                    <a href="{{ route('product.detail', $item->id) }}" class="hidden md:flex absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-all duration-500 items-center justify-center text-amber-500 font-bold uppercase text-xs tracking-widest">Lihat Detail</a>
                </div>
                <div class="px-1 md:px-4 pb-2 flex-grow text-center md:text-left">
                    <h3 class="text-base md:text-2xl font-bold text-amber-500 mb-1 line-clamp-1">{{ $item->name }}</h3>
                    <p class="text-gray-500 italic text-[10px] md:text-sm mb-4">Menu Terlaris</p>
                    <a href="{{ route('product.detail', $item->id) }}" class="block text-center bg-amber-600 text-black font-bold py-2 rounded-lg text-[10px] md:text-sm uppercase md:hidden">Detail</a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-20 text-center" data-aos="fade-up">
            <a href="{{ route('product.all') }}" class="inline-block bg-transparent border-2 border-amber-500 text-amber-500 hover:bg-amber-500 hover:text-black font-black px-12 py-5 rounded-full transition-all duration-500 tracking-[0.2em] text-xs md:text-sm shadow-xl">
                LIHAT MENU LENGKAP →
            </a>
        </div>
    </div>
</section>

    <section id="contact" class="py-32 bg-[#0A0704]">
        <div class="container mx-auto px-6 text-center" data-aos="zoom-in">
            <h2 class="text-4xl font-bold text-amber-500 mb-8">Pesan Sekarang</h2>
            <div class="max-w-4xl mx-auto bg-gradient-to-br from-amber-900/20 to-black p-12 rounded-[50px] border border-amber-900/30 shadow-2xl">
                <p class="text-2xl mb-10 text-gray-300 italic">Untuk menjaga kualitas, mohon melakukan pemesanan minimal <span class="text-amber-500 font-bold">H-3</span> melalui WhatsApp di bawah ini.</p>
                <a href="https://wa.me/6281215224791" class="inline-flex items-center gap-4 bg-[#25D366] text-white px-12 py-5 rounded-full font-black text-xl hover:scale-110 transition shadow-[0_10px_40px_rgba(37,211,102,0.3)] uppercase tracking-tight">
                    KIRIM PESAN KE JAVA CATERING
                </a>
                <p class="mt-8 text-gray-500 text-sm tracking-widest italic">Lokasi: Surabaya, Jawa Timur</p>
            </div>
        </div>
    </section>

    <footer class="py-10 border-t border-white/5 text-center">
        <p class="text-amber-900 font-bold text-xs tracking-[0.4em] uppercase mb-2">JAVA Cake & Catering</p>
        <p class="text-gray-700 text-[10px]">© 2026 Crafted for Mama with Love.</p>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
        window.onscroll = function() {
            const nav = document.querySelector('nav');
            if (window.pageYOffset > 50) {
                nav.classList.add('py-2', 'shadow-2xl');
            } else {
                nav.classList.remove('py-2', 'shadow-2xl');
            }
        };
    </script>
</body>
</html>