<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveDayapelangganRequest;
use App\Models\Dayapelanggan;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DayapelangganController extends Controller
{
    public function index(): View
    {
        return view('dayapelanggans.index', [
            'dayapelanggans' => Dayapelanggan::query()->orderByDesc('id')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('dayapelanggans.form', ['dayapelanggan' => null]);
    }

    public function store(SaveDayapelangganRequest $request): RedirectResponse
    {
        Dayapelanggan::query()->create($request->validated());

        return redirect()->route('dayapelanggans.index')->with('status', 'Daya pelanggan berhasil ditambahkan.');
    }

    public function edit(Dayapelanggan $dayapelanggan): View
    {
        return view('dayapelanggans.form', ['dayapelanggan' => $dayapelanggan]);
    }

    public function update(SaveDayapelangganRequest $request, Dayapelanggan $dayapelanggan): RedirectResponse
    {
        $dayapelanggan->update($request->validated());

        return redirect()->route('dayapelanggans.index')->with('status', 'Daya pelanggan berhasil diperbarui.');
    }

    public function destroy(Dayapelanggan $dayapelanggan): RedirectResponse
    {
        $dayapelanggan->delete();

        return redirect()->route('dayapelanggans.index')->with('status', 'Daya pelanggan berhasil dihapus.');
    }
}
