<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveGardudistribusiRequest;
use App\Models\Gardudistribusi;
use App\Models\Penyulang;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GardudistribusiController extends Controller
{
    public function index(): View
    {
        return view('gardudistribusis.index', [
            'gardudistribusis' => Gardudistribusi::query()
                ->with([
                    'penyulang:id,id_trafo_gi,nama_penyulang',
                    'penyulang.trafogi:id,id_gi,nama_trafo_gi',
                    'penyulang.trafogi.gi:id,nama_gi',
                ])
                ->orderBy('nama_gardu')
                ->orderBy('id')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return $this->form(null);
    }

    public function store(SaveGardudistribusiRequest $request): RedirectResponse
    {
        Gardudistribusi::query()->create($request->validated());

        return redirect()->route('gardudistribusis.index')->with('status', 'Gardu Distribusi berhasil ditambahkan.');
    }

    public function edit(Gardudistribusi $gardudistribusi): View
    {
        return $this->form($gardudistribusi);
    }

    public function update(SaveGardudistribusiRequest $request, Gardudistribusi $gardudistribusi): RedirectResponse
    {
        $gardudistribusi->update($request->validated());

        return redirect()->route('gardudistribusis.index')->with('status', 'Gardu Distribusi berhasil diperbarui.');
    }

    public function destroy(Gardudistribusi $gardudistribusi): RedirectResponse
    {
        $gardudistribusi->delete();

        return redirect()->route('gardudistribusis.index')->with('status', 'Gardu Distribusi berhasil dihapus.');
    }

    private function form(?Gardudistribusi $gardudistribusi): View
    {
        return view('gardudistribusis.form', [
            'gardudistribusi' => $gardudistribusi,
            'jenisGardu' => Gardudistribusi::JENIS_GARDU,
            'penyulangs' => Penyulang::query()
                ->with(['trafogi:id,id_gi,nama_trafo_gi', 'trafogi.gi:id,nama_gi'])
                ->orderBy('nama_penyulang')
                ->orderBy('id')
                ->get(['id', 'id_trafo_gi', 'nama_penyulang']),
        ]);
    }
}
