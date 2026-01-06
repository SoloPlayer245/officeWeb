<?php

namespace App\Http\Controllers;

use App\Models\Jasa;
use App\Models\Lead;
use App\Models\Project;
use App\Models\Pelatihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function dashboard() {

        $leads = Lead::latest()->limit(5)->get();
        
        $jumlahJasa =Jasa::count();
        $jumlahPelatihan =Pelatihan::count();
        $jumlahProject =Project::count();

         $totalVisitor = DB::table('visitors')
            ->distinct('ip_address')
            ->count();

    

        $liveVisitor = DB::table('visitors')
            ->where('visited_at', '>=', now()->subMinutes(30))
            ->distinct('ip_address')
            ->count('ip_address');

 
        $hourlyVisitor = DB::table('visitors')
            ->selectRaw('HOUR(visited_at) as hour, COUNT(DISTINCT ip_address) as total')
            ->whereDate('visited_at', now()->toDateString())
            ->groupBy('hour')
            ->orderBy('hour')
            ->pluck('total', 'hour');

        $hourlyRaw = DB::table('visitors')
            ->selectRaw('HOUR(visited_at) as hour, COUNT(DISTINCT ip_address) as total')
            ->whereDate('visited_at', now()->toDateString())
            ->groupBy('hour')
            ->orderBy('hour')
            ->pluck('total', 'hour');
        $allHours = collect(range(0, 23));
        $hourlyData = $allHours->map(fn($h) => $hourlyRaw[$h] ?? 0);
        $hourLabels = $allHours->map(fn ($h) => sprintf('%02d:00', $h));

    
        return view('dashboard', compact('totalVisitor','liveVisitor', 'hourlyVisitor', 'allHours','hourlyData','hourLabels','jumlahJasa', 'jumlahPelatihan','jumlahProject','leads'));
    }

    public function totalVisitorRealtime()
    {
        $totalVisitor = DB::table('visitors')
            ->distinct('ip_address')
            ->count();

        return response()->json([
            'total' => $totalVisitor
        ]);
    }

    public function settingMenu() {
        return view('admin.settings.index');
    }
}
