<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Practical;
use Carbon\Carbon;

use Illuminate\Http\Request;

class PracticalController extends Controller
{
    //
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $data = Practical::all();
        return view('backend.practical.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $readonly = false;
        return view('backend.practical.create', compact('readonly'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'practical'  => 'required|string',
        ]);
        $validation = $request->all();

        Practical::create($validation);
        return redirect()->route('practical.index')->with('success', 'Data Berhasil Disimpan');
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
        $data = Practical::findOrFail($id);
        $readonly = false;
        return view('backend.practical.edit', compact('data', 'readonly'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $data = Practical::findOrFail($id);

        $request->validate([
            'practical'  => 'required|string|',
        ]);
        $validation = $request->all();

        $data->update($validation);
        return redirect()->route('practical.index')->with('success', 'Data Berhasil Disimpan');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function confirmDelete($id)
    {
        $data = Practical::findOrFail($id);
        $readonly = true;
        return view('backend.practical.delete', compact('data', 'readonly'));
    }

    public function destroy(string $id)
    {
        //
        $data = Practical::findOrFail($id);
        $data->update([
            'deleted_at'    => Carbon::now(),
        ]);
        return redirect()->route('practical.index')->with('success', 'Data Berhasil Dihapus');
    }
}
