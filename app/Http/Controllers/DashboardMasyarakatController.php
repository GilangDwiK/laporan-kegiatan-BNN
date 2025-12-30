<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;
use App\Models\ActivityImage;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon; 

class DashboardMasyarakatController extends Controller
{
    // 1. Halaman Dashboard Pengunjung (Masyarakat)
    public function index()
    {
        $activities = Activity::with('images')
            ->whereIn('category', ['Penyuluhan', 'Sosialisasi']) 
            ->latest()
            ->limit(5)
            ->get();
            
        return view('dashboard-masyarakat', compact('activities'));
    }

    // 2. Halaman Kegiatan Pengunjung (Masyarakat)
    public function kegiatan()
    {
        $activities = Activity::with('images')
            ->whereIn('category', ['Penyuluhan', 'Sosialisasi'])
            ->latest()
            ->get();

        return view('kegiatan', compact('activities'));
    }

    // 3. Simpan Kegiatan (Tanpa WA) - Otomatis NON-DIPA
    public function store(Request $request)
    {
        // A. Validasi
        $request->validate([
            'title' => 'required',
            'category' => 'required',
            'executor' => 'required',
            'date' => 'required|date',
            'time' => 'required',
            'participants_count' => 'required|numeric',
            'location' => 'required',
            'description' => 'required',
            'photos' => 'array|max:10',
            'photos.*' => 'image|mimes:jpeg,png,jpg|max:5120',
        ]);

        // B. Persiapkan Data
        $data = $request->except('photos');
        
        // --- LOGIKA BARU: Set Default NON-DIPA ---
        $data['budget_type'] = 'NON-DIPA'; 
        // -----------------------------------------

        // C. Simpan Data ke Database
        $activity = Activity::create($data);

        // D. Simpan Gambar
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('activities', 'public');
                ActivityImage::create([
                    'activity_id' => $activity->id,
                    'image_path' => $path
                ]);
            }
        }

        // E. Return Success 
        return redirect()->back()->with('success', 'Kegiatan berhasil ditambahkan!');
    }
}