<?php

namespace App\Http\Controllers;

use App\Models\chars;
use Illuminate\Http\Request;

class CharsController extends Controller
{
    public function index()
    {
        $characters = chars::latest()->get();
        return view('characters.index', compact('characters'));
    }

    public function create()
    {
        return view('characters.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'power' => 'required',
            'universe' => 'required',
        ]);

        chars::create($request->all());

        return redirect()->route('characters.index')
            ->with('success', 'Character created successfully.');
    }

    public function edit(chars $character)
    {
        return view('characters.edit', compact('character'));
    }

    public function update(Request $request, chars $character)
    {
        $request->validate([
            'name' => 'required',
            'power' => 'required',
            'universe' => 'required',
        ]);

        $character->update($request->all());

        return redirect()->route('characters.index')
            ->with('success', 'Character updated successfully.');
    }

    public function destroy(chars $character)
    {
        $character->delete();
        return redirect()->route('characters.index')
            ->with('success', 'Character deleted successfully.');
    }
}