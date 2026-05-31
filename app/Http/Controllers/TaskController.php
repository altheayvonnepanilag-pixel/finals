<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class TaskController extends Controller
{
    public function index()
    {
        $response = Http::withHeaders([
            'apikey'        => env('SUPABASE_KEY'),
            'Authorization' => 'Bearer ' . env('SUPABASE_KEY'),
        ])->get(env('SUPABASE_URL') . '/rest/v1/tasks', [
            'select' => '*',
            'order'  => 'created_at.desc',
        ]);

        $tasks = $response->json();
        return view('tasks.index', compact('tasks'));
    }

    public function apiIndex()
    {
        $response = Http::withHeaders([
            'apikey'        => env('SUPABASE_KEY'),
            'Authorization' => 'Bearer ' . env('SUPABASE_KEY'),
        ])->get(env('SUPABASE_URL') . '/rest/v1/tasks', [
            'select' => '*',
            'order'  => 'created_at.desc',
        ]);

        return response()->json($response->json());
    }
}