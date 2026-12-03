<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveTrafogiRequest;
use App\Models\Gi;
use App\Models\Trafogi;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TrafogiController extends Controller
{
    public function index(): View
    {
        return view('trafogis.index', [
            'trafogis' => Trafogi::query()
                ->with('gi:id,nama_gi')
                ->orderBy('nama_trafo_gi')
                ->orderBy('id')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return $this->form(null);
    }

    public function store(SaveTrafogiRequest $request): RedirectResponse
    {
        Trafogi::query()->create($request->validated());

        return redirect()->route('trafogis.index')->with('status', 'Trafo GI berhasil ditambahkan.');
    }

    public function edit(Trafogi $trafogi): View
    {
        return $this->form($trafogi);
    }

    public function update(SaveTrafogiRequest $request, Trafogi $trafogi): RedirectResponse
    {
        $trafogi->update($request->validated());

        return redirect()->route('trafogis.index')->with('status', 'Trafo GI berhasil diperbarui.');
    }

    public function destroy(Trafogi $trafogi): RedirectResponse
    {
        $trafogi->delete();

        return redirect()->route('trafogis.index')->with('status', 'Trafo GI berhasil dihapus.');
    }

    private function form(?Trafogi $trafogi): View
    {
        return view('trafogis.form', [
            'trafogi' => $trafogi,
            'gis' => Gi::query()
                ->orderBy('nama_gi')
                ->orderBy('id')
                ->get(['id', 'nama_gi']),
        ]);
    }
}
