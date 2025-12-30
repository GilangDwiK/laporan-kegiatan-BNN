<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kegiatan - Admin BNN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
                    <a href="{{ route('admin.kegiatan') }}" class="bg-blue-700 px-4 py-2 rounded-md text-sm font-medium">Kelola Kegiatan</a>
                    <a href="{{ route('admin.laporan') }}" class="hover:bg-blue-600 px-3 py-2 rounded-md text-sm font-medium">Laporan</a>
                    
                    <div class="ml-4 flex items-center">
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                        <button onclick="event.preventDefault(); if(confirm('Logout?')) { document.getElementById('logout-form').submit(); }" class="flex flex-col items-center">
                            <div class="p-1 rounded-full bg-blue-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg></div>
                            <span class="text-[10px] font-bold mt-1 uppercase">ADMINISTRATOR</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
        
        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">{{ session('success') }}</div>
        @endif

        <h1 class="text-2xl font-bold text-gray-800 mb-6">Daftar Kegiatan BNN Kota Surakarta</h1>

        <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
            <button @click="selectedCategory = ''; showModal = true" class="w-full md:w-auto bg-[#00C853] hover:bg-green-600 text-white font-medium py-2 px-4 rounded shadow-sm flex items-center justify-center gap-2 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg> Tambah Kegiatan Baru
            </button>
            <button @click="showCategoryModal = true" class="w-full md:w-auto bg-[#3B82F6] hover:bg-blue-600 text-white font-medium py-2 px-4 rounded shadow-sm flex items-center justify-center gap-2 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg> Kelola Jenis Kegiatan
            </button>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-100">
            <div class="p-6 space-y-4">
                @foreach($activities as $activity)
                <div 
                    @click="activeActivity = {
                        id: '{{ $activity->id }}',
                        title: '{{ addslashes($activity->title) }}',
                        category: '{{ $activity->category }}',
                        budget_type: '{{ $activity->budget_type }}',
                        date_raw: '{{ $activity->date }}',
                        time_raw: '{{ \Carbon\Carbon::parse($activity->time)->format('H:i') }}',
                        date: '{{ \Carbon\Carbon::parse($activity->date)->format('d F Y') }}',
                        time: '{{ \Carbon\Carbon::parse($activity->time)->format('H:i') }}',
                        executor: '{{ $activity->executor }}',
                        location: '{{ addslashes($activity->location) }}',
                        participants: '{{ $activity->participants_count }}',
                        description: '{{ addslashes(str_replace(array("\r", "\n"), " ", $activity->description)) }}',
                        images: [
                            @foreach($activity->images as $img)
                                '{{ asset('storage/' . $img->image_path) }}',
                            @endforeach
                        ]
                    }; showDetailModal = true"
                    class="flex flex-col md:flex-row justify-between items-start md:items-center border-b border-gray-100 pb-6 last:border-0 last:pb-0 hover:bg-blue-50 hover:shadow-sm cursor-pointer transition p-4 rounded-lg">
                    
                    <div class="flex-1 pr-4">
                        <h3 class="text-[#0056b3] font-bold text-lg mb-1 hover:underline">[{{ $activity->category }}] {{ $activity->title }}</h3>
                        <div class="text-gray-500 text-sm mb-2 font-medium">
                            Tanggal: <span class="text-gray-700">{{ \Carbon\Carbon::parse($activity->date)->format('d F Y') }}</span> | {{ $activity->executor }}
                        </div>
                        <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $activity->description }}</p>
                    </div>
                    <div class="mt-4 md:mt-0">
                        @if($activity->images->count() > 0)
                            <img src="{{ asset('storage/' . $activity->images->first()->image_path) }}" class="w-32 h-20 object-cover rounded-md shadow-sm border border-gray-200">
                        @else
                            <div class="w-32 h-20 bg-[#E9ECEF] rounded-md flex flex-col items-center justify-center text-gray-400 text-xs font-medium"><span>No Foto</span></div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </main>

    <div x-show="showModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div x-show="showModal" @click="showModal = false" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                <form action="{{ route('admin.kegiatan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg font-bold text-[#0047AB] mb-4">Unggah Kegiatan Baru</h3>
                        <div class="space-y-4">
                            <input type="text" name="title" required class="w-full border p-2 rounded" placeholder="Judul Kegiatan">
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <select name="category" x-model="selectedCategory" required class="border p-2 rounded w-full">
                                    <option disabled>Pilih Kategori</option>
                                    @foreach($categories as $cat)<option value="{{ $cat->name }}">{{ $cat->name }}</option>@endforeach
                                </select>
                                
                                <select name="budget_type" required class="border p-2 rounded w-full bg-white">
                                    <option value="NON-DIPA" selected>NON-DIPA</option>
                                    <option value="DIPA">DIPA</option>
                                </select>
                                
                                <select name="executor" required class="border p-2 rounded w-full">
                                    <option>Pegawai BNN</option>
                                    <option>Relawan</option>
                                </select>
                            </div>
                            
                            <div class="grid grid-cols-3 gap-4">
                                <input type="date" name="date" required class="border p-2 rounded">
                                <input type="time" name="time" required class="border p-2 rounded">
                                <input type="number" name="participants_count" placeholder="Jml" required class="border p-2 rounded">
                            </div>
                            <input type="text" name="location" placeholder="Lokasi" required class="border p-2 rounded w-full">
                            <textarea name="description" rows="3" required class="border p-2 rounded w-full" placeholder="Deskripsi"></textarea>
                            <input type="file" name="photos[]" multiple class="border p-2 rounded w-full">
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" @click="setTimeout(() => showModal = false, 1000)" class="w-full bg-[#0047AB] text-white px-4 py-2 rounded hover:bg-blue-700 sm:ml-3 sm:w-auto">Unggah</button>
                        <button type="button" @click="showModal = false" class="mt-3 w-full border px-4 py-2 rounded hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div x-show="showCategoryModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div x-show="showCategoryModal" @click="showCategoryModal = false" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6">
                    <h3 class="text-xl font-bold text-[#0047AB] mb-2">Kelola Jenis Kegiatan</h3>
                    <form action="{{ route('admin.kategori.store') }}" method="POST" class="mb-6 flex gap-2">
                        @csrf
                        <input type="text" name="name" required class="flex-1 border p-2 rounded" placeholder="Contoh: Pembinaan">
                        <button type="submit" class="bg-[#00C853] hover:bg-green-600 text-white px-4 py-2 rounded font-bold">Tambah</button>
                    </form>
                    <div class="space-y-0 divide-y divide-gray-100 border-t border-b border-gray-100">
                        @foreach($categories as $cat)
                        <div class="flex justify-between items-center py-3">
                            <span class="text-gray-800 font-medium">{{ $cat->name }}</span>
                            @if($cat->is_used) <span class="bg-gray-400 text-white text-xs font-bold px-3 py-1 rounded-full cursor-not-allowed">Digunakan</span> @else
                                <form action="{{ route('admin.kategori.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Hapus {{ $cat->name }}?');">@csrf @method('DELETE')<button type="submit" class="bg-[#FF3D00] hover:bg-red-600 text-white text-xs font-bold px-4 py-1 rounded-full">Hapus</button></form>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" @click="showCategoryModal = false" class="w-full border px-4 py-2 rounded hover:bg-gray-50 sm:ml-3 sm:w-auto">Selesai</button>
                </div>
            </div>
        </div>
    </div>

    <div x-show="showDetailModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="showDetailModal" @click="showDetailModal = false" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-3xl sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-2xl font-bold text-[#0047AB]" x-text="activeActivity.title"></h3>
                        <div>
                            <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded" x-text="activeActivity.category"></span>
                            <span class="bg-purple-100 text-purple-800 text-xs font-semibold px-2.5 py-0.5 rounded ml-1" x-text="activeActivity.budget_type"></span>
                        </div>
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
                                        
                                        <img :src="img" 
                                            class="w-full h-full object-cover transition-transform duration-500 ease-in-out transform group-hover:scale-110"
                                            alt="Dokumentasi">
                                        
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
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse gap-2">
                    <button type="button" @click="showDetailModal = false" class="bg-[#0047AB] text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">Tutup</button>
                    <button type="button" @click="editFormData = activeActivity; showDetailModal = false; showEditModal = true" class="bg-[#FFA000] text-white px-4 py-2 rounded hover:bg-amber-600 text-sm">Edit</button>
                    <button type="button" @click="showDetailModal = false; showDeleteModal = true" class="bg-[#FF3D00] text-white px-4 py-2 rounded hover:bg-red-600 text-sm">Hapus</button>
                </div>
            </div>
        </div>
    </div>

    <div x-show="showEditModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="showEditModal" @click="showEditModal = false" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                <form :action="`{{ url('admin/kegiatan') }}/${editFormData.id}`" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 max-h-[80vh] overflow-y-auto">
                        <h3 class="text-lg font-bold text-[#0047AB] mb-6">Edit Kegiatan</h3>
                        <div class="space-y-4">
                            <input type="text" name="title" x-model="editFormData.title" required class="w-full border p-2 rounded">
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <select name="category" x-model="editFormData.category" required class="border p-2 rounded w-full">@foreach($categories as $cat)<option value="{{ $cat->name }}">{{ $cat->name }}</option>@endforeach</select>
                                
                                <select name="budget_type" x-model="editFormData.budget_type" required class="border p-2 rounded w-full bg-white">
                                    <option value="NON-DIPA">NON-DIPA</option>
                                    <option value="DIPA">DIPA</option>
                                </select>
                                
                                <select name="executor" x-model="editFormData.executor" required class="border p-2 rounded w-full"><option>Pegawai BNN</option><option>Relawan/Masyarakat</option><option>Polri</option></select>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <input type="date" name="date" x-model="editFormData.date_raw" required class="border p-2 rounded w-full">
                                <input type="time" name="time" x-model="editFormData.time_raw" required class="border p-2 rounded w-full">
                            </div>
                            <input type="number" name="participants_count" x-model="editFormData.participants" required class="border p-2 rounded w-full">
                            <input type="text" name="location" x-model="editFormData.location" required class="border p-2 rounded w-full">
                            <textarea name="description" x-model="editFormData.description" rows="3" required class="border p-2 rounded w-full"></textarea>
                            <input type="file" name="photos[]" multiple class="border p-2 rounded w-full">
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" class="w-full bg-[#0047AB] text-white px-4 py-2 rounded hover:bg-blue-700 sm:ml-3 sm:w-auto">Simpan Perubahan</button>
                        <button type="button" @click="showEditModal = false" class="mt-3 w-full border px-4 py-2 rounded hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div x-show="showDeleteModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="showDeleteModal" @click="showDeleteModal = false" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="text-center">
                        <h3 class="text-2xl leading-6 font-bold text-red-500 mb-4" id="modal-title">Konfirmasi Penghapusan</h3>
                        <div class="mt-2 border-t pt-4">
                            <p class="text-lg text-gray-600">
                                Hapus kegiatan: <br>
                                <strong class="text-gray-900" x-text="activeActivity.title"></strong>?
                            </p>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-4 sm:px-6 sm:flex sm:justify-center gap-4">
                    <button type="button" @click="showDeleteModal = false" class="w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-[#D1D5DB] text-base font-medium text-gray-700 hover:bg-gray-400 focus:outline-none sm:w-auto sm:text-sm">
                        Batal
                    </button>
                    <form :action="`{{ url('admin/kegiatan') }}/${activeActivity.id}`" method="POST" class="w-full sm:w-auto">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-[#EF4444] text-base font-medium text-white hover:bg-red-700 focus:outline-none sm:w-auto sm:text-sm">
                            Hapus Permanen
                        </button>
                    </form>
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