<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NatureVision AI - Klasifikasi Pemandangan Cerdas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f0f9ff;
            background-image: 
                radial-gradient(at 0% 0%, hsla(199,89%,84%,1) 0, transparent 50%), 
                radial-gradient(at 100% 0%, hsla(150,100%,89%,1) 0, transparent 50%),
                radial-gradient(at 100% 100%, hsla(199,89%,84%,1) 0, transparent 50%),
                radial-gradient(at 0% 100%, hsla(150,100%,89%,1) 0, transparent 50%);
            min-height: 100vh;
        }
        .glass {
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 32px;
        }
        .btn-grad {
            background-image: linear-gradient(to right, #f97316 0%, #ed64a6 51%, #f97316 100%);
            transition: 0.5s;
            background-size: 200% auto;
        }
        .btn-grad:hover { background-position: right center; }
        
        .animate-float { animation: float 6s ease-in-out infinite; }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
    </style>
</head>
<body class="p-4 md:p-8">

    <!-- Header / Nav -->
    <nav class="max-w-7xl mx-auto flex justify-between items-center mb-12 px-4">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-emerald-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-emerald-200">
                <i class="fas fa-leaf text-2xl"></i>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-slate-800 leading-none">NatureVision</h1>
                <span class="text-[10px] tracking-[0.2em] uppercase text-emerald-600 font-bold">Intelligent Analysis</span>
            </div>
        </div>
        <div class="hidden md:flex gap-8 text-sm font-semibold text-slate-600">
            <a href="/" class="hover:text-emerald-600 transition">Beranda</a>
            <a href="#" class="hover:text-emerald-600 transition">Teknologi</a>
            <a href="#" class="hover:text-emerald-600 transition">Dataset</a>
        </div>
        <button class="btn-grad text-white px-8 py-3 rounded-2xl text-sm font-bold shadow-xl">HUBUNGI KAMI</button>
    </nav>

    <!-- Hero Section -->
    <header class="max-w-4xl mx-auto text-center mb-16">
        <h2 class="text-4xl md:text-6xl font-extrabold text-slate-900 mb-6 tracking-tight">
            Kenali <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-cyan-500">Keindahan Alam</span> <br> Lewat Kecerdasan Buatan.
        </h2>
        <p class="text-slate-500 text-lg max-w-2xl mx-auto leading-relaxed">
            Upload foto pemandangan favoritmu dan biarkan AI kami menganalisis elemen alam di dalamnya secara instan dan akurat.
        </p>
    </header>

    <main class="max-w-6xl mx-auto grid lg:grid-cols-2 gap-10 items-start">
        
        <!-- Kolom Kiri: Upload Card -->
        <div class="glass p-10 shadow-2xl shadow-blue-100/50 relative overflow-hidden">
            <div class="absolute -top-10 -right-10 w-40 h-40 bg-emerald-100 rounded-full blur-3xl opacity-50"></div>
            
            <h3 class="text-2xl font-bold text-slate-800 mb-2">Abadikan Momen</h3>
            <p class="text-slate-400 text-sm mb-8 font-medium">Pilih foto gunung, laut, atau hutan kamu.</p>

            <form action="{{ route('predict') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                @csrf
                <div class="group relative border-2 border-dashed border-slate-300 hover:border-emerald-500 rounded-3xl p-8 transition-all bg-white/30 mb-8 overflow-hidden">
                    <input type="file" name="image" id="imgInp" class="absolute inset-0 opacity-0 cursor-pointer z-10">
                    
                    <div id="previewArea" class="text-center">
                        @if(session('imageUrl'))
                            <img id="blah" src="{{ session('imageUrl') }}" class="w-full h-64 object-cover rounded-2xl shadow-lg border-4 border-white">
                        @else
                            <div class="py-12">
                                <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-md group-hover:scale-110 transition-transform">
                                    <i class="fas fa-camera-retro text-3xl text-emerald-500"></i>
                                </div>
                                <p class="font-bold text-slate-700">Klik untuk unggah gambar</p>
                                <p class="text-xs text-slate-400 mt-1 uppercase tracking-widest">JPG, PNG, atau WEBP</p>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="flex flex-col gap-4">
                    <button type="submit" class="w-full bg-slate-900 text-white py-5 rounded-2xl font-bold text-lg hover:bg-emerald-600 shadow-xl transition-all flex items-center justify-center gap-3">
                        <i class="fas fa-wand-magic-sparkles"></i>
                        ANALISIS SEKARANG
                    </button>
                    @if(session('imageUrl'))
                        <a href="/" class="text-center text-slate-400 font-bold text-sm hover:text-red-500 transition">Hapus & Ganti Gambar</a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Kolom Kanan: Results Card -->
        <div class="glass p-10 shadow-2xl shadow-emerald-100/50">
            <div class="flex justify-between items-center mb-8">
                <h3 class="text-2xl font-bold text-slate-800">Insight AI</h3>
                <span class="px-4 py-1 bg-white text-emerald-600 rounded-full text-[10px] font-black uppercase tracking-tighter shadow-sm border border-emerald-100">Live Prediction</span>
            </div>

            @if(session('prediction'))
                @php $pred = session('prediction'); @endphp
                
                @if($pred['status'] == 'success')
                    <!-- Hasil Utama -->
                    <div class="relative p-6 bg-gradient-to-br from-emerald-600 to-cyan-600 rounded-3xl text-white mb-10 shadow-lg shadow-emerald-200 overflow-hidden">
                        <i class="fas fa-brain absolute -right-4 -bottom-4 text-9xl opacity-10"></i>
                        <p class="text-xs font-bold uppercase tracking-[0.2em] opacity-80 mb-1">Hasil Terdeteksi:</p>
                        <h4 class="text-5xl font-black mb-2 tracking-tight">{{ $pred['top_label'] }}</h4>
                        <div class="flex items-center gap-2">
                            <div class="h-1 w-12 bg-white/40 rounded-full"></div>
                            <p class="text-sm font-semibold">{{ $pred['confidence'] }}% Tingkat Keyakinan</p>
                        </div>
                    </div>

                    <!-- Breakdown -->
                    <div class="space-y-5">
                        <h5 class="text-xs font-bold text-slate-400 uppercase tracking-widest px-1">Detail Analisis</h5>
                        @foreach($pred['classes'] as $class)
                        <div class="group">
                            <div class="flex justify-between text-sm mb-2 px-1">
                                <span class="font-bold text-slate-700 group-hover:text-emerald-600 transition">{{ $class['name'] }}</span>
                                <span class="text-slate-400 font-mono">{{ $class['score'] }}%</span>
                            </div>
                            <div class="w-full bg-slate-100 h-3 rounded-full overflow-hidden p-[2px]">
                                <div class="bg-gradient-to-r from-emerald-400 to-emerald-600 h-full rounded-full transition-all duration-1000" style="width: {{ $class['score'] }}%"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="bg-red-50 p-6 rounded-2xl border border-red-100 text-red-600">
                        <i class="fas fa-exclamation-triangle mb-2"></i>
                        <p class="text-sm font-bold">{{ $pred['message'] }}</p>
                    </div>
                @endif

            @else
                <!-- State Belum Ada Data -->
                <div class="text-center py-20">
                    <div class="w-32 h-32 mx-auto mb-6 bg-slate-50 rounded-full flex items-center justify-center animate-float">
                        <i class="fas fa-robot text-5xl text-slate-200"></i>
                    </div>
                    <p class="text-slate-400 font-semibold italic">"Menunggumu mengunggah keindahan..."</p>
                    <p class="text-[10px] text-slate-300 mt-4 uppercase font-bold tracking-widest">Artificial Intelligence Mode: Idle</p>
                </div>
            @endif
        </div>
    </main>

    <footer class="max-w-6xl mx-auto mt-20 pt-10 border-t border-slate-200 text-center pb-10">
        <p class="text-slate-400 text-xs font-medium uppercase tracking-[0.3em]">Built with Intel Image Classification Dataset & Laravel 12</p>
    </footer>

    <script>
        // Preview Gambar Otomatis saat dipilih
        imgInp.onchange = evt => {
            const [file] = imgInp.files
            if (file) {
                document.getElementById('previewArea').innerHTML = `<img id="blah" src="${URL.createObjectURL(file)}" class="w-full h-64 object-cover rounded-2xl shadow-lg border-4 border-white animate-pulse">`;
            }
        }
    </script>
</body>
</html>