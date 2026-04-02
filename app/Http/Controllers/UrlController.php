<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str; 
use Illuminate\Http\Request;
use App\Models\Url;

class UrlController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'input_url' => ['required', 'url', 'active_url']
        ]);

        $urlOriginal = $request->input_url;

        $novoCodigo = Str::random(6);

        Url::create([
            'original_url' => $urlOriginal,
            'short_code'   => $novoCodigo,
            // 'clicks_count' => 0
        ]);

        $urlGerada = url('/') . '/' . $novoCodigo;

        return redirect()->route('url.index')->with('url_pronta', $urlGerada);
    }
    
    /*
     public function create()
    {
        
    }

    public function show(string $id)
    {
        
    }

    public function edit(string $id)
    {
        
    }

    public function update(Request $request, string $id)
    {
        
    }

    public function destroy(string $id)
    {
        
    }
*/
}
