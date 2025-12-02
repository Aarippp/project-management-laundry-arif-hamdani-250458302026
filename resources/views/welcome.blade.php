<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Laundry Kiw</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <!-- Tailwind CDN (for quick prototype) -->
  <script src="https://cdn.tailwindcss.com"></script>
  <meta name="description" content="Laundry Kiw - layanan laundry cepat, wangi, dan terpercaya. Order online, jemput & antar, hasil rapi dan hemat waktu." />
  <style>
    :root{--accent:#0ea5a4}
    body{font-family:Inter,ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial}
    .glass{background:rgba(255,255,255,0.5);backdrop-filter:blur(6px)}
  </style>
</head>
<body class="bg-gradient-to-b from-gray-50 to-white text-gray-800">
  <!-- Navigation -->
  <header class="sticky top-0 z-30 bg-white/60 backdrop-blur-sm shadow-sm">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">
        <a href="#" class="inline-flex items-center gap-3">
          <div class="w-10 h-10 rounded-lg flex items-center justify-center bg-gradient-to-br from-green-400 to-teal-500 text-white font-bold">LK</div>
          <div>
            <h1 class="text-lg font-semibold">Laundry Kiw</h1>
            <p class="text-xs text-gray-500 -mt-1">Cepat • Bersih • Terpercaya</p>
          </div>
        </a>
        <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
          <a href="#services" class="hover:text-teal-600">Layanan</a>
          <a href="#about" class="hover:text-teal-600">Tentang</a>
          <a href="#pricing" class="hover:text-teal-600">Harga</a>
          <a href="#contact" class="hover:text-teal-600">Kontak</a>
          <a href="{{ route('login') }}" class="ml-4 inline-block px-4 py-2 rounded-md bg-teal-500 text-white shadow-sm hover:brightness-95">Login</a>
        </nav>
        <!-- Mobile menu button -->
        <div class="md:hidden">
          <button id="btn-menu" aria-label="Open menu" class="p-2 rounded-md hover:bg-gray-100">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>
        </div>
      </div>
    </div>
    <!-- Mobile menu panel -->
    <div id="panel-menu" class="md:hidden hidden border-t bg-white/90">
      <div class="px-6 py-4 flex flex-col gap-3">
        <a href="#services" class="py-2">Layanan</a>
        <a href="#about" class="py-2">Tentang</a>
        <a href="#pricing" class="py-2">Harga</a>
        <a href="#contact" class="py-2">Kontak</a>
        <a href="{{ route('login') }}" class="py-2 rounded-md bg-teal-500 text-white text-center">Login</a>
      </div>
    </div>
  </header>

  <!-- Hero -->
  <main>
    <section class="relative overflow-hidden">
      <div class="max-w-7xl mx-auto px-6 lg:px-8 py-16 lg:py-24 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
        <div class="space-y-6">
          <p class="inline-flex items-center gap-2 text-sm text-teal-700 font-semibold bg-teal-50 px-3 py-1 rounded-full w-max">Laundry Kiw — Solusi Cuci Pakaian</p>
          <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight">Pakaian Bersih, Wangi, Rapi — Tanpa Ribet</h2>
          <p class="text-gray-600 max-w-xl">Layanan laundry satu pintu: cuci, kering, setrika & paket antar-jemput. Hemat waktu, hasil profesional, dan layanan ramah pelanggan.</p>
          <div class="flex flex-wrap gap-3 mt-4">
            <a href="{{ route('login') }}" class="px-5 py-3 rounded-md bg-teal-500 text-white font-semibold shadow hover:brightness-95">Login dan Order Sekarang</a>
          </div>

          <div class="mt-6 grid grid-cols-2 sm:grid-cols-4 gap-3 text-sm">
            <div class="flex flex-col">
              <span class="text-xl font-bold">2 jam</span>
              <span class="text-gray-500">Express</span>
            </div>
            <div class="flex flex-col">
              <span class="text-xl font-bold">99%</span>
              <span class="text-gray-500">Kepuasan</span>
            </div>
            <div class="flex flex-col">
              <span class="text-xl font-bold">Antar/Jemput</span>
              <span class="text-gray-500">Gratis* di area tertentu</span>
            </div>
            <div class="flex flex-col">
              <span class="text-xl font-bold">Lokasi</span>
              <span class="text-gray-500">Mudah dijangkau</span>
            </div>
          </div>
        </div>

        <div class="relative">
          <div class="rounded-2xl overflow-hidden shadow-lg">
            <img src="/assets/img/tokolaundry.jpeg" alt="Laundry" class="object-cover w-full h-80 sm:h-96 lg:h-full">
          </div>
          <div class="absolute -bottom-6 right-6 bg-white p-4 rounded-xl shadow-md border">
            <p class="text-xs text-gray-500">Punya pertanyaan?</p>
            <p class="text-sm font-semibold">Chat atau telepon kami — 0877-7697-3050</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Services -->
    <section id="services" class="py-12 bg-gradient-to-b from-white to-gray-50">
      <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-8">
          <h3 class="text-lg font-semibold text-teal-600">Layanan Kami</h3>
          <p class="text-gray-600 mt-2 max-w-2xl mx-auto">Pilih paket yang sesuai: per potong, kiloan, dry cleaning, atau layanan spesial untuk selimut dan karpet.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
          <div class="p-6 bg-white rounded-2xl shadow">
            <div class="w-12 h-12 rounded-md bg-teal-50 flex items-center justify-center mb-4">🧺</div>
            <h4 class="font-semibold">Kiloan</h4>
            <p class="text-sm text-gray-500 mt-2">Murah & cepat cocok untuk sehari-hari.</p>
          </div>
          <div class="p-6 bg-white rounded-2xl shadow">
            <div class="w-12 h-12 rounded-md bg-teal-50 flex items-center justify-center mb-4">👔</div>
            <h4 class="font-semibold">Satuan / Potong</h4>
            <p class="text-sm text-gray-500 mt-2">Baju kerja, kemeja, dan pakaian khusus.</p>
          </div>
          <div class="p-6 bg-white rounded-2xl shadow">
            <div class="w-12 h-12 rounded-md bg-teal-50 flex items-center justify-center mb-4">✨</div>
            <h4 class="font-semibold">Dry Cleaning</h4>
            <p class="text-sm text-gray-500 mt-2">Perawatan lembut untuk bahan sensitif.</p>
          </div>
          <div class="p-6 bg-white rounded-2xl shadow">
            <div class="w-12 h-12 rounded-md bg-teal-50 flex items-center justify-center mb-4">🚚</div>
            <h4 class="font-semibold">Antar & Jemput</h4>
            <p class="text-sm text-gray-500 mt-2">Praktis tanpa keluar rumah (syarat dan ketentuan berlaku).</p>
          </div>
        </div>
      </div>
    </section>

    <!-- About -->
    <section id="about" class="py-12">
      <div class="max-w-7xl mx-auto px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
        <div>
          <h3 class="text-2xl font-bold">Tentang Laundry Kiw</h3>
          <p class="mt-4 text-gray-600">Laundry Kiw berdiri untuk memberikan layanan cuci & setrika berkualitas dengan proses profesional dan harga bersahabat. Kami menggunakan sabun berkualitas, proses terpisah untuk setiap warna, dan pemeriksaan akhir sebelum dikembalikan ke pelanggan.</p>
          <ul class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm text-gray-600">
            <li>• Proses terstandarisasi</li>
            <li>• Teknisi berpengalaman</li>
            <li>• Hasil rapih & wangi</li>
            <li>• Jaminan kepuasan</li>
          </ul>
        </div>
        <div class="rounded-2xl overflow-hidden shadow-lg">
          <img src="/assets/img/baju.jpeg" alt="About Laundry" class="object-cover w-full h-64 lg:h-72">
        </div>
      </div>
    </section>

    <!-- Pricing -->
    <section id="pricing" class="py-12 bg-white">
      <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">
        <h3 class="text-xl font-semibold text-teal-600">Paket & Harga</h3>
        <p class="text-gray-600 mt-2">Harga transparan dan fleksibel sesuai kebutuhanmu.</p>
        <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-6">
          <div class="p-6 border rounded-2xl">
            <h4 class="font-bold">Paket Hemat</h4>
            <p class="mt-2 text-3xl font-extrabold">Rp15.000/kg</p>
            <p class="text-sm text-gray-500 mt-2">Cuci + Kering</p>
            <a href="#order" class="mt-4 inline-block px-4 py-2 rounded-md border">Pilih</a>
          </div>
          <div class="p-6 border-2 border-teal-500 rounded-2xl bg-teal-50">
            <h4 class="font-bold">Paket Standar</h4>
            <p class="mt-2 text-3xl font-extrabold">Rp22.000/kg</p>
            <p class="text-sm text-gray-500 mt-2">Cuci + Kering + Setrika</p>
            <a href="#order" class="mt-4 inline-block px-4 py-2 rounded-md bg-teal-500 text-white">Pilih</a>
          </div>
          <div class="p-6 border rounded-2xl">
            <h4 class="font-bold">Dry Cleaning</h4>
            <p class="mt-2 text-3xl font-extrabold">Mulai Rp30.000</p>
            <p class="text-sm text-gray-500 mt-2">Tergantung bahan</p>
            <a href="#order" class="mt-4 inline-block px-4 py-2 rounded-md border">Pilih</a>
          </div>
        </div>
      </div>
    </section>

    <!-- Testimonials -->
    <section class="py-12 bg-gray-50">
      <div class="max-w-4xl mx-auto px-6 lg:px-8 text-center">
        <h3 class="text-lg font-semibold text-teal-600">Apa Kata Mereka</h3>
        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
          <blockquote class="p-4 bg-white rounded-lg shadow">"Hasilnya selalu rapi dan wangi. Antar-jemputnya juga sangat membantu." — Siti</blockquote>
          <blockquote class="p-4 bg-white rounded-lg shadow">"Pelayanan cepat dan staff ramah. Harga sesuai dengan kualitas." — Budi</blockquote>
        </div>
      </div>
    </section>

    <!-- Contact / Order -->
    <section id="contact" class="py-12">
      <div class="max-w-3xl mx-auto px-6 lg:px-8">
        <h3 class="text-xl font-semibold">Hubungi / Order</h3>
        <p class="text-gray-600 mt-1">Isi formulir berikut untuk layanan jemput-antar atau pertanyaan lainnya.</p>
        <form id="order" class="mt-6 grid grid-cols-1 gap-4">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <input placeholder="Nama lengkap" class="p-3 rounded-md border" required>
            <input placeholder="Nomor telepon (WhatsApp)" class="p-3 rounded-md border" required>
          </div>
          <input placeholder="Alamat lengkap (untuk jemput)" class="p-3 rounded-md border" required>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <select class="p-3 rounded-md border">
              <option>Pilih layanan: Kiloan</option>
              <option>Potong / Satuan</option>
              <option>Dry Cleaning</option>
              <option>Antar & Jemput</option>
            </select>
            <input placeholder="Berat / estimasi (kg)" class="p-3 rounded-md border">
          </div>
          <textarea placeholder="Catatan (mis. bahan sensitif, noda khusus)" class="p-3 rounded-md border" rows="3"></textarea>
          <div class="flex items-center gap-4">
            <button type="submit" class="px-6 py-3 rounded-md bg-teal-500 text-white font-semibold">Kirim Pesanan</button>
            <a href="tel:0812XXXXXXXX" class="px-4 py-3 rounded-md border">Telepon</a>
          </div>
        </form>
      </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white border-t">
      <div class="max-w-7xl mx-auto px-6 lg:px-8 py-8 flex flex-col md:flex-row items-center justify-between gap-4">
        <div>
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg flex items-center justify-center bg-gradient-to-br from-green-400 to-teal-500 text-white font-bold">LK</div>
            <div>
              <p class="font-semibold">Laundry Kiw</p>
              <p class="text-xs text-gray-500">Jl. Contoh No.123 — Area layanan: sekitar kota</p>
            </div>
          </div>
        </div>
        <div class="text-sm text-gray-600">© <span id="year"></span> Laundry Kiw — All rights reserved</div>
      </div>
    </footer>
  </main>

  <script>
    // Mobile menu toggle
    document.getElementById('btn-menu').addEventListener('click', function(){
      const panel = document.getElementById('panel-menu');
      panel.classList.toggle('hidden');
    });

    // Insert current year
    document.getElementById('year').textContent = new Date().getFullYear();

    // Simple form handler (prototype)
    document.getElementById('order').addEventListener('submit', function(e){
      e.preventDefault();
      alert('Terima kasih! Pesanan Anda telah dikirim. Kami akan menghubungi Anda melalui WhatsApp.');
      this.reset();
    });
  </script>
</body>
</html>
