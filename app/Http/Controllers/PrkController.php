<?php

namespace App\Http\Controllers;

use App\Http\Requests\SavePrkRequest;
use App\Models\Prk;
use App\Models\Program;
use App\Models\Uid;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PrkController extends Controller
{
    public function index(): View
    {
        return view('prks.index', [
            'prks' => Prk::query()
                ->with(['program:id,nama_program', 'unitInduk:id,nama_unit_induk', 'unit:id,nama_unit'])
                ->withSum(Prk::TOTALS, 'jumlah_harga')
                ->orderBy('nama_prk')
                ->orderBy('id')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return $this->form(null);
    }

    public function store(SavePrkRequest $request): RedirectResponse
    {
        Prk::query()->create($request->validated());

        return redirect()->route('prks.index')->with('status', 'PRK berhasil ditambahkan.');
    }

    public function edit(Prk $prk): View
    {
        $prk->loadSum(Prk::TOTALS, 'jumlah_harga');

        return $this->form($prk);
    }

    public function update(SavePrkRequest $request, Prk $prk): RedirectResponse
    {
        $prk->update($request->validated());

        return redirect()->route('prks.index')->with('status', 'PRK berhasil diperbarui.');
    }

    public function destroy(Prk $prk): RedirectResponse
    {
        $prk->delete();

        return redirect()->route('prks.index')->with('status', 'PRK berhasil dihapus.');
    }

    private function form(?Prk $prk): View
    {
        return view('prks.form', [
            'prk' => $prk,
            'uids' => Uid::query()->orderBy('nama_unit_induk')->get(['id', 'kode_unit_induk', 'nama_unit_induk']),
            'units' => Unit::query()->orderBy('nama_unit')->get(['id', 'id_unit_induk', 'kode_unit', 'nama_unit']),
            'programs' => Program::query()
                ->orderBy('nama_program')
                ->orderBy('id')
                ->get(['id', 'nama_program']),
        ]);
    }
}
