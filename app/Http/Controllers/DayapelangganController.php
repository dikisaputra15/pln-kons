<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveDayapelangganRequest;
use App\Models\Daya;
use App\Models\Dayapelanggan;
use App\Models\Listrab;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DayapelangganController extends Controller
{
    public function index(): View
    {
        return view('dayapelanggans.index', [
            'dayapelanggans' => Dayapelanggan::query()
                ->with('listRab:id,id_pelanggan,nama_pelanggan')
                ->orderByDesc('id')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return $this->form(null);
    }

    public function store(SaveDayapelangganRequest $request): RedirectResponse
    {
        Dayapelanggan::query()->create($request->customerData());

        return redirect()->route('dayapelanggans.index')->with('status', 'Daya pelanggan berhasil ditambahkan.');
    }

    public function edit(Dayapelanggan $dayapelanggan): View
    {
        return $this->form($dayapelanggan);
    }

    public function update(SaveDayapelangganRequest $request, Dayapelanggan $dayapelanggan): RedirectResponse
    {
        $dayapelanggan->update($request->customerData());

        return redirect()->route('dayapelanggans.index')->with('status', 'Daya pelanggan berhasil diperbarui.');
    }

    public function destroy(Dayapelanggan $dayapelanggan): RedirectResponse
    {
        $dayapelanggan->delete();

        return redirect()->route('dayapelanggans.index')->with('status', 'Daya pelanggan berhasil dihapus.');
    }

    private function form(?Dayapelanggan $dayapelanggan): View
    {
        $dayas = Daya::query()->with('tarif:id,nama_tarif')->orderBy('daya')
            ->get(['id_tarif', 'daya'])->groupBy('tarif.nama_tarif')->sortKeys();

        return view('dayapelanggans.form', [
            'dayapelanggan' => $dayapelanggan,
            'listrabs' => Listrab::query()->orderBy('id_pelanggan')->orderBy('id')
                ->get(['id', 'id_pelanggan', 'nama_pelanggan', 'no_wo']),
            'dayas' => $dayas,
        ]);
    }
}
