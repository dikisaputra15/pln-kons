<?php

namespace App\Http\Controllers;

use App\Http\Requests\SavePelaksanaRequest;
use App\Models\Pelaksana;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PelaksanaController extends Controller
{
    public function index(): View
    {
        return view('pelaksanas.index', [
            'pelaksanas' => Pelaksana::query()->orderBy('nama_pelaksana')->orderBy('id')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('pelaksanas.form', ['pelaksana' => null]);
    }

    public function store(SavePelaksanaRequest $request): RedirectResponse
    {
        Pelaksana::query()->create($request->validated());

        return redirect()->route('pelaksanas.index')->with('status', 'Pelaksana berhasil ditambahkan.');
    }

    public function edit(Pelaksana $pelaksana): View
    {
        return view('pelaksanas.form', ['pelaksana' => $pelaksana]);
    }

    public function update(SavePelaksanaRequest $request, Pelaksana $pelaksana): RedirectResponse
    {
        $pelaksana->update($request->validated());

        return redirect()->route('pelaksanas.index')->with('status', 'Pelaksana berhasil diperbarui.');
    }

    public function destroy(Pelaksana $pelaksana): RedirectResponse
    {
        $pelaksana->delete();

        return redirect()->route('pelaksanas.index')->with('status', 'Pelaksana berhasil dihapus.');
    }
}
