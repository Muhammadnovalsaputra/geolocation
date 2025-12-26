<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 overflow-hidden shadow-sm sm:rounded-lg text-center">
                <h3 class="mb-4 text-lg font-bold">Klik tombol di bawah untuk Absen</h3>
                
                @if(session('error'))
    <div class="mb-4 p-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400 font-bold border border-red-200" role="alert">
        <span class="font-medium">Peringatan!</span> {{ session('error') }}
    </div>
@endif

                <form action="{{ route('attendance.store') }}" method="POST" id="absenForm">
                    @csrf
                    <input type="hidden" name="latitude" id="latitude">
                    <input type="hidden" name="longitude" id="longitude">
                    <button type="button" onclick="getLocation()" class="bg-blue-500 text-black px-6 py-2 rounded-lg hover:bg-blue-600">
                        Absen Sekarang
                    </button>
                </form>
                <hr class="my-8">

<h4 class="text-md font-semibold mb-4 text-left">Riwayat Absensi Anda</h4>
<div class="overflow-x-auto">
    <table class="min-w-full bg-white border border-gray-200 text-left text-sm">
        <thead>
            <tr class="bg-gray-100">
                <th class="px-4 py-2 border">Tanggal & Jam</th>
                <th class="px-4 py-2 border">Latitude</th>
                <th class="px-4 py-2 border">Longitude</th>
                <th class="px-4 py-2 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($history as $item)
                <tr>
                    <td class="px-4 py-2 border">{{ $item->created_at->format('d M Y, H:i') }}</td>
                    <td class="px-4 py-2 border">{{ $item->latitude }}</td>
                    <td class="px-4 py-2 border">{{ $item->longitude }}</td>
                    <td class="px-4 py-2 border text-center">
                        <a href="https://www.google.com/maps?q={{ $item->latitude }},{{ $item->longitude }}" 
                           target="_blank" 
                           class="text-blue-500 hover:underline">
                           Lihat Map
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-4 py-2 border text-center text-gray-500">Belum ada riwayat absen.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

                <p id="status" class="mt-4 text-sm text-gray-500"></p>
            </div>
        </div>
    </div>

    <script>
        const officeLat = -7.778; // Ganti dengan latitude kantor Anda
        const officeLng = 110.3677; // Ganti dengan longitude kantor Anda
        const maxRadius = 50; // Jarak maksimum dalam kilometer
    function getLocation() {
        const status = document.getElementById('status');
        
        if (navigator.geolocation) {
            status.innerText = "Mencari lokasi...";
            // Kita panggil fungsi showPosition di sini
            navigator.geolocation.getCurrentPosition(showPosition, showError);
        } else {
            status.innerText = "Browser Anda tidak mendukung Geolocation.";
        }
    }

    // Tulis fungsi showPosition secara terpisah di sini
    function showPosition(position) {
        const userLat = position.coords.latitude;
        const userLng = position.coords.longitude;


        const distance = calculateDistance(userLat, userLng, officeLat, officeLng);

        if (distance > maxRadius) {
            document.getElementById('status').innerHTML = `
                <span class="text-red-500 font-bold">
                    Anda berada di luar radius! (Jarak: ${Math.round(distance)} meter). 
                    Maksimal ${maxRadius} meter dari kantor.
                </span>`;
        } else {
            document.getElementById('latitude').value = userLat;
            document.getElementById('longitude').value = userLng;
            
            document.getElementById('status').innerHTML = `
                <span class="text-green-600 font-bold">
                    Lokasi cocok! Jarak: ${Math.round(distance)} meter. Mengirim data...
                </span>`;
            
            // Submit form
            setTimeout(() => {
                document.getElementById('absenForm').submit();
            }, 1500);
        }
    }

    // 3. Fungsi Formula Haversine untuk menghitung jarak dua titik koordinat
    function calculateDistance(lat1, lon1, lat2, lon2) {
        const R = 6371e3; // Radius bumi dalam meter
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                  Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                  Math.sin(dLon/2) * Math.sin(dLon/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        return R * c; // Hasil dalam meter
    }

    function showError(error) {
        document.getElementById('status').innerText = "Gagal mengambil lokasi. Pastikan GPS aktif.";
    }
</script>
</x-app-layout>