<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveKontrakRequest;
use App\Models\Khs;
use App\Models\Kontrak;
use App\Models\Prk;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KontrakController extends Controller
{
    public function index(): View
    {
        return view('kontraks.index', [
            'kontraks' => Kontrak::query()
                ->with(['khs:id,id_pelaksana,nama_khs,no_kontrak', 'khs.pelaksana:id,nama_pelaksana', 'program:id,nama_program', 'prk:id,nama_prk'])
                ->withSum('rincianKontrak as total_kontrak', 'jumlah_harga')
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
        $kontrak->loadSum('rincianKontrak as total_kontrak', 'jumlah_harga');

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
            'programs' => Program::query()->orderBy('nama_program')->get(['id', 'nama_program']),
            'prks' => Prk::query()->orderBy('nama_prk')->get(['id', 'id_program', 'nama_prk']),
            'daftarKhs' => Khs::query()
                ->with('pelaksana:id,nama_pelaksana')
                ->orderBy('nama_khs')
                ->orderBy('id')
                ->get(['id', 'id_pelaksana', 'nama_khs', 'no_kontrak']),
        ]);
    }
}
