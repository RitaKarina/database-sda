<?php

namespace Tests\Feature;

use App\Models\PermintaanData;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PermintaanDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_permintaan_data_routes_require_auth_and_are_not_linked_from_landing_page(): void
    {
        $permintaanData = $this->createPermintaanData();

        $this->get(route('public.home'))
            ->assertOk()
            ->assertDontSee('Permintaan Data')
            ->assertDontSee(route('permintaan-data.index'));
        $this->get(route('permintaan-data.index'))->assertRedirect(route('login'));
        $this->get(route('permintaan-data.create'))->assertRedirect(route('login'));
        $this->get(route('permintaan-data.edit', $permintaanData))->assertRedirect(route('login'));
        $this->post(route('permintaan-data.store'), [])->assertRedirect(route('login'));
        $this->put(route('permintaan-data.update', $permintaanData), [])->assertRedirect(route('login'));
        $this->get(route('permintaan-data.show', $permintaanData))->assertRedirect(route('login'));
        $this->patch(route('permintaan-data.update-status', $permintaanData), ['status' => 'diproses'])
            ->assertRedirect(route('login'));
        $this->delete(route('permintaan-data.destroy', $permintaanData))->assertRedirect(route('login'));
        $this->get(route('permintaan-data.download', $permintaanData))->assertRedirect(route('login'));
    }

    public function test_admin_can_store_and_download_pdf_and_excel_attachments(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        $attachments = [
            'permintaan.pdf' => UploadedFile::fake()->createWithContent(
                'permintaan.pdf',
                "%PDF-1.4\n1 0 obj\n<<>>\nendobj\n%%EOF",
            ),
            'rekap.xlsx' => UploadedFile::fake()->createWithContent('rekap.xlsx', 'excel test content'),
        ];

        foreach ($attachments as $originalName => $file) {
            $this->post(route('permintaan-data.store'), [
                ...$this->validPayload(),
                'lampiran' => $file,
            ])->assertRedirect(route('permintaan-data.index'));

            $permintaanData = PermintaanData::query()
                ->where('lampiran_nama_asli', $originalName)
                ->firstOrFail();

            Storage::disk('local')->assertExists($permintaanData->lampiran_path);
            Storage::disk('public')->assertMissing($permintaanData->lampiran_path);
            $this->assertNotSame($originalName, basename($permintaanData->lampiran_path));

            $this->get(route('permintaan-data.index'))
                ->assertOk()
                ->assertSee($permintaanData->pemohon_data)
                ->assertSee($permintaanData->kebutuhan_data)
                ->assertSee($permintaanData->permintaan_data)
                ->assertSee($permintaanData->pengelola_data);
            $this->get(route('permintaan-data.show', $permintaanData))
                ->assertOk()
                ->assertSee($originalName)
                ->assertSee($permintaanData->permintaan_data)
                ->assertSee($permintaanData->kebutuhan_data)
                ->assertSee($permintaanData->pengelola_data);
            $this->get(route('permintaan-data.download', $permintaanData))
                ->assertOk()
                ->assertDownload($originalName);
        }
    }

    public function test_admin_can_create_a_request_without_an_attachment(): void
    {
        $user = User::factory()->create();
        $createResponse = $this->actingAs($user)->get(route('permintaan-data.create'));
        $createResponse->assertOk();
        $this->assertMatchesRegularExpression(
            '/value="'.preg_quote($user->name, '/').'"\s+selected\s*>/',
            $createResponse->getContent(),
        );

        $this->post(route('permintaan-data.store'), $this->validPayload())
            ->assertRedirect(route('permintaan-data.index'))
            ->assertSessionHas('success');

        $permintaanData = PermintaanData::query()->firstOrFail();
        $this->assertNull($permintaanData->lampiran_path);
        $this->assertNull($permintaanData->lampiran_nama_asli);
        $this->assertNull($permintaanData->lampiran_ukuran);
        $this->assertNull($permintaanData->data_diberikan);
        $this->assertSame('baru', $permintaanData->status);
    }

    public function test_attachment_must_be_a_pdf_or_excel_file_and_no_larger_than_fifty_megabytes(): void
    {
        Storage::fake('local');
        $this->actingAs(User::factory()->create());
        $textFile = UploadedFile::fake()->createWithContent('malware.txt', '<?php echo "no";');
        $disguisedPdf = new UploadedFile(
            $textFile->getPathname(),
            'malware.pdf',
            'application/pdf',
            UPLOAD_ERR_OK,
            true,
        );

        $this->from(route('permintaan-data.create'))
            ->post(route('permintaan-data.store'), [
                ...$this->validPayload(),
                'lampiran' => $disguisedPdf,
            ])
            ->assertRedirect(route('permintaan-data.create'))
            ->assertSessionHasErrors('lampiran');

        $this->from(route('permintaan-data.create'))
            ->post(route('permintaan-data.store'), [
                ...$this->validPayload(),
                'lampiran' => UploadedFile::fake()->create('besar.pdf', 51201, 'application/pdf'),
            ])
            ->assertRedirect(route('permintaan-data.create'))
            ->assertSessionHasErrors('lampiran');

        $this->assertDatabaseCount('permintaan_datas', 0);
    }

    public function test_legacy_requests_show_hyphens_for_new_nullable_fields(): void
    {
        $permintaanData = PermintaanData::query()->create([
            'pemohon_data' => 'Pemohon Lama',
            'kebutuhan_data' => 'Keperluan lama.',
            'tanggal' => now()->toDateString(),
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('permintaan-data.show', $permintaanData))
            ->assertOk()
            ->assertSee('Permintaan Data</th><td class="text-break">-</td>', false)
            ->assertSee('Data yang Diberikan</th><td class="text-break">-</td>', false)
            ->assertSee('Pengelola Data</th><td>-</td>', false);

        $this->get(route('permintaan-data.index'))
            ->assertOk()
            ->assertSee('Pemohon Lama')
            ->assertSee('Keperluan lama.');
    }

    public function test_required_fields_are_validated(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('permintaan-data.create'))
            ->post(route('permintaan-data.store'), [
                'pemohon_data' => '',
                'permintaan_data' => '',
                'pengelola_data' => '',
                'tanggal' => '',
            ])
            ->assertRedirect(route('permintaan-data.create'))
            ->assertSessionHasErrors(['pemohon_data', 'permintaan_data', 'pengelola_data', 'tanggal']);
    }

    public function test_admin_can_edit_search_and_view_the_new_request_fields(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post(route('permintaan-data.store'), [
            ...$this->validPayload(),
            'permintaan_data' => 'Peta jaringan irigasi dan data debit.',
            'pengelola_data' => $user->name,
        ])->assertRedirect(route('permintaan-data.index'));

        $permintaanData = PermintaanData::query()->firstOrFail();
        $this->get(route('permintaan-data.edit', $permintaanData))
            ->assertOk()
            ->assertSee('Peta jaringan irigasi dan data debit.')
            ->assertSee($user->name);

        $this->put(route('permintaan-data.update', $permintaanData), [
            ...$this->validPayload(),
            'permintaan_data' => 'Peta wilayah dan laporan debit.',
            'data_diberikan' => 'Peta wilayah terbaru.',
            'pengelola_data' => $user->name,
        ])->assertRedirect(route('permintaan-data.show', $permintaanData));

        $this->get(route('permintaan-data.index', ['search' => 'Peta wilayah']))
            ->assertOk()
            ->assertSee('Peta wilayah dan laporan debit.')
            ->assertSee($user->name);
        $this->get(route('permintaan-data.index', ['search' => 'Peta wilayah terbaru']))
            ->assertOk()
            ->assertSee('Pemohon Uji');
        $this->get(route('permintaan-data.show', $permintaanData))
            ->assertOk()
            ->assertSee('Peta wilayah dan laporan debit.')
            ->assertSee('Peta wilayah terbaru.');
    }

    public function test_admin_can_delete_request_and_private_attachment_while_preserving_filters(): void
    {
        Storage::fake('local');
        $permintaanData = $this->createPermintaanData();
        $lampiranPath = UploadedFile::fake()->create('lampiran.pdf', 1, 'application/pdf')
            ->store('permintaan-data', 'local');
        $permintaanData->update([
            'lampiran_path' => $lampiranPath,
            'lampiran_nama_asli' => 'lampiran.pdf',
            'lampiran_ukuran' => 1024,
        ]);

        $this->actingAs(User::factory()->create())
            ->delete(route('permintaan-data.destroy', [
                'permintaanData' => $permintaanData,
                'search' => 'Pemohon Uji',
                'status' => 'baru',
                'page' => 2,
            ]))
            ->assertRedirect(route('permintaan-data.index', [
                'search' => 'Pemohon Uji',
                'status' => 'baru',
                'page' => 2,
            ]))
            ->assertSessionHas('success', "Permintaan data #{$permintaanData->id} berhasil dihapus.");

        $this->assertDatabaseMissing('permintaan_datas', ['id' => $permintaanData->id]);
        Storage::disk('local')->assertMissing($lampiranPath);
    }

    public function test_admin_can_update_request_status_and_only_download_private_files_through_authenticated_route(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $permintaanData = $this->createPermintaanData();
        $lampiranPath = UploadedFile::fake()->createWithContent('arsip.xlsx', 'excel test content')
            ->store('permintaan-data', 'local');
        $permintaanData->update([
            'lampiran_path' => $lampiranPath,
            'lampiran_nama_asli' => 'arsip.xlsx',
            'lampiran_ukuran' => 1024,
        ]);

        $this->actingAs(User::factory()->create())
            ->from(route('permintaan-data.show', $permintaanData))
            ->patch(route('permintaan-data.update-status', $permintaanData), ['status' => 'selesai'])
            ->assertRedirect(route('permintaan-data.show', $permintaanData))
            ->assertSessionHasErrors('data_diberikan');

        $permintaanData->update(['data_diberikan' => 'Data lengkap telah diserahkan.']);

        $this->patch(route('permintaan-data.update-status', $permintaanData), [
            'status' => 'selesai',
            'data_diberikan' => $permintaanData->data_diberikan,
        ])
            ->assertRedirect(route('permintaan-data.show', $permintaanData));

        $this->assertDatabaseHas('permintaan_datas', [
            'id' => $permintaanData->id,
            'status' => 'selesai',
        ]);
        $this->get('/storage/'.$lampiranPath)->assertForbidden();
        Storage::disk('public')->assertMissing($lampiranPath);
        Storage::disk('local')->assertExists($lampiranPath);
    }

    /**
     * @return array{pemohon_data: string, kebutuhan_data: string, permintaan_data: string, pengelola_data: string, tanggal: string}
     */
    private function validPayload(): array
    {
        return [
            'pemohon_data' => 'Pemohon Uji',
            'kebutuhan_data' => 'Data teknis untuk keperluan pengujian.',
            'permintaan_data' => 'Data teknis yang diminta untuk pengujian.',
            'pengelola_data' => User::query()->value('name') ?? User::factory()->create()->name,
            'tanggal' => now()->toDateString(),
        ];
    }

    private function createPermintaanData(): PermintaanData
    {
        return PermintaanData::query()->create([
            ...$this->validPayload(),
            'status' => 'baru',
        ]);
    }
}
