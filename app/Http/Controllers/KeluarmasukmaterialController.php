<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveKeluarmasukmaterialRequest;
use App\Models\Keluarmasukmaterial;
use App\Models\Kontrakmaterial;
use App\Models\Listrab;
use App\Models\Satuan;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KeluarmasukmaterialController extends Controller
{
    public function index(): View
    {
        return view('keluarmasukmaterials.index', [
            'keluarmasukmaterials' => Keluarmasukmaterial::query()
                ->with(['kontrakMaterial:id,id_material', 'kontrakMaterial.stokMaterial:id,nama_material', 'listRab:id,no_wo', 'satuan:id,nama_satuan'])
                ->orderByDesc('tgl_keluar_masuk')
                ->orderByDesc('id')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return $this->form(null);
    }

    public function store(SaveKeluarmasukmaterialRequest $request): RedirectResponse
    {
        Keluarmasukmaterial::query()->create($request->validated());

        return redirect()->route('keluarmasukmaterials.index')->with('status', 'Keluar Masuk Material berhasil ditambahkan.');
    }

    public function edit(Keluarmasukmaterial $keluarmasukmaterial): View
    {
        return $this->form($keluarmasukmaterial);
    }

    public function update(SaveKeluarmasukmaterialRequest $request, Keluarmasukmaterial $keluarmasukmaterial): RedirectResponse
    {
        $keluarmasukmaterial->update($request->validated());

        return redirect()->route('keluarmasukmaterials.index')->with('status', 'Keluar Masuk Material berhasil diperbarui.');
    }

    public function destroy(Keluarmasukmaterial $keluarmasukmaterial): RedirectResponse
    {
        $keluarmasukmaterial->delete();

        return redirect()->route('keluarmasukmaterials.index')->with('status', 'Keluar Masuk Material berhasil dihapus.');
    }

    private function form(?Keluarmasukmaterial $keluarmasukmaterial): View
    {
        return view('keluarmasukmaterials.form', [
            'keluarmasukmaterial' => $keluarmasukmaterial,
            'kontrakmaterials' => Kontrakmaterial::query()
                ->with('stokMaterial:id,nama_material')
                ->orderBy('id')
                ->get(['id', 'id_material'])
                ->mapWithKeys(fn (Kontrakmaterial $kontrakmaterial): array => [
                    $kontrakmaterial->id => $kontrakmaterial->stokMaterial->nama_material.' (#'.$kontrakmaterial->id.')',
                ]),
            'listrabs' => Listrab::query()
                ->orderBy('no_wo')
                ->orderBy('id')
                ->get(['id', 'no_wo', 'nama_pelanggan'])
                ->mapWithKeys(fn (Listrab $listrab): array => [
                    $listrab->id => $listrab->no_wo.' — '.$listrab->nama_pelanggan,
                ]),
            'jenisOptions' => Keluarmasukmaterial::JENIS_OPTIONS,
            'keluarMasukOptions' => Keluarmasukmaterial::KELUAR_MASUK_OPTIONS,
            'satuans' => Satuan::query()
                ->orderBy('nama_satuan')
                ->orderBy('id')
                ->pluck('nama_satuan', 'id'),
        ]);
    }
}
