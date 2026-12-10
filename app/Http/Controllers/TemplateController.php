<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveTemplateRequest;
use App\Models\Item;
use App\Models\Listtemplate;
use App\Models\Template;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TemplateController extends Controller
{
    public function index(): View
    {
        return view('templates.index', [
            'templates' => Template::query()
                ->with([
                    'listTemplate:id,id_satuan,uraian_template',
                    'listTemplate.satuan:id,nama_satuan',
                    'item',
                    'item.jenis:id,nama_jenis',
                    'item.satuan:id,nama_satuan',
                    'item.jenisPekerjaan:id,id_kategori,jenis_pekerjaan',
                    'item.jenisPekerjaan.kategori:id,kategori',
                    'item.subJenisPekerjaan:id,subjenis_pekerjaan',
                    'item.jenisPengadaan:id,jenis_pengadaan',
                    'item.unit:id,id_unit_induk,nama_unit',
                    'item.unit.unitInduk:id,nama_unit_induk',
                ])
                ->latest('id')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return $this->form(null);
    }

    public function store(SaveTemplateRequest $request): RedirectResponse
    {
        Template::query()->create($request->validated());

        return redirect()->route('templates.index')->with('status', 'Template berhasil ditambahkan.');
    }

    public function edit(Template $template): View
    {
        return $this->form($template);
    }

    public function update(SaveTemplateRequest $request, Template $template): RedirectResponse
    {
        $template->update($request->validated());

        return redirect()->route('templates.index')->with('status', 'Template berhasil diperbarui.');
    }

    public function destroy(Template $template): RedirectResponse
    {
        $template->delete();

        return redirect()->route('templates.index')->with('status', 'Template berhasil dihapus.');
    }

    private function form(?Template $template): View
    {
        return view('templates.form', [
            'template' => $template,
            'listtemplates' => Listtemplate::query()->with('satuan:id,nama_satuan')
                ->orderBy('uraian_template')->orderBy('id')->get(['id', 'id_satuan', 'uraian_template']),
            'items' => Item::query()->with(['subJenisPekerjaan:id,subjenis_pekerjaan', 'unit:id,nama_unit'])
                ->orderBy('uraian_item')->orderBy('id')->get(['id', 'uraian_item', 'id_sub_jenis_pekerjaan', 'id_unit']),
        ]);
    }
}
