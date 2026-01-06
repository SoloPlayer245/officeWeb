<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ExportController extends Controller
{
   public function exportPerBulan($year, $month)
    {
        // casting biar aman
        $year  = (int) $year;
        $month = (int) $month;

        // validasi bulan
        if ($month < 1 || $month > 12) {
            abort(404);
        }

        // set bahasa Indonesia (optional)
        Carbon::setLocale('id');

        // range 1 bulan
        $start = Carbon::create($year, $month, 1)->startOfMonth();
        $end   = Carbon::create($year, $month, 1)->endOfMonth();

        // nama file
        $bulan    = Carbon::create($year, $month)->translatedFormat('F');
        $fileName = "Leads_{$bulan}_{$year}.csv";

        return response()->streamDownload(function () use ($start, $end) {

            $file = fopen('php://output', 'w');

            // BOM biar Excel aman
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // header CSV
            fputcsv($file, [
                'ID',
                'Nama',
                'Kategori',
                'Deskripsi',
                'Pesan',
                'Status',
                'Tanggal Dibuat',
            ], ';');


            DB::table('leads')
                ->whereBetween('created_at', [$start, $end])
                ->orderBy('id')
                ->chunk(500, function ($rows) use ($file) {
                    foreach ($rows as $row) {
                       fputcsv($file, [
                        $row->id,
                        $row->nama,
                        $row->kategori,
                        $row->deskripsi,
                        $row->pesan,
                        $row->status ? 'Aktif' : 'Nonaktif',
                        Carbon::parse($row->created_at)->format('d-m-Y H:i'),
                    ], ';');
                    }
                });

            fclose($file);

        }, $fileName, [
            'Content-Type' => 'text/csv',
        ]);
    }
}
