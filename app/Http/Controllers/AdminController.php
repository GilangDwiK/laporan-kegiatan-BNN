<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;
use App\Models\ActivityImage;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon; 
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    // 1. Halaman Dashboard Admin
    public function dashboard()
    {
        $activities = Activity::with('images')->latest()->limit(5)->get();
        $categories = Category::all();
        return view('admin-dashboard', compact('activities', 'categories'));
    }

    // 2. Halaman Kelola Kegiatan Admin
    public function kegiatan()
    {
        $activities = Activity::with('images')->latest()->get();
        
        $categories = Category::all()->map(function($cat) {
            $cat->is_used = Activity::where('category', $cat->name)->exists();
            return $cat;
        });

        return view('admin-kegiatan', compact('activities', 'categories'));
    }

    // 3. FITUR: Tambah Kategori
    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories,name|max:50'
        ]);
        
        Category::create(['name' => $request->name]);
        return redirect()->back()->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    // 4. FITUR: Hapus Kategori
    public function destroyCategory($id)
    {
        $category = Category::findOrFail($id);
        
        if (Activity::where('category', $category->name)->exists()) {
            return redirect()->back()->with('error', 'Gagal! Kategori ini sedang digunakan dalam data kegiatan.');
        }

        $category->delete();
        return redirect()->back()->with('success', 'Kategori berhasil dihapus.');
    }

    // 5. UPDATE: Simpan Kegiatan Baru
    public function storeKegiatan(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'category' => 'required',
            'budget_type' => 'required', 
            'executor' => 'required',
            'date' => 'required|date',
            'time' => 'required',
            'participants_count' => 'required|numeric',
            'location' => 'required',
            'description' => 'required',
            'photos' => 'array|max:10',
            'photos.*' => 'image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $activity = Activity::create($request->except('photos'));

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('activities', 'public');
                ActivityImage::create([
                    'activity_id' => $activity->id,
                    'image_path' => $path
                ]);
            }
        }

        return redirect()->back()->with('success', 'Kegiatan berhasil ditambahkan!');
    }

    // 6. FITUR UPDATE: Edit Kegiatan
    public function updateKegiatan(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'category' => 'required',
            'budget_type' => 'required', 
            'executor' => 'required',
            'date' => 'required|date',
            'time' => 'required',
            'participants_count' => 'required|numeric',
            'location' => 'required',
            'description' => 'required',
            'photos' => 'array|max:10',
            'photos.*' => 'image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $activity = Activity::findOrFail($id);

        $activity->update([
            'title' => $request->title,
            'category' => $request->category,
            'budget_type' => $request->budget_type, 
            'executor' => $request->executor,
            'date' => $request->date,
            'time' => $request->time,
            'participants_count' => $request->participants_count,
            'location' => $request->location,
            'description' => $request->description,
        ]);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('activities', 'public');
                ActivityImage::create([
                    'activity_id' => $activity->id,
                    'image_path' => $path
                ]);
            }
        }

        return redirect()->back()->with('success', 'Data kegiatan berhasil diperbarui!');
    }

    // 7. FITUR HAPUS: Hapus Kegiatan 
    public function destroyKegiatan($id)
    {
        $activity = Activity::findOrFail($id);
        $activity->delete();
        return redirect()->back()->with('success', 'Kegiatan berhasil dihapus secara permanen.');
    }

    // 8. Halaman Laporan Admin
    public function laporan(Request $request)
    {
        $query = Activity::with('images')->latest();

        // --- UPDATE: Logika Filter Tanggal (Rentang & Single) ---
        if ($request->filled('start_date') && $request->filled('end_date')) {
            // Jika keduanya diisi: Cari rentang tanggal (Misal: 1 s/d 31)
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        } elseif ($request->filled('start_date')) {
            // Jika hanya tanggal awal diisi: Cari tanggal itu saja (Misal: Tgl 1 saja)
            $query->whereDate('date', $request->start_date);
        }
        // ---------------------------------------------------------

        // Filter Jenis Kegiatan
        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        $activities = $query->get();
        $total_activities = $activities->count();
        $total_participants = $activities->sum('participants_count');

        $available_years = []; 
        $categories = Category::all();

        return view('admin-laporan', compact(
            'activities', 
            'total_activities', 
            'total_participants', 
            'available_years',
            'categories'
        ));
    }

    // 9. FITUR: Export Laporan ke PDF (Admin)
    public function exportPdf(Request $request)
    {
        $query = Activity::latest();

        // --- UPDATE: Logika Filter Tanggal di PDF ---
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        } elseif ($request->filled('start_date')) {
            $query->whereDate('date', $request->start_date);
        }
        // -------------------------------------------

        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        $activities = $query->get();
        $pdf = Pdf::loadView('pdf.laporan', compact('activities'));

        return $pdf->download('laporan-kegiatan-bnn.pdf');
    }
}