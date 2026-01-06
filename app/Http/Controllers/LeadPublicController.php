<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;

class LeadPublicController extends Controller
{
    public function index(){
        $leads = Lead::latest()->paginate(10);
        return view('admin.leads.index', compact('leads'));
    }
     public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|in:magang,layanan',
            'deskripsi' => 'required|string',
            'pesan' => 'required|string'
        ]);

        Lead::create([
            'nama' => $request->nama,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'pesan' => $request->pesan,
        ]);

        return response()->json([
            'success' => true
        ]);
    }
    public function updateStatus(Request $request, Lead $lead)
    {
        $request->validate([
            'status' => 'required|in:baru,diproses,selesai',
        ]);

        $lead->update([
            'status' => $request->status,
        ]);

        return response()->json([
            'success' => true,
            'status'  => $lead->status,
        ]);
    }
}
