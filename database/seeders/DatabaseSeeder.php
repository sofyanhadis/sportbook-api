<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Court;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $sportTypes = ['Futsal', 'Badminton', 'Basket', 'Mini Soccer', 'Tenis'];
        $statuses = ['pending', 'confirmed', 'cancelled'];
        $customers = ['Andi Pratama', 'Budi Santoso', 'Citra Lestari', 'Dimas Anggara', 'Eka Saputra', 'Fajar Nugroho'];

        // 1. Buat 15 Data Lapangan (Courts)
        $courts = [];
        for ($i = 1; $i <= 15; $i++) {
            $sport = $sportTypes[array_rand($sportTypes)];
            $courts[] = Court::create([
                'name' => "Lapangan {$sport} {$i}",
                'sport_type' => $sport,
                'hourly_rate' => rand(8, 25) * 10000, // 80.000 - 250.000
                'is_active' => true,
            ]);
        }

        // 2. Buat 25 Data Pemesanan (Bookings) berelasi ke Courts
        for ($j = 1; $j <= 25; $j++) {
            $selectedCourt = $courts[array_rand($courts)];
            $duration = rand(1, 3);

            Booking::create([
                'court_id' => $selectedCourt->id,
                'customer_name' => $customers[array_rand($customers)],
                'customer_phone' => '0812' . rand(10000000, 99999999),
                'booking_date' => now()->addDays(rand(1, 14))->format('Y-m-d'),
                'start_time' => sprintf('%02d:00', rand(8, 21)),
                'duration_hours' => $duration,
                'total_price' => $selectedCourt->hourly_rate * $duration,
                'status' => $statuses[array_rand($statuses)],
            ]);
        }
    }
}