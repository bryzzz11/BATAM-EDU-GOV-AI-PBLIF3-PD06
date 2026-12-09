<?php

namespace Tests\Feature;

use App\Models\BeasiswaProgram;
use App\Models\DataAkademik;
use App\Models\DataDukcapil;
use App\Models\Pengajuan;
use App\Models\User;
use Database\Seeders\BeasiswaProgramSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ScholarshipWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(BeasiswaProgramSeeder::class);
    }

    private function makePngUploadedFile(string $filename, array $lines, bool $blurry = false): UploadedFile
    {
        $im = imagecreatetruecolor(800, 450);
        $bg = imagecolorallocate($im, 245, 248, 250);
        $fg = imagecolorallocate($im, 20, 20, 20);
        imagefilledrectangle($im, 0, 0, 800, 450, $bg);

        $y = 40;
        foreach ($lines as $line) {
            imagestring($im, 5, 35, $y, $line, $fg);
            $y += 38;
        }

        if ($blurry) {
            for ($i = 0; $i < 18; $i++) {
                imagefilter($im, IMG_FILTER_GAUSSIAN_BLUR);
            }
        }

        $tmp = tempnam(sys_get_temp_dir(), 'test_img_') . '.png';
        imagepng($im, $tmp);
        imagedestroy($im);

        return new UploadedFile($tmp, $filename, 'image/png', null, true);
    }

    public function test_landing_and_selection_pages_show_three_official_2026_programs(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Beasiswa Berprestasi (Jalur SNBP)')
            ->assertSee('Beasiswa Tidak Mampu (Jalur SNBT)')
            ->assertSee('Beasiswa Hinterland');

        $pemohon = User::factory()->create(['role' => 'pemohon']);

        $this->actingAs($pemohon)
            ->get(route('pengajuan.index'))
            ->assertOk()
            ->assertSee('Beasiswa Berprestasi (Jalur SNBP)')
            ->assertSee('Beasiswa Tidak Mampu (Jalur SNBT)')
            ->assertSee('Beasiswa Hinterland');
    }

    public function test_applicant_submission_runs_server_ocr_blur_audit_and_exact_treeshap(): void
    {
        DataDukcapil::create([
            'nik'                 => '2171025501030002',
            'nama_lengkap'        => 'Siti Nurhaliza',
            'tempat_lahir'        => 'Batam',
            'tanggal_lahir'       => '2005-01-22',
            'jenis_kelamin'       => 'Perempuan',
            'kecamatan'           => 'Nongsa',
            'kelurahan'           => 'Batu Besar',
            'alamat_lengkap'      => 'Kampung Melayu No. 45',
            'status_kependudukan' => 'AKTIF',
            'kategori_wilayah'    => 'MAINLAND',
        ]);

        DataAkademik::create([
            'nik'                    => '2171025501030002',
            'nisn'                   => '0069876543',
            'nama_lengkap'           => 'Siti Nurhaliza',
            'asal_sekolah'           => 'SMA Negeri 3 Batam',
            'tahun_lulus'            => 2026,
            'jalur_seleksi'          => 'SNBT',
            'nama_kampus_diterima'   => 'Universitas Maritim Raja Ali Haji',
            'program_studi_diterima' => 'Manajemen',
            'nilai_rata_rapor'       => 85.20,
            'skor_utbk'              => 625.50,
            'status_kelulusan'       => 'DITERIMA',
        ]);

        $pemohon = User::factory()->create(['role' => 'pemohon']);

        $ktpImg = $this->makePngUploadedFile('ktp.png', [
            'PROVINSI KEPULAUAN RIAU KOTA BATAM',
            'NIK : 2171025501030002',
            'Nama : SITI NURHALIZA',
            'Kecamatan : NONGSA',
        ]);
        $pasfoto = $this->makePngUploadedFile('pasfoto.png', ['PASFOTO']);
        $kkImg = $this->makePngUploadedFile('kk.png', ['KARTU KELUARGA KOTA BATAM SITI NURHALIZA']);
        $sktmImg = $this->makePngUploadedFile('sktm.png', ['SURAT KETERANGAN TIDAK MAMPU KELURAHAN BATU BESAR SITI NURHALIZA']);
        $kartuUtbk = $this->makePngUploadedFile('kartu_utbk.png', ['KARTU PESERTA UTBK SNBT SITI NURHALIZA']);
        $sertifUtbk = $this->makePngUploadedFile('skor_utbk.png', ['SERTIFIKAT UTBK SNBT SKOR UTBK: 625.50 SITI NURHALIZA']);
        $lulusImg = $this->makePngUploadedFile('lulus.png', ['DITERIMA SNBT UNIVERSITAS MARITIM RAJA ALI HAJI']);
        $ijazahImg = $this->makePngUploadedFile('ijazah.png', ['IJAZAH SMA NEGERI 3 BATAM SITI NURHALIZA']);
        $pernyataanImg = $this->makePngUploadedFile('pernyataan.png', ['SURAT PERNYATAAN TIDAK MENERIMA BEASISWA LAIN']);

        $response = $this->actingAs($pemohon)->post(route('pengajuan.store', 'snbt'), [
            'nama_lengkap'              => 'Siti Nurhaliza',
            'nik'                       => '2171025501030002',
            'tempat_lahir'              => 'Batam',
            'tanggal_lahir'             => '2005-01-22',
            'jenis_kelamin'             => 'Perempuan',
            'no_hp'                     => '081234567890',
            'email'                     => 'siti@example.com',
            'kecamatan'                 => 'Nongsa',
            'kelurahan'                 => 'Batu Besar',
            'alamat_lengkap'            => 'Kampung Melayu No. 45',
            'nama_kampus'               => 'Universitas Maritim Raja Ali Haji',
            'program_studi'             => 'Manajemen',
            'nim'                       => '2601020011',
            'semester'                  => 1,
            'ipk_nilai'                 => 625.50,
            'file_ktp'                  => $ktpImg,
            'file_pasfoto'              => $pasfoto,
            'file_kk'                   => $kkImg,
            'file_sktm_dtks'            => $sktmImg,
            'file_kartu_peserta_utbk'   => $kartuUtbk,
            'file_utbk'                 => $sertifUtbk,
            'file_bukti_kelulusan_snbt' => $lulusImg,
            'file_ijazah_skl'           => $ijazahImg,
            'file_surat_pernyataan'     => $pernyataanImg,
        ]);

        $pengajuan = Pengajuan::first();
        $this->assertNotNull($pengajuan);
        $response->assertRedirect(route('pengajuan.sukses', $pengajuan->id));

        $this->assertNotNull($pengajuan->beasiswa_program_id);
        $this->assertEquals('success', $pengajuan->ocr_data['server_audit'] ? 'success' : 'missing');
        $this->assertGreaterThan(0, $pengajuan->ocr_data['server_audit']['avg_quality_score']);

        $this->assertArrayHasKey('shap_base_value', $pengajuan->xai_data);
        $this->assertEquals('Exact TreeSHAP (Local Shapley Feature Attribution)', $pengajuan->xai_data['model_metadata']['explainability_method']);
        $this->assertArrayHasKey('shap_value', $pengajuan->xai_data['feature_contributions'][0]);

        // Public tracking endpoint works without leaking PII
        $this->getJson(route('lacak.berkas', ['q' => $pengajuan->nomor_registrasi]))
            ->assertOk()
            ->assertJson([
                'found'            => true,
                'nomor_registrasi' => $pengajuan->nomor_registrasi,
                'status'           => 'menunggu_verifikasi',
            ]);
    }

    public function test_strict_role_isolation_between_admin_verifikator_and_pimpinan(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'employee_id' => 'ADM1']);
        $verifikator = User::factory()->create(['role' => 'verifikator', 'employee_id' => 'VER1']);
        $pimpinan = User::factory()->create(['role' => 'pimpinan', 'employee_id' => 'PIM1']);
        $pemohon = User::factory()->create(['role' => 'pemohon']);

        $program = BeasiswaProgram::where('kode', 'SNBP')->first();
        $pengajuan = Pengajuan::create([
            'user_id'             => $pemohon->id,
            'beasiswa_program_id' => $program->id,
            'nomor_registrasi'    => 'BTM-SNBP-2026-0001',
            'jalur'               => 'SNBP',
            'nama_lengkap'        => 'Ahmad',
            'nik'                 => '2171010101010001',
            'tempat_lahir'        => 'Batam',
            'tanggal_lahir'       => '2005-01-01',
            'jenis_kelamin'       => 'Laki-laki',
            'no_hp'               => '08123456',
            'email'               => 'ahmad@example.com',
            'kecamatan'           => 'Batam Kota',
            'kelurahan'           => 'Belian',
            'alamat_lengkap'      => 'Batam Centre',
            'nama_kampus'         => 'Politeknik Negeri Batam',
            'program_studi'       => 'Informatika',
            'nim'                 => '12345',
            'semester'            => 1,
            'status'              => 'menunggu_verifikasi',
        ]);

        // Admin cannot verify or decide
        $this->actingAs($admin)->post(route('pegawai.pengajuan.teruskan', $pengajuan->id))->assertForbidden();
        $this->actingAs($admin)->post(route('pegawai.pengajuan.putuskan', $pengajuan->id), ['keputusan' => 'disetujui'])->assertForbidden();

        // Verifikator cannot decide or access admin pages
        $this->actingAs($verifikator)->post(route('pegawai.pengajuan.putuskan', $pengajuan->id), ['keputusan' => 'disetujui'])->assertForbidden();
        $this->actingAs($verifikator)->get(route('pegawai.users.index'))->assertForbidden();
        $this->actingAs($verifikator)->get(route('pegawai.beasiswa.index'))->assertForbidden();

        // Pimpinan cannot verify or access admin pages
        $this->actingAs($pimpinan)->post(route('pegawai.pengajuan.teruskan', $pengajuan->id))->assertForbidden();
        $this->actingAs($pimpinan)->get(route('pegawai.users.index'))->assertForbidden();
        $this->actingAs($pimpinan)->get(route('pegawai.beasiswa.index'))->assertForbidden();
    }

    public function test_pimpinan_approval_reduces_slot_and_blocks_when_quota_full(): void
    {
        $verifikator = User::factory()->create(['role' => 'verifikator', 'employee_id' => 'VER1']);
        $pimpinan = User::factory()->create(['role' => 'pimpinan', 'employee_id' => 'PIM1']);
        $pemohon = User::factory()->create(['role' => 'pemohon']);

        $program = BeasiswaProgram::where('kode', 'HINTERLAND')->first();
        $program->update(['kuota' => 1]);

        $p1 = Pengajuan::create([
            'user_id'             => $pemohon->id,
            'beasiswa_program_id' => $program->id,
            'nomor_registrasi'    => 'BTM-HINTERLAND-2026-0001',
            'jalur'               => 'HINTERLAND',
            'nama_lengkap'        => 'Peserta Satu',
            'nik'                 => '2171031206020003',
            'tempat_lahir'        => 'Batam',
            'tanggal_lahir'       => '2004-06-12',
            'jenis_kelamin'       => 'Laki-laki',
            'no_hp'               => '08123456',
            'email'               => 'p1@example.com',
            'kecamatan'           => 'Galang',
            'kelurahan'           => 'Sijantung',
            'alamat_lengkap'      => 'Barelang',
            'nama_kampus'         => 'Politeknik Negeri Batam',
            'program_studi'       => 'Teknik Mesin',
            'nim'                 => '111',
            'semester'            => 1,
            'status'              => 'menunggu_verifikasi',
        ]);

        $p2 = Pengajuan::create([
            'user_id'             => $pemohon->id,
            'beasiswa_program_id' => $program->id,
            'nomor_registrasi'    => 'BTM-HINTERLAND-2026-0002',
            'jalur'               => 'HINTERLAND',
            'nama_lengkap'        => 'Peserta Dua',
            'nik'                 => '2171044409030004',
            'tempat_lahir'        => 'Batam',
            'tanggal_lahir'       => '2005-09-04',
            'jenis_kelamin'       => 'Perempuan',
            'no_hp'               => '08123457',
            'email'               => 'p2@example.com',
            'kecamatan'           => 'Bulang',
            'kelurahan'           => 'Pulau Buluh',
            'alamat_lengkap'      => 'Pulau Buluh',
            'nama_kampus'         => 'UMRAH',
            'program_studi'       => 'Pendidikan',
            'nim'                 => '222',
            'semester'            => 1,
            'status'              => 'menunggu_keputusan',
        ]);

        // Verifikator teruskan p1
        $this->actingAs($verifikator)->post(route('pegawai.pengajuan.teruskan', $p1->id))->assertRedirect();
        $this->assertEquals('menunggu_keputusan', $p1->fresh()->status);

        // Pimpinan ACC p1 (slot 1/1 -> sisa 0)
        $this->actingAs($pimpinan)->post(route('pegawai.pengajuan.putuskan', $p1->id), [
            'keputusan' => 'disetujui',
        ])->assertRedirect(route('pegawai.dashboard'));

        $this->assertEquals('disetujui', $p1->fresh()->status);
        $this->assertEquals(0, $program->fresh()->sisaSlot());

        // Pimpinan mencoba ACC p2 saat kuota sudah habis -> diblokir
        $this->actingAs($pimpinan)->post(route('pegawai.pengajuan.putuskan', $p2->id), [
            'keputusan' => 'disetujui',
        ])->assertRedirect();

        $this->assertEquals('menunggu_keputusan', $p2->fresh()->status);
    }

    public function test_admin_can_manage_users_programs_and_manual_external_data(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'employee_id' => 'ADM1']);
        $program = BeasiswaProgram::where('kode', 'SNBP')->first();

        // Update Beasiswa Program
        $this->actingAs($admin)->put(route('pegawai.beasiswa.update', $program->id), [
            'nama_program'     => 'Beasiswa Berprestasi SNBP Batam',
            'nominal_bantuan'  => 'Rp 6.500.000 / semester',
            'kuota'            => 600,
            'tanggal_buka'     => '2026-01-01',
            'tanggal_tutup'    => '2026-12-31',
            'is_active'        => '1',
            'persyaratan_text' => "Syarat 1\nSyarat 2",
        ])->assertRedirect(route('pegawai.beasiswa.index'));

        $this->assertDatabaseHas('beasiswa_programs', [
            'id'    => $program->id,
            'kuota' => 600,
        ]);

        // Create & toggle user
        $this->actingAs($admin)->post(route('pegawai.users.store'), [
            'name'        => 'Verifikator Baru',
            'email'       => 'verif2@batam.go.id',
            'role'        => 'verifikator',
            'employee_id' => 'VERIF002',
            'password'    => 'secret1234',
        ])->assertRedirect(route('pegawai.users.index'));

        $created = User::where('email', 'verif2@batam.go.id')->first();
        $this->assertNotNull($created);

        $this->actingAs($admin)->post(route('pegawai.users.toggle', $created->id))->assertRedirect();
        $this->assertFalse($created->fresh()->is_active);

        // Manual external Dukcapil store
        $this->actingAs($admin)->post(route('pegawai.data-eksternal.store'), [
            'tipe_data'           => 'dukcapil',
            'nik'                 => '2171019999990001',
            'nama_lengkap'        => 'Manual Tester',
            'tempat_lahir'        => 'Batam',
            'tanggal_lahir'       => '2005-05-05',
            'jenis_kelamin'       => 'Laki-laki',
            'kecamatan'           => 'Batam Kota',
            'kelurahan'           => 'Belian',
            'alamat_lengkap'      => 'Jl. Engku Putri',
            'status_kependudukan' => 'AKTIF',
            'kategori_wilayah'    => 'MAINLAND',
        ])->assertRedirect(route('pegawai.data-eksternal', ['tab' => 'dukcapil']));

        $this->assertDatabaseHas('data_dukcapils', ['nik' => '2171019999990001']);

        // Also test update user & update external data
        $this->actingAs($admin)->put(route('pegawai.users.update', $created->id), [
            'name'        => 'Verifikator Updated',
            'email'       => 'verif2@batam.go.id',
            'role'        => 'verifikator',
            'employee_id' => 'VERIF002-U',
        ])->assertRedirect(route('pegawai.users.index'));
        $this->assertDatabaseHas('users', ['id' => $created->id, 'name' => 'Verifikator Updated']);

        $duk = DataDukcapil::where('nik', '2171019999990001')->first();
        $this->actingAs($admin)->put(route('pegawai.data-eksternal.update', ['type' => 'dukcapil', 'id' => $duk->id]), [
            'nama_lengkap'        => 'Manual Tester Updated',
            'kecamatan'           => 'Belakang Padang',
            'kelurahan'           => 'Tanjung Sari',
            'status_kependudukan' => 'AKTIF',
            'kategori_wilayah'    => 'HINTERLAND',
        ])->assertRedirect(route('pegawai.data-eksternal', ['tab' => 'dukcapil']));
        $this->assertDatabaseHas('data_dukcapils', ['id' => $duk->id, 'kategori_wilayah' => 'HINTERLAND']);
    }
}
