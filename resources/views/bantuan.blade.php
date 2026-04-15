<!DOCTYPE html><html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ Event</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-pink-50 font-sans"> 
    <div class="max-w-3xl mx-auto py-10 px-5">
    <a href="/" class="inline-block bg-indigo-600 text-white font-semibold py-2 px-6 rounded-lg hover:bg-indigo-700 hover:shadow-md transition duration-300">
    Kembali ke Home
</a>

    <h1 class="text-3xl font-bold text-center text-pink-600 mb-8">FAQ Event</h1><div class="space-y-4">

    <div class="bg-white rounded-2xl shadow p-4">
        <button onclick="toggleFAQ(1)" class="w-full text-left flex justify-between items-center">
        <span class="font-semibold text-gray-700">Kapan event berlangsung?</span>
        <span id="icon-1">+</span>
        </button>
        <p id="faq-1" class="mt-2 text-gray-600 hidden">Event akan berlangsung pada 20-22 Mei 2026.</p>
    </div>

    <div class="bg-white rounded-2xl shadow p-4">
        <button onclick="toggleFAQ(2)" class="w-full text-left flex justify-between items-center">
        <span class="font-semibold text-gray-700">Dimana lokasi event?</span>
        <span id="icon-2">+</span>
        </button>
        <p id="faq-2" class="mt-2 text-gray-600 hidden">Event diadakan di Jakarta Convention Center.</p>
    </div>

    <div class="bg-white rounded-2xl shadow p-4">
        <button onclick="toggleFAQ(3)" class="w-full text-left flex justify-between items-center">
        <span class="font-semibold text-gray-700">Apakah event ini gratis?</span>
        <span id="icon-3">+</span>
        </button>
        <p id="faq-3" class="mt-2 text-gray-600 hidden">Sebagian sesi gratis, namun ada juga yang berbayar.</p>
    </div>

    <div class="bg-white rounded-2xl shadow p-4">
        <button onclick="toggleFAQ(4)" class="w-full text-left flex justify-between items-center">
        <span class="font-semibold text-gray-700">Bagaimana cara mendaftar?</span>
        <span id="icon-4">+</span>
        </button>
        <p id="faq-4" class="mt-2 text-gray-600 hidden">Pendaftaran bisa dilakukan melalui website resmi event.</p>
    </div>

    </div>

    </div> 
        <script>
            function toggleFAQ(id) {
            const content = document.getElementById(`faq-${id}`);
            const icon = document.getElementById(`icon-${id}`);

            content.classList.toggle("hidden");
            icon.textContent = content.classList.contains("hidden") ? "+" : "-";
            }
        </script>
    </body>
</html>