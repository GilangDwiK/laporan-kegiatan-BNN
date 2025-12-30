<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;
use App\Models\ActivityImage;
use App\Models\Category;
use Carbon\Carbon; 
use Barryvdh\DomPDF\Facade\Pdf;

class PegawaiController extends Controller
{
    // 1. Dashboard Pegawai
    public function dashboard()
    {
        $activities = Activity::with('images')->latest()->limit(5)->get();
        $categories = Category::all();
        return view('pegawai-dashboard', compact('activities', 'categories'));
    }

    // 2. Halaman Kegiatan Pegawai
    public function kegiatan()
    {
        $activities = Activity::with('images')->latest()->get();
        $categories = Category::all();
        return view('pegawai-kegiatan', compact('activities', 'categories'));
    }

    // 3. Simpan Kegiatan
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
        $imageLinks = [];

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('activities', 'public');
                ActivityImage::create([
                    'activity_id' => $activity->id,
                    'image_path' => $path
                ]);
                $imageLinks[] = asset('storage/' . $path);
            }
        }

        $targetNumber = config('services.wa.target_internal');
        $message = $this->generateWaMessage($activity, $imageLinks);
        $waUrl = "https://wa.me/{$targetNumber}?text={$message}";

        return redirect()->back()
        ->with('success', 'Kegiatan berhasil ditambahkan!')
        ->with('wa_url', $waUrl);
    }

    // 4. Update Kegiatan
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

    // 5. Laporan Pegawai
    public function laporan(Request $request)
    {
        $query = Activity::with('images')->latest();

        // --- UPDATE: Logika Filter Tanggal (Rentang & Single) ---
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        } elseif ($request->filled('start_date')) {
            $query->whereDate('date', $request->start_date);
        }
        // ---------------------------------------------------------
        
        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        $activities = $query->get();
        $total_activities = $activities->count();
        $total_participants = $activities->sum('participants_count');
        $available_years = []; 
        $categories = Category::all();

        return view('pegawai-laporan', compact(
            'activities', 
            'total_activities', 
            'total_participants', 
            'available_years',
            'categories'
        ));
    }

    private function generateWaMessage($activity, $imageLinks = [])
    {
        Carbon::setLocale('id');
        $date = Carbon::parse($activity->date)->translatedFormat('l, d F Y');
        $time = Carbon::parse($activity->time)->format('H.i');

        $text = "Kepada Yth :  *Kepala BNN RI*\n";
        $text .= "======================\n";
        $text .= "Dari              : *Kepala BNN Provinsi Jawa Tengah*\n"; 
        $text .= "=====================\n";
        $text .= "Tembusan Yth :\n";
        $text .= "1. Sestama\n"; 
        $text .= "2. Irtama\n";
        $text .= "3. Para Deputi\n";
        $text .= "4. Kapuslitdatin\n";
        $text .= "5. Karo Humas dan Protokol\n";
        $text .= "=====================\n\n";

        $text .= "Izin melaporkan Jenderal.\n";
        $text .= "Perihal : \n\n";

        // BAGIAN A: KEGIATAN
        $text .= "A. KEGIATAN :\n";
        $text .= "Jenis Kegiatan:\n";
        $text .= $activity->budget_type . "\n\n"; 
        
        $text .= "Nama Kegiatan :\n";
        $text .= strtoupper($activity->title) . "\n\n";

        // BAGIAN B: WAKTU
        $text .= "B. WAKTU PELAKSANAAN :\n";
        $text .= "Hari/Tanggal : " . $date . "\n";
        $text .= "Pukul : " . $time . " WIB\n\n";

        // BAGIAN C: TEMPAT
        $text .= "C. TEMPAT PELAKSANAAN :\n";
        $text .= $activity->location . "\n\n";

        // BAGIAN D: PELAKSANA
        $text .= "D. PELAKSANA TUGAS :\n";
        $text .= $activity->executor . "\n\n"; 

        // Bagian E. JUMLAH PESERTA
        $text .= "E. JUMLAH PESERTA :" . $activity->participants_count . " Orang\n\n";

        // BAGIAN F: URAIAN KEGIATAN
        $text .= "F. URAIAN KEGIATAN :\n";
        $text .= $activity->description . "\n";
        $text .= "Dalam kegiatan tersebut dilaksanakan :\n";
        $text .= "1. \n\n";

        if (!empty($imageLinks)) {
            $text .= "Dokumentasi Foto:\n";
            foreach ($imageLinks as $index => $link) {
                $num = $index + 1;
                $text .= "{$num}. {$link}\n";
            }
            $text .= "\n\n";
        }

        $text .= "Demikian laporan yang dapat kami sampaikan. Terima kasih.\n\n";

        $text .= "#warondrugsforhumanity\n";
        $text .= "#indonesiabersinar\n";
        $text .= "#BNNKotaSurakarta";

        return urlencode($text);
    }

    // 6. Export Laporan ke PDF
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