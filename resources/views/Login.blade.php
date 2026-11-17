<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="font-poppins">

    <div class="flex flex-col justify-center items-center h-screen bg-[#FFF9EB] gap-4">
        <h2 class="text-4xl font-extrabold text-center text-gray-800">Login</h2>

        {{-- card --}}
        <div class="w-full max-w-md p-8 space-y-6 bg-white rounded-lg shadow-md border-2 border-black">
            <div>
                <h2 class="text-3xl font-extrabold text-gray-800">Kafe kopi <span class="text-[#FF9F38]">Senja</span></h2>
                <p class="text-sm font-bold text-gray-400">Masuk sebagai kasir/manager</p>
            </div>
            <hr>

            <form action="" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700">No HP</label>
                    <input type="text" name="username" id="username" required
                        class="w-full px-3 py-2 mt-1 border rounded-md focus:outline-none focus:ring focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" name="password" id="password" required
                        class="w-full px-3 py-2 mt-1 border rounded-md focus:outline-none focus:ring focus:ring-blue-500 focus:border-blue-500">
                </div>
                {{-- <button type="submit"
                    class="w-full px-4 py-2 font-extrabold border-2 border-black text-black bg-[#FF9F38] rounded-md hover:bg-[#ed912f] focus:outline-none focus:ring focus:ring-blue-500 focus:border-blue-500">
                    Masuk
                </button> --}}
                <a href="{{ route('kasir.index') }}" class="w-full px-4 py-2 font-extrabold border-2 border-black text-black bg-[#FF9F38] rounded-md hover:bg-[#ed912f] focus:outline-none focus:ring focus:ring-blue-500 focus:border-blue-500">
                Masuk
                </a>
            </form>
        </div>
    </div>
</body>
</html>
