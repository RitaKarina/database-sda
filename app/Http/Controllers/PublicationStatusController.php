<?php

namespace App\Http\Controllers;

use App\Models\Bendungan;
use App\Models\DaerahIrigasi;
use App\Models\Embung;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PublicationStatusController extends Controller
{
    public function update(Request $request, string $module, int $record): RedirectResponse
    {
        $modules = [
            'daerah-irigasi' => [DaerahIrigasi::class, 'daerah-irigasi.index', 'Daerah Irigasi'],
            'embung' => [Embung::class, 'embung.index', 'Embung'],
            'bendungan' => [Bendungan::class, 'bendungan.index', 'Bendungan'],
        ];

        abort_unless(isset($modules[$module]), 404);

        [$modelClass, $indexRoute, $label] = $modules[$module];
        $validated = $request->validate([
            'status_publikasi' => ['required', Rule::in(['draft', 'publik'])],
        ]);

        $item = $modelClass::query()->findOrFail($record);
        $item->update($validated);

        $message = $validated['status_publikasi'] === 'publik'
            ? "{$label} berhasil dipublikasikan."
            : "{$label} berhasil disembunyikan.";

        return redirect()->route($indexRoute)->with('success', $message);
    }
}
