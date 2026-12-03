<?php

namespace App\Http\Controllers;

use App\Http\Requests\SavePenyulangRequest;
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
        Penyulang::query()->create($request->validated());

        return redirect()->route('penyulangs.index')->with('status', 'Penyulang berhasil ditambahkan.');
    }

    public function edit(Penyulang $penyulang): View
    {
        return $this->form($penyulang);
    }

    public function update(SavePenyulangRequest $request, Penyulang $penyulang): RedirectResponse
    {
        $penyulang->update($request->validated());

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
            'trafogis' => Trafogi::query()
                ->orderBy('nama_trafo_gi')
                ->orderBy('id')
                ->get(['id', 'nama_trafo_gi']),
        ]);
    }
}
