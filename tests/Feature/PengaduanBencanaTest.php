<?php

namespace Tests\Feature;

use App\Models\Kecamatan;
use App\Models\PengaduanBencana;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PengaduanBencanaTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_user_can_submit_an_aduan_with_multiple_photos(): void
    {
        Storage::fake('public');

        $this->get(route('public.home'))
            ->assertOk()
            ->assertSee(route('pengaduan-bencana.create'))
            ->assertSee('Pengaduan Bencana');
        $formResponse = $this->get(route('pengaduan-bencana.create'))
            ->assertOk()
            ->assertSee('id="waktu_pengaduan"', false)
            ->assertSee('readonly', false)
            ->assertDontSee('name="waktu_pengaduan"', false)
            ->assertSee('Foto Bukti Bencana')
            ->assertSee('Wajib unggah minimal 1 foto. Format JPG/PNG, maksimal 40 MB per foto, bisa lebih dari satu foto.')
            ->assertSee('Terisi otomatis saat laporan dikirim.');
        $this->assertMatchesRegularExpression(
            '/id="waktu_pengaduan" value="\d{2}\/\d{2}\/\d{4} \d{2}:\d{2}"/',
            $formResponse->getContent(),
        );

        $forgedTime = now()->subYear();

        $response = $this->post(route('pengaduan-bencana.store'), [
            ...$this->validPayload(),
            'waktu_pengaduan' => $forgedTime->format('Y-m-d H:i:s'),
            'foto' => [
                UploadedFile::fake()->image('foto-1.jpg')->size(10241),
                UploadedFile::fake()->image('foto-2.png')->size(10241),
                UploadedFile::fake()->image('foto-3.jpeg')->size(10241),
            ],
        ]);

        $pengaduanBencana = PengaduanBencana::query()->firstOrFail();
        $response->assertRedirect(route('pengaduan-bencana.create'))
            ->assertSessionHas('success')
            ->assertSessionHas('ticket', $pengaduanBencana->kode_tiket);

        $this->assertDatabaseHas('pengaduan_bencanas', [
            'id' => $pengaduanBencana->id,
            'nama_pelapor' => 'Pelapor Uji',
            'status' => 'diterima',
        ]);
        $this->assertCount(3, $pengaduanBencana->fotos);
        $this->assertNotSame('foto-1.jpg', $pengaduanBencana->fotos->first()->path);

        foreach ($pengaduanBencana->fotos as $foto) {
            Storage::disk('public')->assertExists($foto->path);
        }

        $this->assertNotNull($pengaduanBencana->waktu_pengaduan);
        $this->assertTrue($pengaduanBencana->waktu_pengaduan->isAfter($forgedTime));
    }

    public function test_public_user_can_submit_an_aduan_with_one_photo(): void
    {
        Storage::fake('public');

        $this->post(route('pengaduan-bencana.store'), [
            ...$this->validPayload(),
            'foto' => [UploadedFile::fake()->image('foto.jpg')],
        ])
            ->assertRedirect(route('pengaduan-bencana.create'))
            ->assertSessionHas('success');

        $this->assertDatabaseCount('pengaduan_bencanas', 1);
        $this->assertDatabaseCount('pengaduan_bencana_fotos', 1);
    }

    public function test_photos_up_to_forty_megabytes_are_accepted_and_visible_to_admin(): void
    {
        Storage::fake('public');

        foreach ([3072, 10240, 30 * 1024, 40960] as $sizeInKilobytes) {
            $this->post(route('pengaduan-bencana.store'), [
                ...$this->validPayload(),
                'foto' => [UploadedFile::fake()->image("foto-{$sizeInKilobytes}.jpg")->size($sizeInKilobytes)],
            ])
                ->assertRedirect(route('pengaduan-bencana.create'))
                ->assertSessionHas('success');
        }

        $pengaduanBencana = PengaduanBencana::query()->latest('id')->firstOrFail();
        $foto = $pengaduanBencana->fotos()->firstOrFail();
        Storage::disk('public')->assertExists($foto->path);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.pengaduan-bencana.show', $pengaduanBencana))
            ->assertOk()
            ->assertSee('40.00 MB')
            ->assertSee('img-fluid rounded border w-100', false)
            ->assertSee('object-fit: cover;', false);
    }

    public function test_public_user_cannot_submit_an_aduan_without_a_photo(): void
    {
        $this->from(route('pengaduan-bencana.create'))
            ->post(route('pengaduan-bencana.store'), $this->validPayload())
            ->assertRedirect(route('pengaduan-bencana.create'))
            ->assertSessionHasErrors([
                'foto' => 'Foto bukti bencana wajib diunggah, minimal 1 foto.',
            ]);

        $this->assertDatabaseCount('pengaduan_bencanas', 0);
    }

    public function test_photo_upload_errors_are_deduplicated_in_the_upload_area(): void
    {
        $message = 'Total ukuran foto melebihi batas server. Kurangi jumlah atau ukuran foto.';
        $response = $this->withViewErrors([
            'foto.0' => $message,
            'foto.1' => $message,
            'upload' => $message,
        ])->get(route('pengaduan-bencana.create'));
        $response
            ->assertOk()
            ->assertSee('const maxTotalPhotoBytes =', false)
            ->assertSee($message, false);

        $this->assertStringNotContainsString('<div class="alert pengaduan-validation-summary"', $response->getContent());
    }

    public function test_non_image_files_are_rejected(): void
    {
        $textFile = UploadedFile::fake()->createWithContent('data.txt', 'teks biasa');
        $spoofedPhoto = new UploadedFile(
            $textFile->getPathname(),
            'foto.jpg',
            'image/jpeg',
            UPLOAD_ERR_OK,
            true,
        );

        $this->from(route('pengaduan-bencana.create'))
            ->post(route('pengaduan-bencana.store'), [
                ...$this->validPayload(),
                'foto' => [$spoofedPhoto],
            ])
            ->assertRedirect(route('pengaduan-bencana.create'))
            ->assertSessionHasErrors([
                'foto.0' => 'Setiap file harus berupa gambar JPG, JPEG, atau PNG.',
            ]);

        $this->assertDatabaseCount('pengaduan_bencanas', 0);
    }

    public function test_each_photo_is_limited_to_forty_megabytes(): void
    {
        $this->from(route('pengaduan-bencana.create'))
            ->post(route('pengaduan-bencana.store'), [
                ...$this->validPayload(),
                'foto' => [UploadedFile::fake()->image('terlalu-besar.jpg')->size(40961)],
            ])
            ->assertRedirect(route('pengaduan-bencana.create'))
            ->assertSessionHasErrors([
                'foto.0' => 'Ukuran setiap foto maksimal 40 MB.',
            ]);

        $this->assertDatabaseCount('pengaduan_bencanas', 0);
    }

    public function test_no_more_than_five_photos_can_be_uploaded(): void
    {
        $photos = [];

        for ($number = 1; $number <= 6; $number++) {
            $photos[] = UploadedFile::fake()->image("foto-{$number}.jpg");
        }

        $this->from(route('pengaduan-bencana.create'))
            ->post(route('pengaduan-bencana.store'), [...$this->validPayload(), 'foto' => $photos])
            ->assertRedirect(route('pengaduan-bencana.create'))
            ->assertSessionHasErrors('foto');

        $this->assertDatabaseCount('pengaduan_bencanas', 0);
    }

    public function test_required_fields_and_future_event_time_are_rejected(): void
    {
        $this->from(route('pengaduan-bencana.create'))
            ->post(route('pengaduan-bencana.store'), [
                ...$this->validPayload(),
                'foto' => [UploadedFile::fake()->image('foto.jpg')],
                'nama_pelapor' => '',
                'kontak_pelapor' => '',
                'kelurahan' => '',
                'laporan_kerusakan' => '',
                'waktu_kejadian' => now()->addDay()->format('Y-m-d\TH:i'),
            ])
            ->assertRedirect(route('pengaduan-bencana.create'))
            ->assertSessionHasErrors([
                'nama_pelapor',
                'kontak_pelapor',
                'kelurahan',
                'laporan_kerusakan',
                'waktu_kejadian',
            ]);

        $this->withSession(['_old_input' => $this->validPayload()])
            ->get(route('pengaduan-bencana.create'))
            ->assertOk()
            ->assertSee('Foto yang dipilih tidak dapat dipulihkan setelah halaman dimuat ulang.');
    }

    public function test_honeypot_rejects_automated_submissions(): void
    {
        $this->from(route('pengaduan-bencana.create'))
            ->post(route('pengaduan-bencana.store'), [
                ...$this->validPayload(),
                'website' => 'https://spam.example',
            ])
            ->assertRedirect(route('pengaduan-bencana.create'))
            ->assertSessionHasErrors('website');

        $this->assertDatabaseCount('pengaduan_bencanas', 0);
    }

    public function test_public_submission_is_rate_limited_per_ip(): void
    {
        Storage::fake('public');

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('pengaduan-bencana.store'), [
                ...$this->validPayload(),
                'foto' => [UploadedFile::fake()->image("foto-{$attempt}.jpg")],
            ])->assertRedirect();
        }

        $this->post(route('pengaduan-bencana.store'), [
            ...$this->validPayload(),
            'foto' => [UploadedFile::fake()->image('foto-terakhir.jpg')],
        ])
            ->assertStatus(429)
            ->assertSessionHasErrors('rate_limit');

        $this->assertDatabaseCount('pengaduan_bencanas', 5);
    }

    public function test_admin_can_review_aduan_and_update_its_status(): void
    {
        $pengaduanBencana = PengaduanBencana::query()->create($this->validPayload() + [
            'waktu_pengaduan' => now(),
        ]);

        $this->get(route('admin.pengaduan-bencana.index'))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())
            ->get(route('admin.pengaduan-bencana.show', $pengaduanBencana))
            ->assertOk()
            ->assertSee('Pelapor Uji')
            ->assertSee('Informasi Pengaduan');

        $this->patch(route('admin.pengaduan-bencana.update-status', $pengaduanBencana), ['status' => 'diproses'])
            ->assertRedirect(route('admin.pengaduan-bencana.show', $pengaduanBencana));

        $this->assertDatabaseHas('pengaduan_bencanas', [
            'id' => $pengaduanBencana->id,
            'status' => 'diproses',
        ]);
    }

    public function test_admin_can_add_tanggapan_and_updates_ticket_status_and_timeline(): void
    {
        $pengaduanBencana = PengaduanBencana::query()->create($this->validPayload() + [
            'waktu_pengaduan' => now(),
        ]);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('admin.pengaduan-bencana.tanggapan', $pengaduanBencana), [
                'status' => 'diproses',
                'keterangan' => 'Lokasi sudah ditinjau.',
                'tindak_lanjut' => 'Pemeriksaan lapangan dijadwalkan.',
            ])
            ->assertRedirect(route('admin.pengaduan-bencana.show', $pengaduanBencana))
            ->assertSessionHas('success', 'Tanggapan berhasil ditambahkan.');

        $this->assertDatabaseHas('pengaduan_bencanas', [
            'id' => $pengaduanBencana->id,
            'status' => 'diproses',
        ]);
        $this->assertDatabaseHas('pengaduan_bencana_tanggapans', [
            'pengaduan_bencana_id' => $pengaduanBencana->id,
            'status' => 'diproses',
            'keterangan' => 'Lokasi sudah ditinjau.',
            'tindak_lanjut' => 'Pemeriksaan lapangan dijadwalkan.',
            'user_id' => $user->id,
        ]);

        $this->get(route('admin.pengaduan-bencana.show', $pengaduanBencana))
            ->assertOk()
            ->assertSee('Lokasi sudah ditinjau.')
            ->assertSee('Pemeriksaan lapangan dijadwalkan.');
    }

    public function test_admin_list_hides_ticket_and_uses_the_requested_column_order(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.pengaduan-bencana.index'))
            ->assertOk()
            ->assertSee('placeholder="Cari nama atau kontak"', false)
            ->assertDontSee('placeholder="Cari nama, kontak, atau nomor tiket"', false)
            ->assertDontSee('>Tiket</th>', false)
            ->assertSeeInOrder([
                '<th class="ps-3">Pelapor</th>',
                '<th>Wilayah</th>',
                '<th>Waktu Kejadian</th>',
                '<th>Waktu Pengaduan</th>',
                '<th>Status</th>',
                '<th>Pengamat</th>',
                '<th>Keterangan</th>',
                '<th class="text-end pe-3">Aksi</th>',
            ], false)
            ->assertSee('colspan="8"', false);
    }

    public function test_admin_search_matches_name_and_contact_but_not_numeric_ticket_id(): void
    {
        $pengaduanNumerik = PengaduanBencana::query()->create([
            ...$this->validPayload(),
            'nama_pelapor' => 'Pelapor Alpha',
            'kontak_pelapor' => '08900000000',
            'status' => 'diproses',
            'waktu_pengaduan' => now(),
        ]);
        PengaduanBencana::query()->create([
            ...$this->validPayload(),
            'nama_pelapor' => 'Pelapor Beta',
            'kontak_pelapor' => '08800000000',
            'status' => 'selesai',
            'waktu_pengaduan' => now(),
        ]);
        $this->actingAs(User::factory()->create());

        $this->get(route('admin.pengaduan-bencana.index', ['search' => (string) $pengaduanNumerik->id]))
            ->assertOk()
            ->assertDontSee('Pelapor Alpha')
            ->assertDontSee('Pelapor Beta');

        $this->get(route('admin.pengaduan-bencana.index', ['search' => 'Pelapor Alpha']))
            ->assertOk()
            ->assertSee('Pelapor Alpha');

        $this->get(route('admin.pengaduan-bencana.index', ['search' => '08900000000']))
            ->assertOk()
            ->assertSee('Pelapor Alpha');

        $this->get(route('admin.pengaduan-bencana.index', ['status' => 'selesai']))
            ->assertOk()
            ->assertSee('Pelapor Beta')
            ->assertDontSee('Pelapor Alpha');
    }

    public function test_admin_can_delete_an_aduan_and_its_photos_while_preserving_list_filters(): void
    {
        Storage::fake('public');
        $pengaduanBencana = PengaduanBencana::query()->create($this->validPayload() + [
            'waktu_pengaduan' => now(),
        ]);
        $fotoPath = UploadedFile::fake()->image('foto.jpg')->store('pengaduan-bencana', 'public');
        $foto = $pengaduanBencana->fotos()->create([
            'path' => $fotoPath,
            'nama_asli' => 'foto.jpg',
            'ukuran' => 1024,
        ]);

        $query = [
            'pengaduanBencana' => $pengaduanBencana,
            'search' => 'Pelapor Uji',
            'status' => 'baru',
            'page' => 2,
        ];

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.pengaduan-bencana.destroy', $query))
            ->assertRedirect(route('admin.pengaduan-bencana.index', [
                'search' => 'Pelapor Uji',
                'status' => 'baru',
                'page' => 2,
            ]))
            ->assertSessionHas('success', "Pengaduan #{$pengaduanBencana->id} berhasil dihapus.");

        $this->assertDatabaseMissing('pengaduan_bencanas', ['id' => $pengaduanBencana->id]);
        $this->assertDatabaseMissing('pengaduan_bencana_fotos', ['id' => $foto->id]);
        Storage::disk('public')->assertMissing($fotoPath);
    }

    public function test_unauthenticated_user_cannot_delete_an_aduan(): void
    {
        $pengaduanBencana = PengaduanBencana::query()->create($this->validPayload() + [
            'waktu_pengaduan' => now(),
        ]);

        $this->delete(route('admin.pengaduan-bencana.destroy', $pengaduanBencana))
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('pengaduan_bencanas', ['id' => $pengaduanBencana->id]);
    }

    public function test_delete_buttons_render_with_accessible_trash_icons_and_confirmation(): void
    {
        $pengaduanBencana = PengaduanBencana::query()->create($this->validPayload() + [
            'waktu_pengaduan' => now(),
        ]);
        $this->actingAs(User::factory()->create());

        $confirmation = "Hapus pengaduan #{$pengaduanBencana->id} dari Pelapor Uji? Data dan seluruh foto aduan akan dihapus permanen.";

        $this->get(route('admin.pengaduan-bencana.index'))
            ->assertOk()
            ->assertSee('fas fa-trash', false)
            ->assertSee('btn btn-sm btn-outline-danger', false)
            ->assertSee('title="Hapus"', false)
            ->assertSee('aria-label="Hapus pengaduan"', false)
            ->assertSee('method="POST"', false)
            ->assertSee('onsubmit="return confirm(', false)
            ->assertSee($confirmation);

        $this->get(route('admin.pengaduan-bencana.show', $pengaduanBencana))
            ->assertOk()
            ->assertSee('fas fa-trash', false)
            ->assertSee('btn btn-sm btn-outline-danger', false)
            ->assertSee('aria-label="Hapus pengaduan"', false)
            ->assertSee($confirmation);
    }

    /**
     * @return array<string, mixed>
     */
    private function validPayload(): array
    {
        $kecamatan = Kecamatan::query()->where('kabupaten', 'Sumbawa')->firstOrFail();

        return [
            'nama_pelapor' => 'Pelapor Uji',
            'kontak_pelapor' => '081234567890',
            'kabupaten' => $kecamatan->kabupaten,
            'kecamatan' => $kecamatan->nama_kecamatan,
            'kelurahan' => 'Desa Uji',
            'laporan_kerusakan' => 'Kerusakan jalan akibat banjir.',
            'waktu_kejadian' => now()->subHour()->format('Y-m-d\TH:i'),
        ];
    }
}
