<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveKhsRequest;
use App\Models\Khs;
use App\Models\Pelaksana;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KhsController extends Controller
{
    public function index(): View
    {
        return view('khs.index', [
            'daftarKhs' => Khs::query()
                ->with(['pelaksana:id,nama_pelaksana', 'kontrakDenganNilai'])
                ->orderBy('nama_khs')
                ->orderBy('id')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return $this->form(null);
    }

    public function store(SaveKhsRequest $request): RedirectResponse
    {
        Khs::query()->create($request->validated());

        return redirect()->route('khs.index')->with('status', 'KHS berhasil ditambahkan.');
    }

    public function edit(Khs $khs): View
    {
        return $this->form($khs->load('kontrakDenganNilai'));
    }

    public function update(SaveKhsRequest $request, Khs $khs): RedirectResponse
    {
        $khs->update($request->validated());

        return redirect()->route('khs.index')->with('status', 'KHS berhasil diperbarui.');
    }

    public function destroy(Khs $khs): RedirectResponse
    {
        $khs->delete();

        return redirect()->route('khs.index')->with('status', 'KHS berhasil dihapus.');
    }

    private function form(?Khs $khs): View
    {
        return view('khs.form', [
            'khs' => $khs,
            'pelaksanas' => Pelaksana::query()
                ->orderBy('nama_pelaksana')
                ->orderBy('id')
                ->get(['id', 'nama_pelaksana']),
        ]);
    }
}
