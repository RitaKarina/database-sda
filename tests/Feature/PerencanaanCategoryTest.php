<?php

namespace Tests\Feature;

use App\Models\Perencanaan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerencanaanCategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_funding_source_options_are_available_filterable_and_exported(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('perencanaan.create'))
            ->assertOk()
            ->assertSee('<option value="APBD"', false)
            ->assertSee('<option value="APBN"', false)
            ->assertSee('<option value="DAK"', false)
            ->assertDontSee('<option value="Renstra"', false)
            ->assertDontSee('<option value="RPJMD"', false)
            ->assertDontSee('<option value="Renja"', false)
            ->assertDontSee('<option value="PUPR PKP"', false);

        $this->post(route('perencanaan.store'), [
            ...$this->validPayload('Usulan APBD', 'APBD'),
        ])->assertRedirect();

        $dak = Perencanaan::query()->create($this->validPayload('Usulan DAK', 'DAK'));

        $this->get(route('perencanaan.index', ['sumber_dana' => 'APBD']))
            ->assertOk()
            ->assertSee('Data Perencanaan')
            ->assertSee('Semua Sumber Dana')
            ->assertSee('Cari usulan kegiatan / sumber dana...')
            ->assertSee('Usulan APBD')
            ->assertDontSee('Usulan DAK');

        $this->get(route('perencanaan.index', ['search' => 'DAK']))
            ->assertOk()
            ->assertSee('Usulan DAK')
            ->assertDontSee('Usulan APBD');

        $this->get(route('perencanaan.print', $dak))
            ->assertOk()
            ->assertSee('Sumber Dana')
            ->assertSee('DAK')
            ->assertDontSee('Kategori');

        $this->from(route('perencanaan.create'))
            ->post(route('perencanaan.store'), $this->validPayload('Usulan Tidak Valid', 'Renja'))
            ->assertRedirect(route('perencanaan.create'))
            ->assertSessionHasErrors('sumber_dana');
    }

    /**
     * @return array{usulan_kegiatan: string, sumber_dana: string, tahun_perencanaan: int, status_ded: string, status_rc: string}
     */
    private function validPayload(string $usulan, string $sumberDana): array
    {
        return [
            'usulan_kegiatan' => $usulan,
            'sumber_dana' => $sumberDana,
            'tahun_perencanaan' => 2026,
            'status_ded' => 'Belum Ada',
            'status_rc' => 'Belum Ada',
        ];
    }
}
