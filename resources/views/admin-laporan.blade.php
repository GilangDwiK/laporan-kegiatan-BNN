<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Hasil Kegiatan - Admin BNN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap'); body { font-family: 'Inter', sans-serif; background-color: #F3F4F6; }</style>
</head>
<body class="flex flex-col min-h-screen" x-data="{ 
    showModal: false, 
    showCategoryModal: false, 
    showDetailModal: false, 
    showEditModal: false, 
    showDeleteModal: false, 
    selectedCategory: '', 
    activeActivity: {}, 
    editFormData: {}, 
    zoomedImage: null  }">

    <nav class="bg-[#0047AB] text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('logo-bnn.png') }}" alt="Logo BNN" class="h-10 w-10 object-contain bg-white rounded-full p-0.5">
                    <span class="font-bold text-lg tracking-wide">ADMINISTRATOR</span>
                </div>

                <div class="hidden md:flex space-x-8 items-center">
                    <a href="{{ route('admin.dashboard') }}" class="hover:bg-blue-600 px-3 py-2 rounded-md text-sm font-medium">Dashboard</a>
                    <a href="{{ route('admin.kegiatan') }}" class="hover:bg-blue-600 px-3 py-2 rounded-md text-sm font-medium">Kelola Kegiatan</a>
                    <a href="{{ route('admin.laporan') }}" class="bg-blue-700 px-4 py-2 rounded-md text-sm font-medium">Laporan</a>
                    
                    <div class="ml-4 flex items-center">
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                        <button onclick="event.preventDefault(); if(confirm('Logout?')) { document.getElementById('logout-form').submit(); }" class="flex flex-col items-center group">
                            <div class="p-1 rounded-full bg-blue-600 group-hover:bg-blue-500 transition"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg></div>
                            <span class="text-[10px] font-bold mt-1 uppercase">ADMINISTRATOR</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
        
        <div class="bg-white p-6 rounded-lg shadow-sm mb-6">
            <h1 class="text-2xl font-bold text-[#0047AB] mb-2">Laporan Hasil Kegiatan</h1>
            <p class="text-gray-600 text-sm">Berikut adalah ringkasan laporan dari kegiatan yang telah dilaksanakan.</p>
            
            <form action="{{ route('admin.laporan') }}" method="GET" class="mt-6 bg-gray-50 p-4 rounded-md flex flex-wrap items-center gap-4">
                <span class="font-bold text-blue-800">Filter:</span>
                
                <select name="category" class="border-gray-300 border rounded px-3 py-1.5 text-sm focus:border-blue-500 focus:outline-none bg-white">
                    <option value="">Semua Jenis Kegiatan</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->name }}" {{ request('category') == $cat->name ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>

                <div class="flex items-center gap-2 bg-white px-2 py-1 border border-gray-300 rounded shadow-sm">
                    <span class="text-xs text-gray-500 font-semibold">Tgl:</span>
                    <input type="date" name="start_date" value="{{ request('start_date') }}" 
                           class="text-sm focus:outline-none text-gray-600 bg-transparent w-32 border-b border-transparent focus:border-blue-500 transition-colors" 
                           title="Tanggal Mulai">
                    <span class="text-gray-400 font-bold">-</span>
                    <input type="date" name="end_date" value="{{ request('end_date') }}" 
                           class="text-sm focus:outline-none text-gray-600 bg-transparent w-32 border-b border-transparent focus:border-blue-500 transition-colors" 
                           title="Sampai Tanggal">
                </div>
                
                <button type="submit" class="bg-[#0047AB] text-white px-4 py-1.5 rounded text-sm hover:bg-blue-700 shadow-sm transition">Terapkan</button>
                
                <button type="submit" formaction="{{ route('admin.laporan.pdf') }}" class="bg-red-600 text-white px-4 py-1.5 rounded text-sm hover:bg-red-700 flex items-center gap-2 shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    PDF
                </button>

                @if(request('category') || request('start_date') || request('end_date')) 
                    <a href="{{ route('admin.laporan') }}" class="text-red-600 text-sm hover:underline ml-2">Reset</a> 
                @endif
            </form>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                <div class="bg-white p-4 rounded-lg border border-gray-200 border-l-4 border-l-green-500 shadow-sm flex flex-col justify-center items-center text-center py-6">
                    <div class="text-3xl font-bold text-green-600">{{ $total_participants }}</div>
                    <div class="text-gray-500 text-sm font-medium">Total Peserta</div>
                </div>
                <div class="bg-white p-4 rounded-lg border border-gray-200 border-l-4 border-l-blue-500 shadow-sm flex flex-col justify-center items-center text-center py-6">
                    <div class="text-3xl font-bold text-[#0047AB]">{{ $total_activities }}</div>
                    <div class="text-gray-500 text-sm font-medium">Total Kegiatan</div>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm">
            <h2 class="text-lg font-bold text-gray-800 mb-6">Daftar Laporan Detail</h2>

            <div class="space-y-8">
                @forelse($activities as $activity)
                <div class="flex flex-col md:flex-row justify-between items-start border-b border-gray-100 pb-8 last:border-0 last:pb-0">
                    <div class="flex-1 pr-6">
                        <h3 class="text-[#0047AB] font-bold text-lg mb-1">Laporan: {{ $activity->title }}</h3>
                        <div class="text-gray-400 text-xs mb-3">{{ \Carbon\Carbon::parse($activity->date)->format('d F Y') }} | {{ $activity->executor }} | <span class="text-blue-600 font-semibold">{{ $activity->category }}</span></div>
                        <div class="mb-1 text-sm text-gray-600"><span class="font-bold text-gray-500">Ringkasan:</span> {{ Str::limit($activity->description, 100) }}</div>
                        <div class="mb-4 text-sm text-green-600"><span class="font-bold text-gray-700">Hasil:</span> {{ $activity->participants_count }} peserta hadir dalam kegiatan ini.</div>

                        <div>
                            <button 
                                @click="activeActivity = {
                                    title: '{{ addslashes($activity->title) }}',
                                    category: '{{ $activity->category }}',
                                    date: '{{ \Carbon\Carbon::parse($activity->date)->format('d F Y') }}',
                                    time: '{{ \Carbon\Carbon::parse($activity->time)->format('H:i') }}',
                                    executor: '{{ $activity->executor }}',
                                    location: '{{ addslashes($activity->location) }}',
                                    participants: '{{ $activity->participants_count }}',
                                    description: '{{ addslashes(str_replace(array("\r", "\n"), " ", $activity->description)) }}',
                                    result: '{{ addslashes(str_replace(array("\r", "\n"), " ", $activity->result ?? "")) }}',
                                    images: [
                                        @foreach($activity->images as $img)
                                            '{{ asset('storage/' . $img->image_path) }}',
                                        @endforeach
                                    ]
                                }; showDetailModal = true"
                                class="bg-[#0047AB] hover:bg-blue-800 text-white text-xs font-bold px-4 py-1.5 rounded transition">
                                Detail
                            </button>
                        </div>
                    </div>

                    <div class="mt-4 md:mt-0 flex-shrink-0">
                        @if($activity->images->count() > 0)
                            <img src="{{ asset('storage/' . $activity->images->first()->image_path) }}" class="w-24 h-20 object-cover rounded-md bg-gray-200">
                        @else
                            <div class="w-24 h-20 bg-[#E2E8F0] rounded-md flex flex-col items-center justify-center text-gray-500 text-xs font-medium"><span>No Foto</span></div>
                        @endif
                    </div>
                </div>
                @empty
                <div class="text-center text-gray-500 py-8">Tidak ada laporan kegiatan pada periode ini.</div>
                @endforelse
            </div>
        </div>
    </main>

    <div x-show="showDetailModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="showDetailModal" @click="showDetailModal = false" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-3xl sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-2xl font-bold text-[#0047AB]" x-text="activeActivity.title"></h3>
                        <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded" x-text="activeActivity.category"></span>
                    </div>
                    
                    <template x-if="activeActivity.images && activeActivity.images.length > 0">
                        <div class="mb-6">
                            <h4 class="font-bold text-[#0047AB] mb-3 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                Dokumentasi Kegiatan
                            </h4>
                            
                            <div class="grid gap-2 overflow-hidden rounded-xl"
                                :class="{
                                    'grid-cols-1': activeActivity.images.length === 1,
                                    'grid-cols-2': activeActivity.images.length === 2,
                                    'grid-cols-3': activeActivity.images.length >= 3
                                }">
                                
                                <template x-for="(img, index) in activeActivity.images" :key="index">
                                    <div class="relative group cursor-pointer overflow-hidden bg-gray-100 border border-gray-200"
                                        :class="activeActivity.images.length === 1 ? 'h-64' : 'h-40'" 
                                        @click="zoomedImage = img">
                                        
                                        <img :src="img" class="w-full h-full object-cover transition-transform duration-500 ease-in-out transform group-hover:scale-110">
                                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-all duration-300 flex items-center justify-center">
                                            <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300 drop-shadow-lg" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                                        </div>
                                    </div>
                                </template>
                            </div>
                            <p class="text-xs text-gray-400 mt-2 text-right italic">*Klik foto untuk memperbesar</p>
                        </div>
                    </template>

                    <template x-if="!activeActivity.images || activeActivity.images.length === 0">
                        <div class="mb-4 h-32 bg-slate-50 border-2 border-dashed border-slate-200 rounded-xl flex flex-col items-center justify-center text-slate-400 gap-2">
                            <svg class="w-8 h-8 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <span class="text-xs font-medium">Tidak ada dokumentasi foto</span>
                        </div>
                    </template>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4 text-sm bg-gray-50 p-4 rounded-lg">
                        <div><span class="block font-bold text-gray-500">Tanggal</span><span x-text="activeActivity.date"></span></div>
                        <div><span class="block font-bold text-gray-500">Jam</span><span x-text="activeActivity.time"></span></div>
                        <div><span class="block font-bold text-gray-500">Pelaksana</span><span x-text="activeActivity.executor"></span></div>
                        <div><span class="block font-bold text-gray-500">Peserta</span><span x-text="activeActivity.participants + ' Orang'"></span></div>
                    </div>
                    <div class="space-y-3">
                        <div><h4 class="font-bold text-gray-700">Lokasi:</h4><p class="text-gray-600 text-sm" x-text="activeActivity.location"></p></div>
                        <div><h4 class="font-bold text-gray-700">Deskripsi:</h4><p class="text-gray-600 text-sm whitespace-pre-line text-justify" x-text="activeActivity.description"></p></div>
                        <template x-if="activeActivity.result">
                            <div class="mt-4 p-3 bg-green-50 border border-green-200 rounded-md">
                                <h4 class="font-bold text-green-800">Hasil Laporan:</h4>
                                <p class="text-green-700 text-sm font-medium" x-text="activeActivity.result"></p>
                            </div>
                        </template>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" @click="showDetailModal = false" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-[#0047AB] text-base font-medium text-white hover:bg-blue-700 sm:ml-3 sm:w-auto">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    
    <footer class="bg-[#0d366b] text-white pt-10 pb-8 border-t-4 border-[#FCC900]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-sm leading-relaxed">
                <div class="space-y-4">
                    <h3 class="font-bold text-lg">Badan Narkotika Nasional</h3>
                    <p class="text-blue-100 text-justify">Lembaga Pemerintah Non Kementerian (LPNK) Indonesia yang mempunyai tugas melaksanakan tugas pemerintahan di bidang pencegahan, pemberantasan penyalahgunaan dan peredaran gelap narkotika.</p>
                </div>
                <div class="space-y-4 md:pl-8">
                    <h3 class="font-bold text-lg">Kontak</h3>
                    <ul class="space-y-3 text-blue-100">
                        <li>Jl. Ki Ageng Mangir Gang 2 RT 003 RW 006</li>
                        <li>Telp: (0271) 7464379</li>
                        <li>Wa: 0821-3613-1466</li>
                    </ul>
                </div>
                <div class="space-y-4 md:pl-8">
                    <h3 class="font-bold text-lg">Tautan</h3>
                    <ul class="space-y-2 text-blue-100">
                        <li><a href="#" class="hover:underline">Kebijakan Privasi</a></li>
                        <li><a href="#" class="hover:underline">Bantuan</a></li>
                    </ul>
                </div>
            </div>
            <div class="mt-10 pt-6 border-t border-blue-800 text-center text-xs text-blue-300">
                &copy; 2025 BNN Kota Surakarta. All rights reserved.
            </div>
        </div>
    </footer>

    <div x-show="zoomedImage" 
     style="display: none;" 
     class="fixed inset-0 z-[100] flex items-center justify-center bg-black bg-opacity-95 p-4 transition-opacity duration-300"
     x-transition:enter="ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0">

    <button @click="zoomedImage = null" class="absolute top-4 right-4 text-white hover:text-gray-300 focus:outline-none z-50">
        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
    </button>

    <div class="relative w-full h-full flex items-center justify-center" @click.self="zoomedImage = null">
        <img :src="zoomedImage" class="max-w-full max-h-full rounded shadow-2xl object-contain border-2 border-gray-800">
    </div>
    </div>
</body>
</html>