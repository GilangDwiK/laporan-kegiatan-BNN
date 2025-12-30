<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BNN Kota Surakarta</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#0047AB] min-h-screen flex flex-col justify-between">

    <div class="flex-grow flex items-center justify-center px-4 sm:px-6 lg:px-8 mt-10">
        <div class="max-w-md w-full space-y-8 bg-white p-8 rounded-lg shadow-2xl">
            
            <div class="text-center">
                <div class="mx-auto h-20 w-20 flex items-center justify-center">
                    <img src="{{ asset('logo-bnn.png') }}" alt="Logo BNN" class="h-full w-full object-contain">
                </div>
                <h2 class="mt-4 text-2xl font-bold text-gray-900 tracking-tight">
                    Badan Narkotika Nasional
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    Silakan login untuk melanjutkan
                </p>
            </div>

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form class="mt-8 space-y-6" action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label for="username" class="block text-sm font-bold text-gray-700">Username/NIP</label>
                        <div class="mt-1">
                            <input id="username" name="username" type="text" required class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="Masukkan username atau NIP" value="{{ old('username') }}">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-bold text-gray-700">Password</label>
                        <div class="mt-1">
                            <input id="password" name="password" type="password" required class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="Masukkan password">
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember-me" name="remember-me" type="checkbox" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="remember-me" class="ml-2 block text-sm text-gray-900">
                            Ingat saya
                        </label>
                    </div>

                    <div class="text-sm">
                        <a href="#" class="font-medium text-blue-600 hover:text-blue-500">
                            Lupa password?
                        </a>
                    </div>
                </div>

                <div>
                    <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-[#0d366b] hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition">
                        Masuk
                    </button>
                </div>
            </form>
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

</body>
</html>