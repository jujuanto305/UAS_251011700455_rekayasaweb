<?php
namespace Tests\Feature;
use App\Models\{JadwalKereta, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class JadwalKeretaTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_hanya_bisa_melihat_beranda(): void {
        $this->get('/')->assertOk();
        $this->get('/jadwal')->assertRedirect('/login');
    }

    public function test_validasi_form_kosong(): void {
        $this->actingAs(User::create(['username' => 'uji', 'password' => 'rahasia']))
            ->post('/jadwal', [])
            ->assertSessionHasErrors(['gambar','nama_kereta','stasiun_awal','stasiun_tujuan','waktu_keberangkatan','waktu_kedatangan']);
    }

    public function test_crud(): void {
        Storage::fake('public');
        $this->actingAs(User::create(['username' => 'uji', 'password' => 'rahasia']));
        $data = ['nama_kereta' => 'Argo Bromo', 'stasiun_awal' => 'Gambir', 'stasiun_tujuan' => 'Surabaya Pasarturi',
            'waktu_keberangkatan' => '2026-12-20 08:00', 'waktu_kedatangan' => '2026-12-20 16:00'];

        $this->post('/jadwal', $data + ['gambar' => UploadedFile::fake()->image('a.jpg')])->assertRedirect('/jadwal');
        $j = JadwalKereta::firstOrFail();
        $this->get("/jadwal/{$j->id_jadwal}")->assertSee('Argo Bromo');
        $this->put("/jadwal/{$j->id_jadwal}", ['nama_kereta' => 'Argo Lawu'] + $data)->assertRedirect('/jadwal');
        $this->assertDatabaseHas('jadwal_kereta', ['nama_kereta' => 'Argo Lawu']);
        $this->delete("/jadwal/{$j->id_jadwal}")->assertRedirect('/jadwal');
        $this->assertDatabaseCount('jadwal_kereta', 0);
    }
}
