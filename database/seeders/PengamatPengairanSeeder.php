<?php

namespace Database\Seeders;

use App\Models\Kecamatan;
use App\Models\PengamatPengairan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;

class PengamatPengairanSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/Data_Pengamat_Lombok_Sumbawa_CPCL.xlsx');
        if (! is_file($path)) {
            $this->command?->warn("File sumber tidak ditemukan: {$path}");

            return;
        }

        $sheet = IOFactory::load($path)->getSheetByName('PENGAMAT PENGAIRAN 2025');
        if ($sheet === null) {
            $this->command?->warn('Sheet PENGAMAT PENGAIRAN 2025 tidak ditemukan.');

            return;
        }

        $kecamatanNames = Kecamatan::query()
            ->get(['kabupaten', 'nama_kecamatan'])
            ->mapWithKeys(static fn (Kecamatan $item): array => [
                mb_strtolower(trim($item->nama_kecamatan), 'UTF-8') => $item,
            ]);

        $rows = [];
        $mappedCount = 0;
        $unmappedCount = 0;

        foreach ($sheet->toArray(null, true, true, true) as $rowNumber => $row) {
            if ($rowNumber === 1) {
                continue;
            }

            $namaWilayah = trim((string) ($row['B'] ?? ''));
            $namaPengamat = trim((string) ($row['C'] ?? ''));
            if ($namaPengamat === '') {
                continue;
            }

            $noHp = $this->normalizePhone((string) ($row['D'] ?? ''));
            if ($noHp !== null && ! preg_match('/^08\d{7,12}$/', $noHp)) {
                $this->command?->warn("Nomor HP tidak wajar untuk {$namaPengamat}: {$noHp}");
            }

            $daerahIrigasi = collect([$row['G'] ?? null, $row['H'] ?? null, $row['I'] ?? null])
                ->map(static fn ($value): string => trim((string) $value))
                ->filter()
                ->unique()
                ->implode(', ');

            $pengamat = PengamatPengairan::query()->updateOrCreate(
                ['nama_wilayah' => $namaWilayah, 'nama_pengamat' => $namaPengamat],
                [
                    'no_hp' => $noHp,
                    'daerah_irigasi' => $daerahIrigasi !== '' ? $daerahIrigasi : null,
                    'aktif' => true,
                ],
            );

            $kecamatan = $kecamatanNames->get(mb_strtolower($namaWilayah, 'UTF-8'));
            if ($kecamatan instanceof Kecamatan) {
                $pengamat->kecamatans()->updateOrCreate([
                    'kecamatan' => $kecamatan->nama_kecamatan,
                    'kabupaten' => $kecamatan->kabupaten,
                ]);
                $mappedCount++;
                $status = 'otomatis';
                $kecamatanHasil = $kecamatan->nama_kecamatan;
            } else {
                $unmappedCount++;
                $status = 'belum';
                $kecamatanHasil = '';
            }

            $rows[] = [$namaWilayah, $namaPengamat, $kecamatanHasil, $status];
        }

        $csvRows = array_merge([['nama wilayah', 'nama pengamat', 'kecamatan hasil usulan', 'status']], $rows);
        $csv = implode("\n", array_map(
            static fn (array $row): string => implode(',', array_map(
                static fn (string $value): string => '"'.str_replace('"', '""', $value).'"',
                $row,
            )),
            $csvRows,
        ));
        Storage::disk('local')->put('laporan-pemetaan-pengamat.csv', $csv);

        $this->command?->info("Pemetaan pengamat: {$mappedCount} terpetakan, {$unmappedCount} belum terpetakan.");
    }

    private function normalizePhone(string $value): ?string
    {
        $digits = preg_replace('/[^0-9]/', '', trim($value));
        if ($digits === null || $digits === '') {
            return null;
        }
        if (str_starts_with($digits, '62')) {
            $digits = '0'.substr($digits, 2);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '0'.$digits;
        }

        return $digits;
    }
}
