<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Facility;
use App\Models\Post;
use App\Models\Program;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

/**
 * Data contoh SchoolHub. Gambar ada di public/images/seed.
 * Jalankan: php artisan migrate:fresh --seed
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Program::query()->delete();
        foreach ([
            ['name' => 'Rekayasa Perangkat Lunak', 'code' => 'RPL', 'description' => 'Belajar membangun aplikasi web, mobile, dan desktop dari analisis kebutuhan sampai peluncuran. Siswa berlatih Laravel, database, serta kerja tim memakai Git.', 'image' => 'seed/program-rpl.svg', 'status' => true],
            ['name' => 'Teknik Komputer dan Jaringan', 'code' => 'TKJ', 'description' => 'Mempelajari perakitan komputer, jaringan LAN dan WAN, administrasi server Linux, serta dasar keamanan siber untuk infrastruktur modern.', 'image' => 'seed/program-tkj.svg', 'status' => true],
            ['name' => 'Desain Komunikasi Visual', 'code' => 'DKV', 'description' => 'Mengasah kreativitas lewat desain grafis, fotografi, branding, dan produksi konten visual untuk media digital maupun cetak.', 'image' => 'seed/program-dkv.svg', 'status' => true],
            ['name' => 'Animasi', 'code' => 'ANM', 'description' => 'Membuat animasi 2D dan 3D, motion graphic, dan video pendek. Siswa mengerjakan proyek cerita dari storyboard sampai rendering akhir.', 'image' => 'seed/program-anm.svg', 'status' => true],
            ['name' => 'Teknik Elektronika', 'code' => 'ELK', 'description' => 'Program ini sedang dipersiapkan. Materinya mencakup rangkaian elektronika, mikrokontroler, dan dasar Internet of Things.', 'image' => 'seed/program-elk.svg', 'status' => false],
        ] as $row) {
            Program::create($row);
        }

        Teacher::query()->delete();
        foreach ([
            ['name' => 'Budi Santoso, S.Kom.', 'position' => 'Ketua Program RPL', 'subject' => 'Pemrograman Web', 'photo' => 'seed/guru-budi.svg', 'bio' => 'Berpengalaman lebih dari sepuluh tahun sebagai web developer sebelum mengajar. Aktif membimbing siswa di lomba kompetensi siswa tingkat kota dan provinsi.'],
            ['name' => 'Siti Rahmawati, M.Pd.', 'position' => 'Wakil Kepala Sekolah Bidang Kurikulum', 'subject' => 'Matematika', 'photo' => 'seed/guru-siti.svg', 'bio' => 'Mengatur penyusunan kurikulum dan jadwal pembelajaran. Dikenal sabar menjelaskan konsep matematika lewat contoh dari dunia teknologi.'],
            ['name' => 'Andi Prasetyo, S.T.', 'position' => 'Guru Produktif TKJ', 'subject' => 'Administrasi Infrastruktur Jaringan', 'photo' => 'seed/guru-andi.svg', 'bio' => 'Pemegang sertifikasi jaringan yang membimbing siswa membangun topologi jaringan nyata di laboratorium sekolah.'],
            ['name' => 'Dewi Lestari, S.Sn.', 'position' => 'Guru Produktif DKV', 'subject' => 'Desain Grafis', 'photo' => 'seed/guru-dewi.svg', 'bio' => 'Lulusan seni rupa yang gemar mengenalkan siswa pada branding dan ilustrasi digital. Karya binaannya sering dipamerkan di pentas seni sekolah.'],
            ['name' => 'Rizky Ramadhan, S.Pd.', 'position' => 'Pembina OSIS', 'subject' => 'Pendidikan Jasmani', 'photo' => 'seed/guru-rizky.svg', 'bio' => 'Pembina OSIS yang mengoordinasi kegiatan olahraga dan class meeting. Menekankan sportivitas dan kerja sama tim.'],
            ['name' => 'Nurul Hidayah, S.Pd.I.', 'position' => 'Guru Pendidikan Agama', 'subject' => 'Pendidikan Agama Islam', 'photo' => 'seed/guru-nurul.svg', 'bio' => 'Membimbing program keagamaan harian seperti dhuha dan tadarus, serta pembentukan karakter siswa.'],
        ] as $row) {
            Teacher::create($row);
        }

        Facility::query()->delete();
        foreach ([
            ['name' => 'Laboratorium Komputer', 'description' => 'Ruang praktik berisi komputer dengan spesifikasi memadai untuk pemrograman, desain, dan pengujian aplikasi. Setiap siswa mendapat satu unit saat praktik.', 'image' => 'seed/facility-lab-komputer.svg'],
            ['name' => 'Laboratorium Jaringan', 'description' => 'Dilengkapi rak server, switch, router, dan perangkat kabel untuk latihan membangun serta mengelola jaringan komputer.', 'image' => 'seed/facility-lab-jaringan.svg'],
            ['name' => 'Studio Multimedia', 'description' => 'Studio untuk produksi foto, video, dan animasi dengan pencahayaan, kamera, dan perangkat penyuntingan.', 'image' => 'seed/facility-studio.svg'],
            ['name' => 'Perpustakaan Digital', 'description' => 'Koleksi buku cetak dan e-book, ruang baca yang tenang, serta akses jurnal dan referensi pemrograman.', 'image' => 'seed/facility-perpustakaan.svg'],
            ['name' => 'Masjid Sekolah', 'description' => 'Tempat shalat berjamaah, dhuha, dan kajian rutin. Menjadi pusat kegiatan keagamaan siswa.', 'image' => 'seed/facility-masjid.svg'],
            ['name' => 'Lapangan Olahraga', 'description' => 'Lapangan serbaguna untuk futsal, basket, dan voli, juga dipakai untuk upacara dan class meeting.', 'image' => 'seed/facility-lapangan.svg'],
        ] as $row) {
            Facility::create($row);
        }

        Activity::query()->delete();
        foreach ([
            ['title' => 'Lomba Coding Antar Kelas', 'description' => 'Kompetisi memecahkan soal algoritma dalam waktu terbatas. Peserta bekerja berpasangan dan dinilai oleh guru produktif RPL.', 'image' => 'seed/activity-lomba-coding.svg', 'activity_date' => '2026-10-17', 'location' => 'Laboratorium Komputer'],
            ['title' => 'Kunjungan Industri ke Bandung', 'description' => 'Siswa mengunjungi perusahaan teknologi untuk melihat langsung alur kerja tim pengembang dan menanyakan karier di dunia industri.', 'image' => 'seed/activity-kunjungan-industri.svg', 'activity_date' => '2026-09-12', 'location' => 'Bandung, Jawa Barat'],
            ['title' => 'Pentas Seni dan Pameran Karya', 'description' => 'Siswa menampilkan musik, tari, dan pameran karya desain serta animasi hasil belajar satu semester.', 'image' => 'seed/activity-pentas-seni.svg', 'activity_date' => '2026-11-21', 'location' => 'Aula Sekolah'],
            ['title' => 'Workshop UI/UX Design', 'description' => 'Pelatihan merancang antarmuka aplikasi mulai dari wireframe sampai prototipe interaktif bersama praktisi desain.', 'image' => 'seed/activity-workshop-uiux.svg', 'activity_date' => '2026-08-29', 'location' => 'Studio Multimedia'],
            ['title' => 'Jumat Bersih Lingkungan', 'description' => 'Seluruh warga sekolah membersihkan kelas dan halaman bersama-sama untuk menumbuhkan kepedulian terhadap lingkungan.', 'image' => 'seed/activity-jumat-bersih.svg', 'activity_date' => '2026-11-06', 'location' => 'Halaman Sekolah'],
            ['title' => 'Class Meeting Semester Ganjil', 'description' => 'Rangkaian lomba olahraga dan permainan antar kelas setelah ujian semester untuk mempererat kebersamaan.', 'image' => 'seed/activity-class-meeting.svg', 'activity_date' => '2026-12-14', 'location' => 'Lapangan Olahraga'],
        ] as $row) {
            Activity::create($row);
        }

        Post::query()->delete();
        foreach ([
            ['title' => 'Siswa RPL Raih Juara 1 LKS Tingkat Kota', 'excerpt' => 'Tim RPL SMK Informatika Pesat membawa pulang juara pertama dalam Lomba Kompetensi Siswa bidang web technologies.', 'content' => 'Tim RPL SMK Informatika Pesat berhasil meraih juara pertama dalam Lomba Kompetensi Siswa tingkat kota untuk bidang web technologies. Peserta mengerjakan proyek aplikasi web lengkap dalam waktu dua hari.

Keberhasilan ini tidak lepas dari latihan intensif di laboratorium komputer dan bimbingan guru produktif. Para siswa berlatih memakai Laravel, database, dan Git setiap pekan.

Pemenang akan mewakili kota pada tingkat provinsi bulan depan. Sekolah mengucapkan selamat dan berterima kasih atas dukungan orang tua.', 'image' => 'seed/post-juara-lks.svg', 'author' => 'Humas Sekolah', 'published_at' => '2026-11-28', 'status' => true],
            ['title' => 'Pendaftaran Peserta Didik Baru 2027 Dibuka', 'excerpt' => 'Pendaftaran PPDB tahun ajaran 2027/2028 resmi dibuka. Calon siswa dapat memilih empat program keahlian.', 'content' => 'Sekolah resmi membuka pendaftaran peserta didik baru untuk tahun ajaran 2027/2028. Calon siswa dapat memilih salah satu dari empat program keahlian yang tersedia.

Pendaftaran dilakukan secara daring maupun datang langsung ke sekretariat. Berkas yang diperlukan meliputi ijazah atau surat keterangan lulus, kartu keluarga, dan pas foto.

Informasi jadwal seleksi dan biaya akan diumumkan melalui halaman blog ini.', 'image' => 'seed/post-ppdb.svg', 'author' => 'Panitia PPDB', 'published_at' => '2026-11-20', 'status' => true],
            ['title' => 'Tips Belajar Pemrograman untuk Pemula', 'excerpt' => 'Mulai belajar coding tidak harus rumit. Berikut langkah sederhana yang bisa dicoba siswa baru.', 'content' => 'Mulailah dari konsep dasar seperti variabel, percabangan, dan perulangan. Jangan terburu-buru mempelajari framework sebelum memahami bahasanya.

Biasakan membuat proyek kecil, misalnya daftar tugas atau kalkulator. Dari proyek kecil, kita belajar menyelesaikan masalah nyata.

Terakhir, rajin membaca kode orang lain dan bertanya saat bingung. Belajar bersama teman membuat prosesnya lebih menyenangkan.', 'image' => 'seed/post-tips-belajar.svg', 'author' => 'Budi Santoso, S.Kom.', 'published_at' => '2026-11-12', 'status' => true],
            ['title' => 'Kunjungan Industri: Belajar Langsung dari Dunia Kerja', 'excerpt' => 'Siswa kelas XI mengunjungi perusahaan teknologi di Bandung dan bertemu langsung dengan tim pengembang.', 'content' => 'Siswa kelas XI mengikuti kunjungan industri ke sebuah perusahaan teknologi di Bandung. Mereka melihat ruang kerja tim, alur pengembangan produk, dan proses pengujian.

Dalam sesi tanya jawab, para praktisi membagikan pengalaman dan tips menyiapkan portofolio. Siswa juga mendapat gambaran keterampilan yang dibutuhkan industri.

Kegiatan ini menjadi bagian dari kerja sama sekolah dengan dunia usaha.', 'image' => 'seed/post-kunjungan.svg', 'author' => 'Humas Sekolah', 'published_at' => '2026-09-15', 'status' => true],
            ['title' => 'Pembaruan Laboratorium Jaringan', 'excerpt' => 'Laboratorium jaringan kini memiliki perangkat baru untuk praktik routing, switching, dan keamanan.', 'content' => 'Laboratorium jaringan sekolah menerima perangkat baru berupa switch, router, dan rak server. Perangkat ini dipakai siswa TKJ untuk praktik routing, switching, dan konfigurasi keamanan dasar.

Dengan peralatan baru, siswa dapat membangun topologi yang mendekati kondisi di perusahaan.', 'image' => 'seed/post-lab-jaringan.svg', 'author' => 'Andi Prasetyo, S.T.', 'published_at' => '2026-10-05', 'status' => true],
            ['title' => 'Jumat Bersih Tumbuhkan Karakter Peduli Lingkungan', 'excerpt' => 'Setiap Jumat pagi seluruh warga sekolah membersihkan kelas dan halaman bersama.', 'content' => 'Kegiatan Jumat Bersih diikuti seluruh siswa dan guru. Mereka membersihkan kelas, menyapu halaman, dan merapikan taman.

Kegiatan rutin ini diharapkan menumbuhkan rasa memiliki terhadap lingkungan sekolah dan membiasakan hidup bersih.', 'image' => 'seed/post-jumat-bersih.svg', 'author' => 'OSIS', 'published_at' => '2026-11-07', 'status' => false],
        ] as $row) {
            Post::create($row);
        }
    }
}
