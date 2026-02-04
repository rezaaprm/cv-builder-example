<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Organisational;
use Carbon\Carbon;

use Illuminate\Http\Request;

class OrganisationalController extends Controller
{
    //
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $data = Organisational::all();
        return view('backend.organisational.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $readonly = false;
        return view('backend.organisational.create', compact('readonly'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'organisational'  => 'required|string',
        ]);
        $validation = $request->all();

        Organisational::create($validation);
        return redirect()->route('organisational.index')->with('success', 'Data Berhasil Disimpan');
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
        $data = Organisational::findOrFail($id);
        $readonly = false;
        return view('backend.organisational.edit', compact('data', 'readonly'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $data = Organisational::findOrFail($id);

        $request->validate([
            'organisational'  => 'required|string|',
        ]);
        $validation = $request->all();

        $data->update($validation);
        return redirect()->route('organisational.index')->with('success', 'Data Berhasil Disimpan');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function confirmDelete($id)
    {
        $data = Organisational::findOrFail($id);
        $readonly = true;
        return view('backend.organisational.delete', compact('data', 'readonly'));
    }

    public function destroy(string $id)
    {
        //
        $data = Organisational::findOrFail($id);
        $data->update([
            'deleted_at'    => Carbon::now(),
        ]);
        return redirect()->route('organisational.index')->with('success', 'Data Berhasil Dihapus');
    }
}
