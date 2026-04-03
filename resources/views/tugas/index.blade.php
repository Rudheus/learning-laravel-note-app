<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tugas Kuliah</title>
    @vite(['resources/css/app.css']) 
</head>
<body class="bg-slate-100 text-slate-800 font-sans antialiased p-8">

    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold text-center text-blue-600 mb-8">📝 Catatan Tugas Kuliah</h1>

        <div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow-sm border border-slate-200 mb-12">
            <h2 class="text-lg font-semibold mb-4">Tambah Tugas Baru</h2>
            <form action="/tugas" method="POST" class="flex flex-col gap-4">
                @csrf
                <input type="text" name="nama_tugas" placeholder="Nama Tugas (ex: Belajar Laravel)" required 
                    class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                
                <textarea name="deskripsi" placeholder="Deskripsi Tugas..." rows="2" 
                    class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                
                <input type="date" name="deadline" 
                    class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-slate-600">
                
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                    + Tambah Tugas
                </button>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <div class="flex flex-col gap-4">
                <h2 class="font-bold text-xl mb-2 text-amber-600 ml-2 flex items-center gap-2">
                    <span>⏳</span> Belum Selesai
                </h2>
                @forelse ($belum_selesai as $tugas)
                    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200 flex justify-between items-center hover:shadow-md transition-shadow">
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-slate-800">{{ $tugas->nama_tugas }}</h3>
                            <p class="text-slate-500 text-sm mt-1">{{ $tugas->deskripsi }}</p>
                            <p class="text-xs font-semibold text-rose-500 mt-2">📅 Deadline: {{ $tugas->deadline }}</p>
                        </div>
                        <div class="flex flex-col gap-2 ml-4">
                            <form action="/tugas/{{ $tugas->id }}/selesai" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold whitespace-nowrap">
                                    ✓ Selesai
                                </button>
                            </form>
                            <form action="/tugas/{{ $tugas->id }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full bg-rose-500 hover:bg-rose-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="bg-white p-8 rounded-xl shadow-sm border border-slate-200 text-center text-slate-400 italic">
                        Tidak ada tugas tertunda. Kopi mana kopi? ☕
                    </div>
                @endforelse
            </div>

            <div class="flex flex-col gap-4">
                <h2 class="font-bold text-xl mb-2 text-emerald-600 ml-2 flex items-center gap-2">
                    <span>✅</span> Sudah Selesai
                </h2>
                @forelse ($selesai_selesai as $tugas)
                    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200 flex justify-between items-center opacity-70">
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-slate-400 line-through">{{ $tugas->nama_tugas }}</h3>
                            <p class="text-slate-400 text-sm mt-1">{{ $tugas->deskripsi }}</p>
                        </div>
                        <div class="flex flex-col gap-2 ml-4">
                            <form action="/tugas/{{ $tugas->id }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="bg-rose-100 hover:bg-rose-200 text-rose-600 px-3 py-1.5 rounded-lg text-xs font-bold transition-colors">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="bg-white p-8 rounded-xl shadow-sm border border-slate-200 text-center text-slate-400 italic">
                        Belum ada tugas yang diselesaikan. Semangat! 🚀
                    </div>
                @endforelse
            </div>
            
        </div> </div>

</body>
</html>