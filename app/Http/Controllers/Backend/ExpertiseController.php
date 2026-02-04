<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Expertise;
use Illuminate\Http\Request;

class ExpertiseController extends Controller
{
    public function create()
    {
        return view('backend.expertise.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'skill_name' => 'required',
            'level'      => 'required|integer|min:1|max:5',
        ]);
        Expertise::create($request->all());
        return redirect()->route('dashboard.index')->with('success', 'Skill berhasil ditambah');
    }

    public function edit($id)
    {
        $data = Expertise::findOrFail($id);
        return view('backend.expertise.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Expertise::findOrFail($id);
        $request->validate([
            'skill_name' => 'required',
            'level'      => 'required|integer|min:1|max:5',
        ]);
        $data->update($request->all());
        return redirect()->route('dashboard.index')->with('success', 'Skill berhasil diupdate');
    }

    public function confirmDelete($id)
    {
        $data = Expertise::findOrFail($id);
        return view('backend.expertise.delete', compact('data'));
    }

    public function destroy($id)
    {
        Expertise::findOrFail($id)->delete();
        return redirect()->route('dashboard.index')->with('success', 'Skill berhasil dihapus');
    }
}
