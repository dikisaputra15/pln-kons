<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveKontrakmaterialRequest;
use App\Models\Kontrakmaterial;
use App\Models\Pelaksana;
use App\Models\Stokmaterial;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KontrakmaterialController extends Controller
{
    public function index(): View
    {
        return view('kontrakmaterials.index', [
            'kontrakmaterials' => Kontrakmaterial::query()
                ->with(['stokMaterial:id,nama_material,id_satuan', 'stokMaterial.satuan:id,nama_satuan', 'pelaksana:id,nama_pelaksana'])
                ->with('transaksiTerakhir')
                ->orderByDesc('id')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return $this->form(null);
    }

    public function store(SaveKontrakmaterialRequest $request): RedirectResponse
    {
        Kontrakmaterial::query()->create($request->contractData());

        return redirect()->route('kontrakmaterials.index')->with('status', 'Kontrak Material berhasil ditambahkan.');
    }

    public function edit(Kontrakmaterial $kontrakmaterial): View
    {
        $kontrakmaterial->load('transaksiTerakhir');

        return $this->form($kontrakmaterial);
    }

    public function update(SaveKontrakmaterialRequest $request, Kontrakmaterial $kontrakmaterial): RedirectResponse
    {
        $kontrakmaterial->update($request->contractData());

        return redirect()->route('kontrakmaterials.index')->with('status', 'Kontrak Material berhasil diperbarui.');
    }

    public function destroy(Kontrakmaterial $kontrakmaterial): RedirectResponse
    {
        $kontrakmaterial->delete();

        return redirect()->route('kontrakmaterials.index')->with('status', 'Kontrak Material berhasil dihapus.');
    }

    private function form(?Kontrakmaterial $kontrakmaterial): View
    {
        $materials = Stokmaterial::query()
            ->with('satuan:id,nama_satuan')
            ->orderBy('nama_material')
            ->orderBy('id')
            ->get(['id', 'nama_material', 'id_satuan']);

        return view('kontrakmaterials.form', [
            'kontrakmaterial' => $kontrakmaterial,
            'stokmaterials' => $materials->pluck('nama_material', 'id'),
            'satuanByMaterial' => $materials->pluck('satuan.nama_satuan', 'id'),
            'pelaksanas' => Pelaksana::query()
                ->orderBy('nama_pelaksana')
                ->orderBy('id')
                ->pluck('nama_pelaksana', 'id'),
        ]);
    }
}
