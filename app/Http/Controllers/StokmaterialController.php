<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveStokmaterialRequest;
use App\Models\Item;
use App\Models\Satuan;
use App\Models\Stokmaterial;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StokmaterialController extends Controller
{
    public function index(): View
    {
        return view('stokmaterials.index', [
            'stokmaterials' => Stokmaterial::query()
                ->with('satuan:id,nama_satuan')
                ->orderBy('nama_material')
                ->orderBy('id')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return $this->form(null);
    }

    public function store(SaveStokmaterialRequest $request): RedirectResponse
    {
        Stokmaterial::query()->create($request->validated());

        return redirect()->route('stokmaterials.index')->with('status', 'Stok Material berhasil ditambahkan.');
    }

    public function edit(Stokmaterial $stokmaterial): View
    {
        return $this->form($stokmaterial);
    }

    public function update(SaveStokmaterialRequest $request, Stokmaterial $stokmaterial): RedirectResponse
    {
        $stokmaterial->update($request->validated());

        return redirect()->route('stokmaterials.index')->with('status', 'Stok Material berhasil diperbarui.');
    }

    public function destroy(Stokmaterial $stokmaterial): RedirectResponse
    {
        $stokmaterial->delete();

        return redirect()->route('stokmaterials.index')->with('status', 'Stok Material berhasil dihapus.');
    }

    private function form(?Stokmaterial $stokmaterial): View
    {
        return view('stokmaterials.form', [
            'stokmaterial' => $stokmaterial,
            'materialNames' => Item::materialItems()->distinct()->orderBy('uraian_item')->pluck('uraian_item'),
            'satuans' => Satuan::query()
                ->orderBy('nama_satuan')
                ->orderBy('id')
                ->get(['id', 'nama_satuan']),
        ]);
    }
}
