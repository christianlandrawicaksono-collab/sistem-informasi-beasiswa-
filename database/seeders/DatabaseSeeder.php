<?php

namespace Database\Seeders;

use App\Models\Beasiswa;
use App\Models\KriteriaPenilaian;
use App\Models\PengajuanBeasiswa;
use App\Models\ProfilMahasiswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        User::create([
            'name' => 'Admin Kemahasiswaan UNIKA',
            'username' => 'admin_kemahasiswaan',
            'email' => 'admin@unika.ac.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890',
        ]);

        // 2. Akun Reviewer (Tim Penyeleksi)
        User::create([
            'name' => 'Dr. Reviewer Beasiswa UNIKA',
            'username' => 'reviewer_beasiswa',
            'email' => 'reviewer@unika.ac.id',
            'password' => Hash::make('password'),
            'role' => 'reviewer',
            'phone' => '081234567891',
        ]);

        // 3. Akun Mahasiswa
        $mahasiswaList = [
            [
                'name' => 'Christian Landra Wicaksono',
                'nim' => '24.N2.0003',
                'email' => 'christian@student.unika.ac.id',
                'fakultas' => 'Ilmu Komputer',
                'prodi' => 'Sistem Informasi',
                'semester' => 3,
                'ipk' => 3.85,
                'penghasilan_ortu' => 3000000,
                'jumlah_tanggungan' => 3,
                'skor_prestasi' => 85,
                'no_hp' => '081298765431',
            ],
            [
                'name' => 'Anachasi Nathaniel Budi Widoyo',
                'nim' => '24.N2.0002',
                'email' => 'anachasi@student.unika.ac.id',
                'fakultas' => 'Ilmu Komputer',
                'prodi' => 'Sistem Informasi',
                'semester' => 3,
                'ipk' => 3.75,
                'penghasilan_ortu' => 2500000,
                'jumlah_tanggungan' => 4,
                'skor_prestasi' => 80,
                'no_hp' => '081298765432',
            ],
            [
                'name' => 'William Wijaya Handoyo',
                'nim' => '24.N2.0004',
                'email' => 'william@student.unika.ac.id',
                'fakultas' => 'Ilmu Komputer',
                'prodi' => 'Sistem Informasi',
                'semester' => 3,
                'ipk' => 3.90,
                'penghasilan_ortu' => 4000000,
                'jumlah_tanggungan' => 2,
                'skor_prestasi' => 90,
                'no_hp' => '081298765433',
            ],
            [
                'name' => 'Raka Pratama Putra',
                'nim' => '23.D1.0018',
                'email' => 'raka@student.unika.ac.id',
                'fakultas' => 'Ekonomi dan Bisnis',
                'prodi' => 'Akuntansi',
                'semester' => 5,
                'ipk' => 3.32,
                'penghasilan_ortu' => 1800000,
                'jumlah_tanggungan' => 5,
                'skor_prestasi' => 72,
                'no_hp' => '081298765434',
            ],
            [
                'name' => 'Nadia Kusuma Dewi',
                'nim' => '24.A1.0011',
                'email' => 'nadia@student.unika.ac.id',
                'fakultas' => 'Arsitektur dan Desain',
                'prodi' => 'Arsitektur',
                'semester' => 3,
                'ipk' => 3.78,
                'penghasilan_ortu' => 2800000,
                'jumlah_tanggungan' => 3,
                'skor_prestasi' => 86,
                'no_hp' => '081298765435',
            ],
            [
                'name' => 'Dimas Aditya Nugroho',
                'nim' => '23.E1.0027',
                'email' => 'dimas@student.unika.ac.id',
                'fakultas' => 'Psikologi',
                'prodi' => 'Psikologi',
                'semester' => 5,
                'ipk' => 3.62,
                'penghasilan_ortu' => 3500000,
                'jumlah_tanggungan' => 4,
                'skor_prestasi' => 78,
                'no_hp' => '081298765436',
            ],
            [
                'name' => 'Sinta Maharani',
                'nim' => '24.C1.0042',
                'email' => 'sinta@student.unika.ac.id',
                'fakultas' => 'Hukum dan Komunikasi',
                'prodi' => 'Ilmu Komunikasi',
                'semester' => 4,
                'ipk' => 3.15,
                'penghasilan_ortu' => 2100000,
                'jumlah_tanggungan' => 4,
                'skor_prestasi' => 68,
                'no_hp' => '081298765437',
            ],
        ];

        $profils = [];
        foreach ($mahasiswaList as $mhs) {
            $user = User::create([
                'name' => $mhs['name'],
                'username' => $mhs['nim'],
                'email' => $mhs['email'],
                'password' => Hash::make('password'),
                'role' => 'mahasiswa',
                'phone' => $mhs['no_hp'],
            ]);

            $profil = ProfilMahasiswa::create([
                'user_id' => $user->id,
                'nim' => $mhs['nim'],
                'nama_lengkap' => $mhs['name'],
                'fakultas' => $mhs['fakultas'],
                'prodi' => $mhs['prodi'],
                'semester' => $mhs['semester'],
                'ipk' => $mhs['ipk'],
                'penghasilan_ortu' => $mhs['penghasilan_ortu'],
                'jumlah_tanggungan' => $mhs['jumlah_tanggungan'],
                'skor_prestasi' => $mhs['skor_prestasi'],
                'alamat' => 'Semarang, Jawa Tengah',
                'no_hp' => $mhs['no_hp'],
            ]);

            $profils[] = $profil;
        }

        // 4. Sample Program Beasiswa
        $b1 = Beasiswa::create([
            'nama_program' => 'Beasiswa Prestasi Akademik UNIKA 2026',
            'kategori' => 'Prestasi Akademik',
            'penyelenggara' => 'Universitas Katolik Soegijapranata',
            'kuota' => 10,
            'tgl_buka' => now()->toDateString(),
            'tgl_tutup' => now()->addMonths(1)->toDateString(),
            'deskripsi' => 'Program beasiswa penuh/parsial untuk mahasiswa berprestasi akademik dan aktif berorganisasi di lingkungan UNIKA.',
            'persyaratan' => "1. Mahasiswa aktif UNIKA minimal semester 2.\n2. IPK minimal 3.50.\n3. Mengunggah KHS, KTM, dan Surat Rekomendasi Fakultas.",
            'ipk_minimal' => 3.50,
            'status' => 'buka',
        ]);

        $b2 = Beasiswa::create([
            'nama_program' => 'Beasiswa Bantuan Ekonomi Mahasiswa',
            'kategori' => 'Bantuan Ekonomi',
            'penyelenggara' => 'Yayasan Sandjojo UNIKA',
            'kuota' => 15,
            'tgl_buka' => now()->toDateString(),
            'tgl_tutup' => now()->addDays(20)->toDateString(),
            'deskripsi' => 'Bantuan keringanan biaya kuliah (UKT) bagi mahasiswa yang mengalami kendala ekonomi.',
            'persyaratan' => "1. Terdaftar aktif sebagai mahasiswa UNIKA.\n2. Mengunggah Slip Gaji/SKTM dan Kartu Keluarga.\n3. IPK minimal 3.00.",
            'ipk_minimal' => 3.00,
            'status' => 'buka',
        ]);

        $b3 = Beasiswa::create([
            'nama_program' => 'Beasiswa Djarum Beasiswa Plus',
            'kategori' => 'Eksternal',
            'penyelenggara' => 'Djarum Foundation',
            'kuota' => 5,
            'tgl_buka' => now()->toDateString(),
            'tgl_tutup' => now()->addMonths(2)->toDateString(),
            'deskripsi' => 'Beasiswa prestasi eksternal plus pelatihan soft skills tingkat nasional.',
            'persyaratan' => "1. Mahasiswa semester 4.\n2. IPK minimal 3.20.",
            'ipk_minimal' => 3.20,
            'status' => 'buka',
        ]);

        // 5. Kriteria Penilaian SAW untuk seluruh program beasiswa
        $kriteriaPerBeasiswa = [
            $b1->id => [
                ['kode' => 'C1', 'nama' => 'IPK', 'bobot' => 40.00, 'sifat' => 'benefit'],
                ['kode' => 'C2', 'nama' => 'Penghasilan Orang Tua', 'bobot' => 30.00, 'sifat' => 'cost'],
                ['kode' => 'C3', 'nama' => 'Jumlah Tanggungan', 'bobot' => 20.00, 'sifat' => 'benefit'],
                ['kode' => 'C4', 'nama' => 'Skor Prestasi', 'bobot' => 10.00, 'sifat' => 'benefit'],
            ],
            $b2->id => [
                ['kode' => 'C1', 'nama' => 'IPK', 'bobot' => 20.00, 'sifat' => 'benefit'],
                ['kode' => 'C2', 'nama' => 'Penghasilan Orang Tua', 'bobot' => 45.00, 'sifat' => 'cost'],
                ['kode' => 'C3', 'nama' => 'Jumlah Tanggungan', 'bobot' => 25.00, 'sifat' => 'benefit'],
                ['kode' => 'C4', 'nama' => 'Skor Prestasi', 'bobot' => 10.00, 'sifat' => 'benefit'],
            ],
            $b3->id => [
                ['kode' => 'C1', 'nama' => 'IPK', 'bobot' => 35.00, 'sifat' => 'benefit'],
                ['kode' => 'C2', 'nama' => 'Penghasilan Orang Tua', 'bobot' => 20.00, 'sifat' => 'cost'],
                ['kode' => 'C3', 'nama' => 'Jumlah Tanggungan', 'bobot' => 15.00, 'sifat' => 'benefit'],
                ['kode' => 'C4', 'nama' => 'Skor Prestasi', 'bobot' => 30.00, 'sifat' => 'benefit'],
            ],
        ];

        foreach ($kriteriaPerBeasiswa as $beasiswaId => $kriterias) {
            foreach ($kriterias as $k) {
                KriteriaPenilaian::create([
                    'beasiswa_id' => $beasiswaId,
                    'kode_kriteria' => $k['kode'],
                    'nama_kriteria' => $k['nama'],
                    'bobot' => $k['bobot'],
                    'sifat' => $k['sifat'],
                ]);
            }
        }

        // 6. Dummy Pendaftaran untuk Mahasiswa pertama (Christian) — tetap di posisi pertama
        PengajuanBeasiswa::create([
            'profil_id' => $profils[0]->id,
            'beasiswa_id' => $b1->id,
            'nomor_pendaftaran' => 'SCL-2026-0001',
            'status_tahap' => 'submitted',
            'tgl_pengajuan' => now(),
        ]);

        // 7. Tambahan Dummy Pendaftaran Lintas Program untuk Pengujian SAW Multi-Kandidat
        $dummyPengajuan = [
            [
                'profil_id' => $profils[2]->id, // William (IPK 3.90) -> b1
                'beasiswa_id' => $b1->id,
                'nomor_pendaftaran' => 'SCL-2026-0002',
                'status_tahap' => 'verifikasi_berkas',
                'tgl_pengajuan' => now()->subDays(2),
            ],
            [
                'profil_id' => $profils[4]->id, // Nadia (IPK 3.78) -> b1
                'beasiswa_id' => $b1->id,
                'nomor_pendaftaran' => 'SCL-2026-0003',
                'status_tahap' => 'verifikasi_berkas',
                'tgl_pengajuan' => now()->subDays(1),
            ],
            [
                'profil_id' => $profils[3]->id, // Raka (IPK 3.32) -> b2
                'beasiswa_id' => $b2->id,
                'nomor_pendaftaran' => 'SCL-2026-0004',
                'status_tahap' => 'verifikasi_berkas',
                'tgl_pengajuan' => now()->subDays(3),
            ],
            [
                'profil_id' => $profils[6]->id, // Sinta (IPK 3.15) -> b2
                'beasiswa_id' => $b2->id,
                'nomor_pendaftaran' => 'SCL-2026-0005',
                'status_tahap' => 'submitted',
                'tgl_pengajuan' => now()->subDays(2),
            ],
            [
                'profil_id' => $profils[1]->id, // Anachasi (IPK 3.75) -> b2
                'beasiswa_id' => $b2->id,
                'nomor_pendaftaran' => 'SCL-2026-0006',
                'status_tahap' => 'verifikasi_berkas',
                'tgl_pengajuan' => now()->subDay(),
            ],
            [
                'profil_id' => $profils[5]->id, // Dimas (IPK 3.62) -> b3
                'beasiswa_id' => $b3->id,
                'nomor_pendaftaran' => 'SCL-2026-0007',
                'status_tahap' => 'verifikasi_berkas',
                'tgl_pengajuan' => now()->subDays(2),
            ],
            [
                'profil_id' => $profils[3]->id, // Raka (IPK 3.32) -> b3
                'beasiswa_id' => $b3->id,
                'nomor_pendaftaran' => 'SCL-2026-0008',
                'status_tahap' => 'submitted',
                'tgl_pengajuan' => now()->subDay(),
            ],
        ];

        foreach ($dummyPengajuan as $pengajuan) {
            PengajuanBeasiswa::create($pengajuan);
        }
    }
}
