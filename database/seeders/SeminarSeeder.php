<?php

namespace Database\Seeders;

use App\Models\Seminar;
use App\Models\User;
use Illuminate\Database\Seeder;

class SeminarSeeder extends Seeder
{
    public function run(): void
    {
        $panitiaIds = User::where('role', 'panitia')->pluck('id')->toArray();

        $seminars = [
            [
                'title'       => 'Seminar AI dan Machine Learning untuk Masa Depan',
                'description' => 'Seminar ini membahas perkembangan kecerdasan buatan dan machine learning, mulai dari konsep dasar hingga implementasi di dunia nyata. Peserta akan mendapatkan wawasan tentang tren terkini dan peluang karir di bidang AI.',
                'speaker'     => 'Dr. Ahmad Fauzi, M.Kom',
                'location'    => 'Aula Utama Gedung A Lt. 3',
                'date'        => now()->addDays(14)->format('Y-m-d'),
                'start_time'  => '08:00',
                'end_time'    => '12:00',
                'quota'       => 100,
                'status'      => 'open',
                'category'    => 'teknologi',
                'poster'      => 'https://images.unsplash.com/photo-1620712943543-bcc4688e7485?w=600&auto=format&fit=crop&q=80',
                'created_by'  => $panitiaIds[0],
            ],
            [
                'title'       => 'Workshop Digital Marketing dan E-Commerce 2024',
                'description' => 'Workshop intensif tentang strategi pemasaran digital, optimasi media sosial, SEO, dan membangun toko online yang sukses. Cocok untuk mahasiswa yang ingin memulai bisnis online.',
                'speaker'     => 'Hendra Wijaya, S.E., MBA',
                'location'    => 'Ruang Seminar B Lantai 2',
                'date'        => now()->addDays(21)->format('Y-m-d'),
                'start_time'  => '09:00',
                'end_time'    => '15:00',
                'quota'       => 60,
                'status'      => 'open',
                'category'    => 'bisnis',
                'poster'      => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=600&auto=format&fit=crop&q=80',
                'created_by'  => $panitiaIds[1],
            ],
            [
                'title'       => 'Seminar Kesehatan Mental Mahasiswa di Era Digital',
                'description' => 'Membahas tantangan kesehatan mental yang dihadapi mahasiswa di era digital, strategi coping yang efektif, dan pentingnya work-life balance. Sesi tanya jawab bersama psikolog berpengalaman.',
                'speaker'     => 'dr. Sarah Amalia, Sp.KJ',
                'location'    => 'Auditorium Kampus',
                'date'        => now()->addDays(7)->format('Y-m-d'),
                'start_time'  => '13:00',
                'end_time'    => '16:00',
                'quota'       => 150,
                'status'      => 'open',
                'category'    => 'kesehatan',
                'poster'      => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600&auto=format&fit=crop&q=80',
                'created_by'  => $panitiaIds[2],
            ],
            [
                'title'       => 'Seminar Cybersecurity: Melindungi Data di Era Digital',
                'description' => 'Seminar mendalam tentang keamanan siber, ancaman terkini, dan cara melindungi data pribadi maupun organisasi. Materi meliputi ethical hacking, enkripsi, dan best practices keamanan.',
                'speaker'     => 'Ir. Baskoro Adi, CEH, CISSP',
                'location'    => 'Lab Komputer Gedung C',
                'date'        => now()->addDays(28)->format('Y-m-d'),
                'start_time'  => '08:30',
                'end_time'    => '12:30',
                'quota'       => 50,
                'status'      => 'open',
                'category'    => 'teknologi',
                'poster'      => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=600&auto=format&fit=crop&q=80',
                'created_by'  => $panitiaIds[0],
            ],
            [
                'title'       => 'Peluang Karir di Bidang Hukum Bisnis Internasional',
                'description' => 'Diskusi panel dengan praktisi hukum bisnis internasional tentang tren hukum global, peluang karir, dan kompetensi yang dibutuhkan untuk berkarir di bidang hukum bisnis.',
                'speaker'     => 'Prof. Dr. Mardiana, S.H., LL.M',
                'location'    => 'Ruang Konferensi Rektorat',
                'date'        => now()->addDays(35)->format('Y-m-d'),
                'start_time'  => '10:00',
                'end_time'    => '13:00',
                'quota'       => 80,
                'status'      => 'draft',
                'category'    => 'hukum',
                'poster'      => 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?w=600&auto=format&fit=crop&q=80',
                'created_by'  => $panitiaIds[1],
            ],
            [
                'title'       => 'Entrepreneurship: Dari Ide ke Startup Sukses',
                'description' => 'Belajar dari pengalaman nyata para founder startup Indonesia. Materi mencakup validasi ide, membangun MVP, mencari pendanaan, dan skalabilitas bisnis.',
                'speaker'     => 'Kevin Alamsyah - Founder TechStartup.id',
                'location'    => 'Hall Lantai 1 Gedung B',
                'date'        => now()->subDays(7)->format('Y-m-d'),
                'start_time'  => '09:00',
                'end_time'    => '17:00',
                'quota'       => 75,
                'status'      => 'closed',
                'category'    => 'bisnis',
                'poster'      => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=600&auto=format&fit=crop&q=80',
                'created_by'  => $panitiaIds[1],
            ],
        ];

        foreach ($seminars as $seminarData) {
            Seminar::create($seminarData);
        }

        $this->command->info('✅ Seminars seeded: ' . count($seminars) . ' seminars');
    }
}
