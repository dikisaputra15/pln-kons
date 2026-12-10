<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveListrabRequest;
use App\Models\Khs;
use App\Models\Kontrak;
use App\Models\Listrab;
use App\Models\Penyulang;
use App\Models\Program;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class ListrabController extends Controller
{
    private const RELATIONS = ['unit.unitInduk', 'kontrak', 'khs', 'program', 'penyulang.trafogi.gi'];

    public function index(): View
    {
        return view('listrabs.index', [
            'listrabs' => Listrab::query()->with(self::RELATIONS)->latest('id')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Listrab);
    }

    public function store(SaveListrabRequest $request): RedirectResponse
    {
        $this->save($request, new Listrab);

        return redirect()->route('listrabs.index')->with('status', 'List RAB berhasil ditambahkan.');
    }

    public function show(Listrab $listrab): View
    {
        return view('listrabs.show', ['listrab' => $listrab->load(self::RELATIONS)]);
    }

    public function edit(Listrab $listrab): View
    {
        return $this->form($listrab);
    }

    public function update(SaveListrabRequest $request, Listrab $listrab): RedirectResponse
    {
        $this->save($request, $listrab);

        return redirect()->route('listrabs.index')->with('status', 'List RAB berhasil diperbarui.');
    }

    public function destroy(Listrab $listrab): RedirectResponse
    {
        $paths = DB::transaction(function () use ($listrab): array {
            $record = Listrab::query()->lockForUpdate()->findOrFail($listrab->getKey());

            $record->delete();

            return $record->only(Listrab::PDF_FIELDS);
        });

        $this->deletePdfs($paths);

        return redirect()->route('listrabs.index')->with('status', 'List RAB berhasil dihapus.');
    }

    public function download(Listrab $listrab, string $field): StreamedResponse
    {
        abort_unless(in_array($field, Listrab::PDF_FIELDS, true), 404);

        $path = $listrab->getAttribute($field);
        $disk = Storage::disk('local');

        abort_unless(Listrab::isManagedPdf($path) && $disk->exists($path), 404);

        return $disk->download($path, $field.'.pdf', ['Content-Type' => 'application/pdf']);
    }

    private function form(Listrab $listrab): View
    {
        return view('listrabs.form', [
            'listrab' => $listrab,
            'units' => Unit::query()->with('unitInduk')->orderBy('nama_unit')->get(),
            'kontraks' => Kontrak::query()->orderBy('uraian_kontrak')->pluck('uraian_kontrak', 'id'),
            'khsOptions' => Khs::query()->orderBy('nama_khs')->pluck('nama_khs', 'id'),
            'programs' => Program::query()->orderBy('nama_program')->pluck('nama_program', 'id'),
            'penyulangs' => Penyulang::query()->with('trafogi.gi')->orderBy('nama_penyulang')->get(),
        ]);
    }

    private function save(SaveListrabRequest $request, Listrab $listrab): void
    {
        $data = $request->safe()->except(Listrab::PDF_FIELDS);
        $newPaths = [];

        try {
            foreach (Listrab::PDF_FIELDS as $field) {
                if ($request->hasFile($field)) {
                    $path = $request->file($field)->store('listrabs', 'local');

                    if ($path === false) {
                        throw new RuntimeException('Gagal menyimpan PDF List RAB.');
                    }

                    $newPaths[$field] = $path;
                }
            }

            $previousPaths = DB::transaction(function () use ($listrab, $data, $newPaths): array {
                $record = $listrab->exists
                    ? Listrab::query()->lockForUpdate()->findOrFail($listrab->getKey())
                    : $listrab;

                $previousPaths = $record->only(array_keys($newPaths));
                $record->fill([...$data, ...$newPaths])->save();

                return $previousPaths;
            });
        } catch (Throwable $exception) {
            $this->deletePdfs($newPaths);

            throw $exception;
        }

        $this->deletePdfs($previousPaths);
    }

    /** @param array<string, string|null> $paths */
    private function deletePdfs(array $paths): void
    {
        foreach ($paths as $path) {
            if (Listrab::isManagedPdf($path) && ! Storage::disk('local')->delete($path)) {
                report(new RuntimeException('Gagal menghapus PDF List RAB.'));
            }
        }
    }
}
