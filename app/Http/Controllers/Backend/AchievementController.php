<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use Carbon\Carbon;

use Illuminate\Http\Request;

class AchievementController extends Controller
{
    //
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $data = Achievement::all();
        return view('backend.achievement.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $readonly = false;
        return view('backend.achievement.create', compact('readonly'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'achievement'  => 'required|string',
        ]);
        $validation = $request->all();

        Achievement::create($validation);
        return redirect()->route('achievement.index')->with('success', 'Data Berhasil Disimpan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $data = Achievement::findOrFail($id);
        $readonly = false;
        return view('backend.achievement.edit', compact('data', 'readonly'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $data = Achievement::findOrFail($id);

        $request->validate([
            'achievement'  => 'required|string|',
        ]);
        $validation = $request->all();

        $data->update($validation);
        return redirect()->route('achievement.index')->with('success', 'Data Berhasil Disimpan');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function confirmDelete($id)
    {
        $data = Achievement::findOrFail($id);
        $readonly = true;
        return view('backend.achievement.delete', compact('data', 'readonly'));
    }

    public function destroy(string $id)
    {
        //
        $data = Achievement::findOrFail($id);
        $data->update([
            'deleted_at'    => Carbon::now(),
        ]);
        return redirect()->route('achievement.index')->with('success', 'Data Berhasil Dihapus');
    }
}
