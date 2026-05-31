<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class RecordController extends Controller
{
    private $supabaseUrl = 'https://uoaupbzgvivcylmwaxrm.supabase.co/rest/v1/';
    // Using your Service Role Key
    private $serviceKey = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6InVvYXVwYnpndml2Y3lsbXdheHJtIiwicm9sZSI6InNlcnZpY2Vfcm9sZSIsImlhdCI6MTc3NTc1MTQ3MywiZXhwIjoyMDkxMzI3NDczfQ.Bvx5cz2ZcjdoBheKAdsvx4NE7aK2J4jn3mdRJhXjIH4';

    public function index()
    {
        $response = Http::withHeaders([
            'apikey' => $this->serviceKey,
            'Authorization' => 'Bearer ' . $this->serviceKey,
            'Content-Type' => 'application/json',
        ])->get($this->supabaseUrl . '/records', [
            'select' => '*'
        ]);

        $records = $response->successful() ? $response->json() :[];

        // DEBUG: Uncomment the line below if nothing shows up on the page
        // dd($records, $response->body()); 

        return view('records', compact('records'));
    }

    public function show($id)
    {
        $response = Http::withHeaders([
            'apikey' => $this->serviceKey,
            'Authorization' => 'Bearer ' . $this->serviceKey,
        ])->get($this->supabaseUrl . '/records', [
            'id' => 'eq.' . $id
        ]);

        $data = $response->json();
        
        if (empty($data)) {
            abort(404, 'Record not found in database');
        }

        $record = $data[0];
        return view('record-detail', compact('record'));
    }
}