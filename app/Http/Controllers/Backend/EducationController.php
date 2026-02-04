<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Education;
use Carbon\Carbon;

use Illuminate\Http\Request;

class EducationController extends Controller
{
    //
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $data = Education::all();
        return view('backend.education.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $readonly = false;
        return view('backend.education.create', compact('readonly'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'education'  => 'required|string',
        ]);
        $validation = $request->all();

        Education::create($validation);
        return redirect()->route('education.index')->with('success', 'Data Berhasil Disimpan');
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
        $data = Education::findOrFail($id);
        $readonly = false;
        return view('backend.education.edit', compact('data', 'readonly'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $data = Education::findOrFail($id);

        $request->validate([
            'education'  => 'required|string|',
        ]);
        $validation = $request->all();

        $data->update($validation);
        return redirect()->route('education.index')->with('success', 'Data Berhasil Disimpan');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function confirmDelete($id)
    {
        $data = Education::findOrFail($id);
        $readonly = true;
        return view('backend.education.delete', compact('data', 'readonly'));
    }

    public function destroy(string $id)
    {
        //
        $data = Education::findOrFail($id);
        $data->update([
            'deleted_at'    => Carbon::now(),
        ]);
        return redirect()->route('education.index')->with('success', 'Data Berhasil Dihapus');
    }
}
