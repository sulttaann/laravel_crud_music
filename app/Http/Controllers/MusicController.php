<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Music; 

class MusicController extends Controller
{
    public function index()
    {
        $musics = Music::all();
        return view('music.index', compact('musics'));
    }

    public function create()
    {
        return view('music.create');
    }

    public function store(Request $request)
    {
        Music::create($request->all());
        return redirect()->route('musics.index');
    }

    public function edit($id)
    {
        $music = Music::findOrFail($id); 
        return view('music.edit', compact('music'));
    }

    public function update(Request $request, $id)
    {
        $music = Music::findOrFail($id); 
        $music->update($request->all());

        return redirect()->route('musics.index');
    }

    public function destroy($id)
    {
        $music = Music::findOrFail($id); 
        $music->delete();

        return redirect()->route('musics.index');
    }
}