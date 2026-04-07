<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Lengkap | JAVA Cake & Catering</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,900;1,700&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #1A0F05; color: #f3f4f6; }
        .bg-pattern { background-image: url('https://www.transparenttextures.com/patterns/dark-matter.png'); }
        h1 { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-pattern min-h-screen">
    <nav class="sticky top-0 z-50 bg-[#1A0F05]/90 backdrop-blur-md border-b border-white/5 px-6 py-4">
        <div class="container mx-auto flex justify-between items-center">
            <a href="/" class="text-amber-500 font-bold text-sm tracking-widest hover:text-white transition">← BERANDA</a>
            <h1 class="text-2xl md:text-4xl text-white font-black italic">Katalog Menu</h1>
            <div class="hidden md:block w-20"></div> 
        </div>
    </nav>

    <div class="container mx-auto px-6 py-12">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-8">
            @foreach ($products as $item)
            <a href="{{ route('product.detail', $item->id) }}" class="group bg-[#1F140A] rounded-[20px] p-3 border border-white/5 hover:border-amber-500 transition-all duration-500">
                <div class="relative h-40 md:h-56 mb-4 overflow-hidden rounded-[15px]">
                    <img src="{{ asset('storage/' . $item->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                </div>
                <div class="text-center md:text-left">
                    <h3 class="text-sm md:text-xl font-bold text-amber-500 mb-1 line-clamp-1">{{ $item->name }}</h3>
                    <p class="text-gray-500 italic text-[10px] md:text-xs uppercase tracking-widest">Detail Menu</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>

    <footer class="py-10 text-center border-t border-white/5 opacity-30">
        <p class="text-amber-900 font-bold text-[10px] tracking-[0.4em] uppercase">JAVA Cake & Catering Surabaya</p>
    </footer>
</body>
</html>