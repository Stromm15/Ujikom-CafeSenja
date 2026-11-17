<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir - Kopi Senja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="bg-[#FFF9EB] font-poppins">
    @include('kasir.components.sidebar')

    <!-- Konten Utama (beri ml-64 agar sejajar di sebelah kanan sidebar) -->
    <main class="ml-64 p-8 min-h-screen">
        <h1 class="text-3xl font-extrabold text-gray-900">Buat Pesanan</h1>

        <!-- Isi konten menu & keranjang di sini -->
    </main>

</body>
</html>
