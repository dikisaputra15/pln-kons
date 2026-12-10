<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveKontrakmaterialRequest;
use App\Models\Kontrakmaterial;
use App\Models\Pelaksana;
use App\Models\Satuan;
use App\Models\Stokmaterial;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KontrakmaterialController extends Controller
{
    public function index(): View
    {
        return view('kontrakmaterials.index', [
            'kontrakmaterials' => Kontrakmaterial::query()
                ->with(['stokMaterial:id,nama_material', 'pelaksana:id,nama_pelaksana', 'satuan:id,nama_satuan'])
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
        Kontrakmaterial::query()->create($request->validated());

        return redirect()->route('kontrakmaterials.index')->with('status', 'Kontrak Material berhasil ditambahkan.');
    }

    public function edit(Kontrakmaterial $kontrakmaterial): View
    {
        return $this->form($kontrakmaterial);
    }

    public function update(SaveKontrakmaterialRequest $request, Kontrakmaterial $kontrakmaterial): RedirectResponse
    {
        $kontrakmaterial->update($request->validated());

        return redirect()->route('kontrakmaterials.index')->with('status', 'Kontrak Material berhasil diperbarui.');
    }

    public function destroy(Kontrakmaterial $kontrakmaterial): RedirectResponse
    {
        $kontrakmaterial->delete();

        return redirect()->route('kontrakmaterials.index')->with('status', 'Kontrak Material berhasil dihapus.');
    }

    private function form(?Kontrakmaterial $kontrakmaterial): View
    {
        return view('kontrakmaterials.form', [
            'kontrakmaterial' => $kontrakmaterial,
            'stokmaterials' => Stokmaterial::query()
                ->orderBy('nama_material')
                ->orderBy('id')
                ->pluck('nama_material', 'id'),
            'pelaksanas' => Pelaksana::query()
                ->orderBy('nama_pelaksana')
                ->orderBy('id')
                ->pluck('nama_pelaksana', 'id'),
            'satuans' => Satuan::query()
                ->orderBy('nama_satuan')
                ->orderBy('id')
                ->pluck('nama_satuan', 'id'),
        ]);
    }
}
