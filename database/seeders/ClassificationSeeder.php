<?php

namespace Database\Seeders;

use App\Models\Classification;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClassificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        Classification::insert([
            [
                'code' => 'A.01',
                'type' => 'Kalender Akademik',
                'description' => 'Pendidikan dan Pengajaran',
            ],
            [
                'code' => 'A.02',
                'type' => 'Kurikulum Akademik',
                'description' => 'Pendidikan dan Pengajaran',
            ],
            [
                'code' => 'A.03',
                'type' => 'Silabus',
                'description' => 'Pendidikan dan Pengajaran',
            ],
            [
                'code' => 'A.04',
                'type' => 'Perkuliahan',
                'description' => 'Pendidikan dan Pengajaran',
            ],
            [
                'code' => 'A.05',
                'type' => 'Ujian Lokal',
                'description' => 'Pendidikan dan Pengajaran',
            ],
            [
                'code' => 'A.06',
                'type' => 'Ujian Negara',
                'description' => 'Pendidikan dan Pengajaran',
            ],
            [
                'code' => 'A.07',
                'type' => 'Wisuda Sarjana',
                'description' => 'Pendidikan dan Pengajaran',
            ],
            [
                'code' => 'A.08',
                'type' => 'Program Doktor',
                'description' => 'Pendidikan dan Pengajaran',
            ],
            [
                'code' => 'A.09',
                'type' => 'Praktikum',
                'description' => 'Pendidikan dan Pengajaran',
            ],
            [
                'code' => 'A.10',
                'type' => 'Perpustakaan',
                'description' => 'Pendidikan dan Pengajaran',
            ],
            [
                'code' => 'A.11',
                'type' => 'Kualifikasi Pendidikan',
                'description' => 'Pendidikan dan Pengajaran',
            ],
            [
                'code' => 'A.12',
                'type' => 'Daftar Nama Dosen',
                'description' => 'Pendidikan dan Pengajaran',
            ],
            [
                'code' => 'A.13',
                'type' => 'Lulusan/Sarjana',
                'description' => 'Pendidikan dan Pengajaran',
            ],
            [
                'code' => 'A.14',
                'type' => 'Konsorsium',
                'description' => 'Pendidikan dan Pengajaran',
            ],
            [
                'code' => 'A.15',
                'type' => 'Sistem Satuan Kredit Semester',
                'description' => 'Pendidikan dan Pengajaran',
            ],
            [
                'code' => 'A.16',
                'type' => 'Perpindahan Tenaga Dosen',
                'description' => 'Pendidikan dan Pengajaran',
            ],
            [
                'code' => 'A.17',
                'type' => 'Terjemahan',
                'description' => 'Pendidikan dan Pengajaran',
            ],
            [
                'code' => 'A.18',
                'type' => 'Yang Berhubungan dengan A',
                'description' => 'Pendidikan dan Pengajaran',
            ],
            [
                'code' => 'B.01',
                'type' => 'Perencanaan Penelitian',
                'description' => 'Penelitian',
            ],
            [
                'code' => 'B.02',
                'type' => 'Usul Proyek Penelitian',
                'description' => 'Penelitian',
            ],
            [
                'code' => 'B.03',
                'type' => 'Pelaksanaan Penelitian',
                'description' => 'Penelitian',
            ],
            [
                'code' => 'B.04',
                'type' => 'Yang Berhubungan dengan B',
                'description' => 'Penelitian',
            ],
            [
                'code' => 'C.01',
                'type' => 'Afiliasi/Kerjasama',
                'description' => 'Pengabdian Masyarakat',
            ],
            [
                'code' => 'C.02',
                'type' => 'Asuransi',
                'description' => 'Pengabdian Masyarakat',
            ],
            [
                'code' => 'C.03',
                'type' => 'KKN',
                'description' => 'Pengabdian Masyarakat',
            ],
            [
                'code' => 'C.04',
                'type' => 'Penyuluhan & Bimb/Penataran',
                'description' => 'Pengabdian Masyarakat',
            ],
            [
                'code' => 'C.05',
                'type' => 'Bantuan Tenaga Mahasiswa',
                'description' => 'Pengabdian Masyarakat',
            ],
            [
                'code' => 'C.06',
                'type' => 'Ceramah',
                'description' => 'Pengabdian Masyarakat',
            ],
            [
                'code' => 'C.07',
                'type' => 'Seminar/Konferensi',
                'description' => 'Pengabdian Masyarakat',
            ],
            [
                'code' => 'C.08',
                'type' => 'Diskusi Panel',
                'description' => 'Pengabdian Masyarakat',
            ],
            [
                'code' => 'C.09',
                'type' => 'Bantuan Tenaga Dosen',
                'description' => 'Pengabdian Masyarakat',
            ],
            [
                'code' => 'C.10',
                'type' => 'Kegiatan Pengajian',
                'description' => 'Pengabdian Masyarakat',
            ],
            [
                'code' => 'C.11',
                'type' => 'Makalah',
                'description' => 'Pengabdian Masyarakat',
            ],
            [
                'code' => 'C.12',
                'type' => 'Yang berhubungan dengan C',
                'description' => 'Pengabdian Masyarakat',
            ],
            [
                'code' => 'D.01',
                'type' => 'Struktur Organisasi',
                'description' => 'Organisasi',
            ],
            [
                'code' => 'D.02',
                'type' => 'Statuta dan PRT',
                'description' => 'Organisasi',
            ],
            [
                'code' => 'D.03',
                'type' => 'Senat Universitas',
                'description' => 'Organisasi',
            ],
            [
                'code' => 'D.04',
                'type' => 'Pimp Fak/Lemba Univ/YPI/DP',
                'description' => 'Organisasi',
            ],
            [
                'code' => 'D.05',
                'type' => 'Reorganisasi',
                'description' => 'Organisasi',
            ],
            [
                'code' => 'D.06',
                'type' => 'Timbang Terima Jabatan',
                'description' => 'Organisasi',
            ],
            [
                'code' => 'D.07',
                'type' => 'Sema Unisba',
                'description' => 'Organisasi',
            ],
            [
                'code' => 'D.08',
                'type' => 'Sema Fakultas',
                'description' => 'Organisasi',
            ],
            [
                'code' => 'D.09',
                'type' => 'Referendum/Memorandum',
                'description' => 'Organisasi',
            ],
            [
                'code' => 'D.10',
                'type' => 'Yang Berhubungan dengan D',
                'description' => 'Organisasi',
            ],
            [
                'code' => 'E.01',
                'type' => 'Pengembangan Universitas',
                'description' => 'Pengembangan Universitas',
            ],
            [
                'code' => 'E.02',
                'type' => 'Rencana Kerja',
                'description' => 'Pengembangan Universitas',
            ],
            [
                'code' => 'E.03',
                'type' => 'Yang Berhubungan dengan E',
                'description' => 'Pengembangan Universitas',
            ],
            [
                'code' => 'F.01',
                'type' => 'Instruksi',
                'description' => 'Komunikasi',
            ],
            [
                'code' => 'F.02',
                'type' => 'Rapat Kerja Universitas',
                'description' => 'Komunikasi',
            ],
            [
                'code' => 'F.03',
                'type' => 'Rapat Dinas',
                'description' => 'Komunikasi',
            ],
            [
                'code' => 'F.04',
                'type' => 'Edaran',
                'description' => 'Komunikasi',
            ],
            [
                'code' => 'F.05',
                'type' => 'Laporan Rapat',
                'description' => 'Komunikasi',
            ],
            [
                'code' => 'F.06',
                'type' => 'Pemberitahuan/Pengumuman',
                'description' => 'Komunikasi',
            ],
            [
                'code' => 'F.07',
                'type' => 'Petunjuk Pelaksanaan Integrasi',
                'description' => 'Komunikasi',
            ],
            [
                'code' => 'F.08',
                'type' => 'Surat Teguran',
                'description' => 'Komunikasi',
            ],
            [
                'code' => 'F.09',
                'type' => 'Telegram',
                'description' => 'Komunikasi',
            ],
            [
                'code' => 'F.10',
                'type' => 'Yang Berhubungan dengan F',
                'description' => 'Komunikasi',
            ],
            [
                'code' => 'G.01',
                'type' => 'Usulan Pengangkatan Pegawai',
                'description' => 'Personalia/Kepegawaian',
            ],
            [
                'code' => 'G.02',
                'type' => 'Usulan Pemberhentian Pegawai',
                'description' => 'Personalia/Kepegawaian',
            ],
            [
                'code' => 'G.03',
                'type' => 'Usulan Kenaikan/Penyesuaian Golongan',
                'description' => 'Personalia/Kepegawaian',
            ],
            [
                'code' => 'G.04',
                'type' => 'Usulan Perubahan Status Pegawai',
                'description' => 'Personalia/Kepegawaian',
            ],
            [
                'code' => 'G.05',
                'type' => 'Usulan Penetapan Jabatan Akademik',
                'description' => 'Personalia/Kepegawaian',
            ],
            [
                'code' => 'G.06',
                'type' => 'Pengangkatan/Pemberhentian Jab Struktural',
                'description' => 'Personalia/Kepegawaian',
            ],
            [
                'code' => 'G.07',
                'type' => 'Ijin Cuti (Melahirkan/Hamil, Sakit, Tahunan, Naik Haji, dan lain-lain)',
                'description' => 'Personalia/Kepegawaian',
            ],
            [
                'code' => 'G.08',
                'type' => 'Teguran/Peringatan',
                'description' => 'Personalia/Kepegawaian',
            ],
            [
                'code' => 'G.09',
                'type' => 'Daftar Penilaian Pelak. Pekerjaan/Juklak',
                'description' => 'Personalia/Kepegawaian',
            ],
            [
                'code' => 'G.10',
                'type' => 'Pelatihan/Prajabatan/Ujian Dinas',
                'description' => 'Personalia/Kepegawaian',
            ],
            [
                'code' => 'G.11',
                'type' => 'Kartu Pegawai',
                'description' => 'Personalia/Kepegawaian',
            ],
            [
                'code' => 'G.12',
                'type' => 'Mutasi Pegawai',
                'description' => 'Personalia/Kepegawaian',
            ],
            [
                'code' => 'G.13',
                'type' => 'Yang Bersangkutan dengan G',
                'description' => 'Personalia/Kepegawaian',
            ],
            [
                'code' => 'H.01',
                'type' => 'Anggaran',
                'description' => 'Keuangan',
            ],
            [
                'code' => 'H.02',
                'type' => 'Honorarium',
                'description' => 'Keuangan',
            ],
            [
                'code' => 'H.03',
                'type' => 'Biaya Kerja Lembur',
                'description' => 'Keuangan',
            ],
            [
                'code' => 'H.04',
                'type' => 'Surat Perintah Jalan',
                'description' => 'Keuangan',
            ],
            [
                'code' => 'H.05',
                'type' => 'Uang Kuliah/Praktikum',
                'description' => 'Keuangan',
            ],
            [
                'code' => 'H.06',
                'type' => 'Keringanan Uang Kuliah',
                'description' => 'Keuangan',
            ],
            [
                'code' => 'H.07',
                'type' => 'Setoran Pembayaran',
                'description' => 'Keuangan',
            ],
            [
                'code' => 'H.08',
                'type' => 'Perbaikan/Pemeliharaan Gedung/Kendaraan',
                'description' => 'Keuangan',
            ],
            [
                'code' => 'H.09',
                'type' => 'Dana Bantuan Pemerintah/Dana Rutin',
                'description' => 'Keuangan',
            ],
            [
                'code' => 'H.10',
                'type' => 'Ganti Rugi',
                'description' => 'Keuangan',
            ],
            [
                'code' => 'H.11',
                'type' => 'Laporan Keuangan',
                'description' => 'Keuangan',
            ],
            [
                'code' => 'H.12',
                'type' => 'Iuran BKS-PTIS/BM-PTSI',
                'description' => 'Keuangan',
            ],
            [
                'code' => 'H.13',
                'type' => 'Yang Berhubungan dengan H',
                'description' => 'Keuangan',
            ],
            [
                'code' => 'I.01',
                'type' => 'Meubelair',
                'description' => 'Perbekalan',
            ],
            [
                'code' => 'I.02',
                'type' => 'Mesin Tulis/Pengganda',
                'description' => 'Perbekalan',
            ],
            [
                'code' => 'I.03',
                'type' => 'Kendaraan Roda Dua',
                'description' => 'Perbekalan',
            ],
            [
                'code' => 'I.04',
                'type' => 'Kendaraan Roda Empat',
                'description' => 'Perbekalan',
            ],
            [
                'code' => 'I.05',
                'type' => 'Alat-alat Elektronik',
                'description' => 'Perbekalan',
            ],
            [
                'code' => 'I.06',
                'type' => 'Alat-alat Laboratorium',
                'description' => 'Perbekalan',
            ],
            [
                'code' => 'I.07',
                'type' => 'Guadng/Aula/Ruangan/Bangunan',
                'description' => 'Perbekalan',
            ],
            [
                'code' => 'I.08',
                'type' => 'Pesawat Telepon/Air/Listrik',
                'description' => 'Perbekalan',
            ],
            [
                'code' => 'I.09',
                'type' => 'Pemancar',
                'description' => 'Perbekalan',
            ],
            [
                'code' => 'I.10',
                'type' => 'Toga/Pakaian Seragam',
                'description' => 'Perbekalan',
            ],
            [
                'code' => 'I.11',
                'type' => 'Distribusi/Pengadaan Barang',
                'description' => 'Perbekalan',
            ],
            [
                'code' => 'I.12',
                'type' => 'Perawatan Kendaraan',
                'description' => 'Perbekalan',
            ],
            [
                'code' => 'I.13',
                'type' => 'Perawatan Inventaris Laboratorium',
                'description' => 'Perbekalan',
            ],
            [
                'code' => 'I.14',
                'type' => 'Yang Berhubungan dengan I',
                'description' => 'Perbekalan',
            ],
            [
                'code' => 'J.01',
                'type' => 'Daftar Indeks Surat',
                'description' => 'Tata Usaha',
            ],
            [
                'code' => 'J.02',
                'type' => 'Daftar Alamat',
                'description' => 'Tata Usaha',
            ],
            [
                'code' => 'J.03',
                'type' => 'Blanko Formulir',
                'description' => 'Tata Usaha',
            ],
            [
                'code' => 'J.04',
                'type' => 'Undangan',
                'description' => 'Tata Usaha',
            ],
            [
                'code' => 'J.05',
                'type' => 'Cap Stempel',
                'description' => 'Tata Usaha',
            ],
            [
                'code' => 'J.06',
                'type' => 'Surat Pengantar',
                'description' => 'Tata Usaha',
            ],
            [
                'code' => 'J.07',
                'type' => 'Kuisioner',
                'description' => 'Tata Usaha',
            ],
            [
                'code' => 'J.08',
                'type' => 'Yang Berhubungan dengan J',
                'description' => 'Tata Usaha',
            ],
            [
                'code' => 'K.01',
                'type' => 'Press Release',
                'description' => 'Humas',
            ],
            [
                'code' => 'K.02',
                'type' => 'Spanduk/Plakat',
                'description' => 'Humas',
            ],
            [
                'code' => 'K.03',
                'type' => 'Pameran',
                'description' => 'Humas',
            ],
            [
                'code' => 'K.04',
                'type' => 'Konferensi Press',
                'description' => 'Humas',
            ],
            [
                'code' => 'K.05',
                'type' => 'Iklan/Promosi',
                'description' => 'Humas',
            ],
            [
                'code' => 'K.06',
                'type' => 'Yang Berhubungan dengan K',
                'description' => 'Humas',
            ],
            [
                'code' => 'L.01',
                'type' => 'Milad/Dies',
                'description' => 'Umum',
            ],
            [
                'code' => 'L.02',
                'type' => 'Data Fakultas',
                'description' => 'Umum',
            ],
            [
                'code' => 'L.03',
                'type' => 'Peraturan-peraturan',
                'description' => 'Umum',
            ],
            [
                'code' => 'L.04',
                'type' => 'Tanah',
                'description' => 'Umum',
            ],
            [
                'code' => 'L.05',
                'type' => 'Kepanitiaan',
                'description' => 'Umum',
            ],
            [
                'code' => 'L.06',
                'type' => 'Pemilihan Dekan',
                'description' => 'Umum',
            ],
            [
                'code' => 'L.07',
                'type' => 'Upacara',
                'description' => 'Umum',
            ],
            [
                'code' => 'L.08',
                'type' => 'Ucapan Terima Kasih',
                'description' => 'Umum',
            ],
            [
                'code' => 'L.09',
                'type' => 'Olah Raga',
                'description' => 'Umum',
            ],
            [
                'code' => 'L.10',
                'type' => 'Studi Tour',
                'description' => 'Umum',
            ],
            [
                'code' => 'L.11',
                'type' => 'Angkutan',
                'description' => 'Umum',
            ],
            [
                'code' => 'L.12',
                'type' => 'Libur',
                'description' => 'Umum',
            ],
            [
                'code' => 'L.13',
                'type' => 'Tropy/Plakat/Vandel/Cinderamata',
                'description' => 'Umum',
            ],
            [
                'code' => 'L.14',
                'type' => 'Pemakaian Izin Ruangan',
                'description' => 'Umum',
            ],
            [
                'code' => 'L.15',
                'type' => 'Kesehatan',
                'description' => 'Umum',
            ],
            [
                'code' => 'L.16',
                'type' => 'Kunjungan',
                'description' => 'Umum',
            ],
            [
                'code' => 'L.17',
                'type' => 'Tanah',
                'description' => 'Yang Berhubungan dengan L',
            ],
            [
                'code' => 'M.01',
                'type' => 'Daftar Mahasiswa',
                'description' => 'Kemahasiswaan',
            ],
            [
                'code' => 'M.02',
                'type' => 'Mahasiswa Asing',
                'description' => 'Kemahasiswaan',
            ],
            [
                'code' => 'M.03',
                'type' => 'Mahasiswa Teladan',
                'description' => 'Kemahasiswaan',
            ],
            [
                'code' => 'M.04',
                'type' => 'Mutasi',
                'description' => 'Kemahasiswaan',
            ],
            [
                'code' => 'M.05',
                'type' => 'Pekan Taaruf Mahasiswa',
                'description' => 'Kemahasiswaan',
            ],
            [
                'code' => 'M.06',
                'type' => 'Beasiswa',
                'description' => 'Kemahasiswaan',
            ],
            [
                'code' => 'M.07',
                'type' => 'Pindah Universitas',
                'description' => 'Kemahasiswaan',
            ],
            [
                'code' => 'M.08',
                'type' => 'Skorsing Mahasiswa',
                'description' => 'Kemahasiswaan',
            ],
            [
                'code' => 'M.09',
                'type' => 'Data Nilai Akademik',
                'description' => 'Kemahasiswaan',
            ],
            [
                'code' => 'M.10',
                'type' => 'Surat Keterangan Mahasiswa',
                'description' => 'Kemahasiswaan',
            ],
            [
                'code' => 'M.11',
                'type' => 'Alumni',
                'description' => 'Kemahasiswaan',
            ],
            [
                'code' => 'M.12',
                'type' => 'Syarat-syarat Calon Mahasiswa',
                'description' => 'Kemahasiswaan',
            ],
            [
                'code' => 'M.13',
                'type' => 'PMB',
                'description' => 'Kemahasiswaan',
            ],
            [
                'code' => 'M.14',
                'type' => 'Resimen Mahasiswa',
                'description' => 'Kemahasiswaan',
            ],
            [
                'code' => 'M.15',
                'type' => 'Yang Berhubungan dengan M',
                'description' => 'Kemahasiswaan',
            ]
        ]);
    }
}
