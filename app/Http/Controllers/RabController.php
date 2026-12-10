<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveRabRequest;
use App\Models\Item;
use App\Models\Kontrak;
use App\Models\Listrab;
use App\Models\Prk;
use App\Models\Rab;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RabController extends Controller
{
    public function index(): View
    {
        return view('rabs.index', [
            'rabs' => Rab::query()->with(['listRab', 'item', 'prk.program', 'kontrak'])->latest('id')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Rab);
    }

    public function store(SaveRabRequest $request): RedirectResponse
    {
        Rab::query()->create($request->validated());

        return redirect()->route('rabs.index')->with('status', 'RAB berhasil ditambahkan.');
    }

    public function show(Rab $rab): View
    {
        return view('rabs.show', [
            'rab' => $rab->load([
                'listRab',
                'item.jenis',
                'item.satuan',
                'item.jenisPekerjaan.kategori',
                'item.subJenisPekerjaan',
                'item.jenisPengadaan',
                'item.unit.unitInduk',
                'item.khs',
                'prk.program',
                'kontrak',
            ]),
        ]);
    }

    public function edit(Rab $rab): View
    {
        return $this->form($rab);
    }

    public function update(SaveRabRequest $request, Rab $rab): RedirectResponse
    {
        $rab->update($request->validated());

        return redirect()->route('rabs.index')->with('status', 'RAB berhasil diperbarui.');
    }

    public function destroy(Rab $rab): RedirectResponse
    {
        $rab->delete();

        return redirect()->route('rabs.index')->with('status', 'RAB berhasil dihapus.');
    }

    private function form(Rab $rab): View
    {
        return view('rabs.form', [
            'rab' => $rab,
            'listRabs' => Listrab::query()->orderBy('nama_pelanggan')->orderBy('id')->get(['id', 'nama_pelanggan', 'id_wo']),
            'items' => Item::query()->orderBy('uraian_item')->orderBy('id')->pluck('uraian_item', 'id')
                ->map(fn (?string $description, int $id): string => filled($description) ? $description : "Item #{$id} (uraian kosong)"),
            'prks' => Prk::query()->with('program:id,nama_program')->orderBy('nama_prk')->orderBy('id')
                ->get(['id', 'nama_prk', 'id_program']),
            'kontraks' => Kontrak::query()->orderBy('uraian_kontrak')->orderBy('id')->pluck('uraian_kontrak', 'id'),
        ]);
    }
}
