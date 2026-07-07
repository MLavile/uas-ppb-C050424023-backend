<?php

namespace Database\Seeders;

use App\Models\Notification;
use App\Models\Registration;
use App\Models\Seminar;
use App\Models\User;
use Illuminate\Database\Seeder;

class RegistrationSeeder extends Seeder
{
    public function run(): void
    {
        $mahasiswas = User::where('role', 'mahasiswa')->get();
        $seminars   = Seminar::whereIn('status', ['open', 'closed'])->get();
        $panitia    = User::where('role', 'panitia')->first();

        $notes = [
            'Saya sangat tertarik dengan topik ini dan ingin menambah wawasan.',
            'Topik ini sangat relevan dengan jurusan saya.',
            'Ingin belajar langsung dari pakarnya.',
            'Membutuhkan pengetahuan ini untuk skripsi saya.',
            'Tertarik untuk mendalami bidang ini sebagai karir masa depan.',
        ];

        $count = 0;

        foreach ($seminars as $seminar) {
            $shuffled = $mahasiswas->shuffle()->take(rand(3, 7));

            foreach ($shuffled as $index => $mhs) {
                // Tentukan status berdasarkan posisi
                if ($index < 2) {
                    $status = Registration::STATUS_APPROVED;
                } elseif ($index < 4) {
                    $status = Registration::STATUS_PENDING;
                } else {
                    $status = Registration::STATUS_REJECTED;
                }

                $existing = Registration::where('user_id', $mhs->id)
                    ->where('seminar_id', $seminar->id)
                    ->exists();

                if ($existing) continue;

                $reg = Registration::create([
                    'user_id'          => $mhs->id,
                    'seminar_id'       => $seminar->id,
                    'status'           => $status,
                    'notes'            => $notes[array_rand($notes)],
                    'rejection_reason' => $status === Registration::STATUS_REJECTED
                        ? 'Kuota untuk jalur umum sudah terpenuhi'
                        : null,
                    'approved_by'      => in_array($status, [Registration::STATUS_APPROVED, Registration::STATUS_REJECTED])
                        ? $panitia->id
                        : null,
                    'approved_at'      => $status === Registration::STATUS_APPROVED ? now() : null,
                    'created_at'       => now()->subDays(rand(1, 20)),
                ]);

                // Update counter seminar
                if ($status === Registration::STATUS_APPROVED) {
                    $seminar->increment('registered_count');
                }

                // Buat notifikasi
                if ($status === Registration::STATUS_APPROVED) {
                    Notification::create([
                        'user_id' => $mhs->id,
                        'title'   => 'Pendaftaran Disetujui',
                        'message' => "Selamat! Pendaftaran Anda untuk seminar \"{$seminar->title}\" telah disetujui.",
                        'type'    => Notification::TYPE_REGISTRATION_APPROVED,
                        'is_read' => rand(0, 1),
                        'data'    => ['registration_id' => $reg->id, 'seminar_id' => $seminar->id],
                    ]);
                } elseif ($status === Registration::STATUS_REJECTED) {
                    Notification::create([
                        'user_id' => $mhs->id,
                        'title'   => 'Pendaftaran Ditolak',
                        'message' => "Mohon maaf, pendaftaran Anda untuk seminar \"{$seminar->title}\" tidak dapat disetujui.",
                        'type'    => Notification::TYPE_REGISTRATION_REJECTED,
                        'is_read' => rand(0, 1),
                        'data'    => ['registration_id' => $reg->id, 'seminar_id' => $seminar->id],
                    ]);
                } elseif ($status === Registration::STATUS_PENDING) {
                    Notification::create([
                        'user_id' => $seminar->created_by,
                        'title'   => 'Pendaftaran Baru',
                        'message' => "{$mhs->name} mendaftar ke seminar \"{$seminar->title}\"",
                        'type'    => Notification::TYPE_REGISTRATION_PENDING,
                        'is_read' => false,
                        'data'    => ['registration_id' => $reg->id, 'seminar_id' => $seminar->id],
                    ]);
                }

                $count++;
            }
        }

        $this->command->info("✅ Registrations seeded: {$count} registrations dengan notifikasi");
    }
}
