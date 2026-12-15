<?php

namespace App\Http\Controllers;

use App\Http\Requests\SavePenyulangRequest;
use App\Models\Gi;
use App\Models\Penyulang;
use App\Models\Trafogi;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PenyulangController extends Controller
{
    public function index(): View
    {
        return view('penyulangs.index', [
            'penyulangs' => Penyulang::query()
                ->with(['trafogi:id,id_gi,nama_trafo_gi', 'trafogi.gi:id,nama_gi'])
                ->orderBy('nama_penyulang')
                ->orderBy('id')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return $this->form(null);
    }

    public function store(SavePenyulangRequest $request): RedirectResponse
    {
        Penyulang::query()->create($request->safe()->except('id_gi'));

        return redirect()->route('penyulangs.index')->with('status', 'Penyulang berhasil ditambahkan.');
    }

    public function edit(Penyulang $penyulang): View
    {
        return $this->form($penyulang->load('trafogi:id,id_gi'));
    }

    public function update(SavePenyulangRequest $request, Penyulang $penyulang): RedirectResponse
    {
        $penyulang->update($request->safe()->except('id_gi'));

        return redirect()->route('penyulangs.index')->with('status', 'Penyulang berhasil diperbarui.');
    }

    public function destroy(Penyulang $penyulang): RedirectResponse
    {
        $penyulang->delete();

        return redirect()->route('penyulangs.index')->with('status', 'Penyulang berhasil dihapus.');
    }

    private function form(?Penyulang $penyulang): View
    {
        return view('penyulangs.form', [
            'penyulang' => $penyulang,
            'jenisPenyulang' => Penyulang::JENIS_PENYULANG,
            'gis' => Gi::query()->whereHas('trafogi')->orderBy('nama_gi')->get(['id', 'nama_gi']),
            'trafogis' => Trafogi::query()
                ->orderBy('nama_trafo_gi')
                ->orderBy('id')
                ->get(['id', 'id_gi', 'nama_trafo_gi']),
        ]);
    }
}
