<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\SubKategori;
use App\Models\Inventaris;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            $stats = [
                'kategori' => Kategori::count(),
                'subKategori' => SubKategori::count(),
                'inventaris' => Inventaris::count(),
            ];
            
            $inventarisTerbaru = Inventaris::with(['subKategori.kategori'])
                ->latest('tanggal_ditambahkan')
                ->take(5)
                ->get();

            return view('dashboard', compact('stats', 'inventarisTerbaru'));
        } catch (\Exception $e) {
            // Fallback jika ada error
            Log::error('Dashboard error: ' . $e->getMessage());
            return view('dashboard', [
                'stats' => ['kategori' => 0, 'subKategori' => 0, 'inventaris' => 0],
                'inventarisTerbaru' => collect()
            ]);
        }
    }
}