<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveItemRequest;
use App\Models\Item;
use App\Models\Jenis;
use App\Models\Jenispekerjaan;
use App\Models\Jenispengadaan;
use App\Models\Khs;
use App\Models\Satuan;
use App\Models\Subjenispekerjaan;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(): View
    {
        return view('items.index', [
            'items' => Item::query()
                ->with([
                    'jenis:id,nama_jenis',
                    'satuan:id,nama_satuan',
                    'jenisPekerjaan:id,id_kategori,jenis_pekerjaan',
                    'jenisPekerjaan.kategori:id,kategori',
                    'subJenisPekerjaan:id,subjenis_pekerjaan',
                    'jenisPengadaan:id,jenis_pengadaan',
                    'unit:id,id_unit_induk,nama_unit',
                    'unit.unitInduk:id,nama_unit_induk',
                    'khs:id,nama_khs',
                ])
                ->latest('id')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return $this->form(null);
    }

    public function store(SaveItemRequest $request): RedirectResponse
    {
        Item::query()->create($request->validated());

        return redirect()->route('items.index')->with('status', 'Item berhasil ditambahkan.');
    }

    public function edit(Item $item): View
    {
        return $this->form($item);
    }

    public function update(SaveItemRequest $request, Item $item): RedirectResponse
    {
        $item->update($request->validated());

        return redirect()->route('items.index')->with('status', 'Item berhasil diperbarui.');
    }

    public function destroy(Item $item): RedirectResponse
    {
        $item->delete();

        return redirect()->route('items.index')->with('status', 'Item berhasil dihapus.');
    }

    private function form(?Item $item): View
    {
        return view('items.form', [
            'item' => $item,
            'pilihanRelasi' => [
                'id_jenis' => ['label' => 'Jenis', 'options' => Jenis::query()->orderBy('nama_jenis')->pluck('nama_jenis', 'id')],
                'id_satuan' => ['label' => 'Satuan', 'options' => Satuan::query()->orderBy('nama_satuan')->pluck('nama_satuan', 'id')],
                'id_jenis_pekerjaan' => [
                    'label' => 'Jenis Pekerjaan',
                    'options' => Jenispekerjaan::query()->with('kategori:id,kategori')->orderBy('jenis_pekerjaan')
                        ->get(['id', 'id_kategori', 'jenis_pekerjaan'])
                        ->mapWithKeys(fn (Jenispekerjaan $jenisPekerjaan): array => [
                            $jenisPekerjaan->id => $jenisPekerjaan->jenis_pekerjaan.' ('.$jenisPekerjaan->kategori->kategori.')',
                        ]),
                ],
                'id_sub_jenis_pekerjaan' => [
                    'label' => 'Subjenis Pekerjaan',
                    'options' => Subjenispekerjaan::query()->with('jenisPekerjaan:id,jenis_pekerjaan')
                        ->orderBy('subjenis_pekerjaan')->get(['id', 'id_jenis_pekerjaan', 'subjenis_pekerjaan'])
                        ->mapWithKeys(fn (Subjenispekerjaan $subjenis): array => [
                            $subjenis->id => $subjenis->subjenis_pekerjaan.' ('.$subjenis->jenisPekerjaan->jenis_pekerjaan.')',
                        ]),
                ],
                'id_jenis_pengadaan' => ['label' => 'Jenis Pengadaan', 'options' => Jenispengadaan::query()->orderBy('jenis_pengadaan')->pluck('jenis_pengadaan', 'id')],
                'id_unit' => [
                    'label' => 'Unit',
                    'options' => Unit::query()->with('unitInduk:id,nama_unit_induk')->orderBy('nama_unit')
                        ->get(['id', 'id_unit_induk', 'nama_unit'])
                        ->mapWithKeys(fn (Unit $unit): array => [
                            $unit->id => $unit->nama_unit.' ('.$unit->unitInduk->nama_unit_induk.')',
                        ]),
                ],
                'id_khs' => ['label' => 'KHS', 'options' => Khs::query()->orderBy('nama_khs')->pluck('nama_khs', 'id')],
            ],
        ]);
    }
}
