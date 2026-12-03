<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookedDate;
use App\Models\CustomRequest;
use App\Models\Destination;
use App\Models\TransportOffering;
use Illuminate\Http\Request;

/**
 * Controller: Admin\DashboardController
 *
 * Mengelola halaman utama (dashboard) statistik panel admin.
 * Menampilkan ringkasan statistik dan aktivitas terbaru.
 */
class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard admin.
     */
    public function index()
    {
        // 1. Hitung statistik ringkasan
        $stats = [
            'total_requests'     => CustomRequest::count(),
            'pending_requests'   => CustomRequest::where('status', 'pending')->count(),
            'confirmed_requests' => CustomRequest::where('status', 'confirmed')->count(),
            'total_destinations' => Destination::count(),
            'total_transport'    => TransportOffering::active()->vehicles()->count(),
        ];

        // 2. Ambil 5 permintaan rombongan terbaru
        $recentRequests = CustomRequest::with('destination')
            ->latest()
            ->take(5)
            ->get();

        // 3. Ambil tanggal terpesan terdekat
        $upcomingBookings = BookedDate::with('customRequest')
            ->where('booked_date', '>=', now()->toDateString())
            ->orderBy('booked_date', 'asc')
            ->take(5)
            ->get();

        // 4. Data Kalender Bulan Berjalan
        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();
        $bookedDateDays = BookedDate::whereBetween('booked_date', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])
            ->pluck('booked_date')
            ->map(fn($d) => \Carbon\Carbon::parse($d)->day)
            ->unique()
            ->values()
            ->toArray();

        // 5. Tren Permintaan Quotation 14 Hari Terakhir (Data Real)
        $trendStart = now()->subDays(13)->startOfDay();
        $dailyCounts = CustomRequest::where('created_at', '>=', $trendStart)
            ->get(['created_at'])
            ->groupBy(fn($item) => $item->created_at->format('Y-m-d'))
            ->map->count();

        $dailyTrend = [];
        for ($i = 13; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $key = $date->format('Y-m-d');
            $dailyTrend[] = [
                'date'  => $date->format('d M'),
                'label' => $date->format('j M'),
                'count' => (int) ($dailyCounts[$key] ?? 0),
            ];
        }

        // 6. Data Aktivitas Terbaru
        $activities = [];
        foreach ($recentRequests->take(4) as $req) {
            if ($req->status === 'confirmed') {
                $activities[] = [
                    'type' => 'confirmed',
                    'title' => 'Pemesanan dikonfirmasi untuk ' . $req->client_name,
                    'time' => $req->updated_at ? $req->updated_at->diffForHumans() : 'Baru saja',
                    'icon' => 'check',
                ];
            } else {
                $activities[] = [
                    'type' => 'new',
                    'title' => 'Quotation baru dari ' . $req->client_name . ($req->institution_name ? ' (' . $req->institution_name . ')' : ''),
                    'time' => $req->created_at ? $req->created_at->diffForHumans() : 'Baru saja',
                    'icon' => 'document',
                ];
            }
        }
        foreach ($upcomingBookings->take(2) as $booking) {
            $activities[] = [
                'type' => 'calendar',
                'title' => 'Tanggal terpesan: ' . ($booking->label ?? 'Pemesanan') . ' (' . $booking->booked_date->format('d M') . ')',
                'time' => $booking->created_at ? $booking->created_at->diffForHumans() : 'Hari ini',
                'icon' => 'calendar',
            ];
        }

        return view('admin.dashboard', compact('stats', 'recentRequests', 'upcomingBookings', 'bookedDateDays', 'dailyTrend', 'activities'));
    }
}
