<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveJenisRequest;
use App\Models\Jenis;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class JenisController extends Controller
{
    public function index(): View
    {
        return view('jenis.index', [
            'daftarJenis' => Jenis::query()
                ->orderBy('nama_jenis')
                ->orderBy('id')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('jenis.form', ['jenis' => null]);
    }

    public function store(SaveJenisRequest $request): RedirectResponse
    {
        Jenis::query()->create($request->validated());

        return redirect()->route('jenis.index')->with('status', 'Jenis berhasil ditambahkan.');
    }

    public function edit(Jenis $jenis): View
    {
        return view('jenis.form', ['jenis' => $jenis]);
    }

    public function update(SaveJenisRequest $request, Jenis $jenis): RedirectResponse
    {
        $jenis->update($request->validated());

        return redirect()->route('jenis.index')->with('status', 'Jenis berhasil diperbarui.');
    }

    public function destroy(Jenis $jenis): RedirectResponse
    {
        $jenis->delete();

        return redirect()->route('jenis.index')->with('status', 'Jenis berhasil dihapus.');
    }
}
