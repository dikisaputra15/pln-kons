<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveKontrakRequest;
use App\Models\Khs;
use App\Models\Kontrak;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KontrakController extends Controller
{
    public function index(): View
    {
        return view('kontraks.index', [
            'kontraks' => Kontrak::query()
                ->with(['khs:id,id_pelaksana,nama_khs', 'khs.pelaksana:id,nama_pelaksana'])
                ->orderBy('uraian_kontrak')
                ->orderBy('id')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return $this->form(null);
    }

    public function store(SaveKontrakRequest $request): RedirectResponse
    {
        Kontrak::query()->create($request->validated());

        return redirect()->route('kontraks.index')->with('status', 'Kontrak berhasil ditambahkan.');
    }

    public function edit(Kontrak $kontrak): View
    {
        return $this->form($kontrak);
    }

    public function update(SaveKontrakRequest $request, Kontrak $kontrak): RedirectResponse
    {
        $kontrak->update($request->validated());

        return redirect()->route('kontraks.index')->with('status', 'Kontrak berhasil diperbarui.');
    }

    public function destroy(Kontrak $kontrak): RedirectResponse
    {
        $kontrak->delete();

        return redirect()->route('kontraks.index')->with('status', 'Kontrak berhasil dihapus.');
    }

    private function form(?Kontrak $kontrak): View
    {
        return view('kontraks.form', [
            'kontrak' => $kontrak,
            'jenisKontrak' => Kontrak::JENIS_KONTRAK,
            'daftarKhs' => Khs::query()
                ->orderBy('nama_khs')
                ->orderBy('id')
                ->get(['id', 'nama_khs']),
        ]);
    }
}
