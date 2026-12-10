<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveListtemplateRequest;
use App\Models\Kategori;
use App\Models\Listtemplate;
use App\Models\Satuan;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ListtemplateController extends Controller
{
    public function index(): View
    {
        return view('listtemplates.index', [
            'listtemplates' => Listtemplate::query()
                ->with(['kategori:id,kategori', 'satuan:id,nama_satuan'])
                ->orderBy('uraian_template')
                ->orderBy('id')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return $this->form(null);
    }

    public function store(SaveListtemplateRequest $request): RedirectResponse
    {
        Listtemplate::query()->create($request->validated());

        return redirect()->route('listtemplates.index')->with('status', 'List Template berhasil ditambahkan.');
    }

    public function edit(Listtemplate $listtemplate): View
    {
        return $this->form($listtemplate);
    }

    public function update(SaveListtemplateRequest $request, Listtemplate $listtemplate): RedirectResponse
    {
        $listtemplate->update($request->validated());

        return redirect()->route('listtemplates.index')->with('status', 'List Template berhasil diperbarui.');
    }

    public function destroy(Listtemplate $listtemplate): RedirectResponse
    {
        $listtemplate->delete();

        return redirect()->route('listtemplates.index')->with('status', 'List Template berhasil dihapus.');
    }

    private function form(?Listtemplate $listtemplate): View
    {
        return view('listtemplates.form', [
            'listtemplate' => $listtemplate,
            'kategoris' => Kategori::query()->orderBy('kategori')->orderBy('id')->get(['id', 'kategori']),
            'satuans' => Satuan::query()->orderBy('nama_satuan')->orderBy('id')->get(['id', 'nama_satuan']),
        ]);
    }
}
