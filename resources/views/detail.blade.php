<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} | JAVA Cake & Catering</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #1A0F05; color: #f3f4f6; }
        h1 { font-family: 'Playfair Display', serif; }
        .bg-jawa { background-image: url('https://www.transparenttextures.com/patterns/dark-matter.png'); }
    </style>
</head>
<body class="bg-jawa min-h-screen">

    <div class="p-6">
        <a href="/" class="inline-flex items-center gap-2 text-amber-500 font-bold hover:text-white transition group">
            <span class="text-2xl group-hover:-translate-x-2 transition-transform">←</span> KEMBALI
        </a>
    </div>

    <div class="container mx-auto px-6 py-12">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="relative">
                <div class="absolute -inset-4 bg-amber-500/20 blur-3xl rounded-full"></div>
                <img src="{{ asset('storage/' . $product->image) }}" class="relative w-full rounded-[40px] shadow-2xl border-b-8 border-amber-600">
            </div>

            <div>
                <span class="text-amber-500 font-bold tracking-widest uppercase text-sm">Produk Unggulan</span>
                <h1 class="text-5xl md:text-7xl font-black text-white mt-4 mb-8 leading-tight">{{ $product->name }}</h1>
                
                <div class="h-1 w-20 bg-amber-600 mb-8"></div>
                
                <h4 class="text-lg font-bold text-gray-300 mb-4 uppercase tracking-widest text-xs">Deskripsi Menu:</h4>
                <p class="text-gray-400 text-lg leading-loose mb-12 italic">
                    "{{ $product->description }}"
                </p>

                <a href="https://wa.me/6281215224791?text=Halo%20Mama,%20saya%20tertarik%20dengan%20menu%20*{{ $product->name }}*%20Boleh%20tanya%20info%20harga%20dan%20cara%20pesannya?" 
                   class="inline-block w-full md:w-auto bg-[#25D366] text-white font-black px-12 py-5 rounded-full text-center text-xl shadow-[0_10px_30px_rgba(37,211,102,0.3)] hover:scale-105 transition-all">
                   TANYA HARGA & PESAN
                </a>
                
                <p class="mt-6 text-gray-500 text-xs italic">* Estimasi pengerjaan H-3 sesuai antrean dapur.</p>
            </div>
        </div>
    </div>

    <footer class="py-10 text-center border-t border-white/5 mt-20">
        <p class="text-amber-900 font-bold text-xs tracking-[0.4em] uppercase">JAVA Cake & Catering</p>
    </footer>

</body>
</html>