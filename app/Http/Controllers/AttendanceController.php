<?php

namespace App\Http\Controllers;
use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $history = Attendance::where('user_id', auth()->id())
                ->latest()
                ->get();

    return view('absensi', compact('history'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'latitude' => 'required|string',
            'longitude' => 'required|string',
        ]);

        $officeLat = -7.778; 
        $officeLng = 110.3677;
        $maxRadius = 50; // dalam meter

        // 2. Hitung jarak di Server
        $distance = $this->haversine(
            $request->latitude, 
            $request->longitude, 
            $officeLat, 
            $officeLng
        );

        // 3. Validasi Akhir
        if ($distance > $maxRadius) {
            return back()->with('error', 'Gagal! Anda terdeteksi berada di luar radius kantor (' . round($distance) . ' meter).');
        }

        Attendance::create([
            'user_id' => auth()->id(),
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return back()->with('success', 'Absensi berhasil dicatat! Jarak: ' . round($distance) . 'm');
    }

    // Fungsi Matematika Haversine di PHP
    private function haversine($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // meter

        $latFrom = deg2rad($lat1);
        $lonFrom = deg2rad($lon1);
        $latTo = deg2rad($lat2);
        $lonTo = deg2rad($lon2);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));
            
        return $angle * $earthRadius;
    }
}
