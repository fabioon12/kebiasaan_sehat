<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Habit;

class HabitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
   $habits = [
            [
                'name' => 'Bangun Pagi',
                'slug' => 'bangun-pagi',
                'description' => 'Membiasakan diri bangun pagi agar tubuh lebih segar dan siap menjalani aktivitas.',
                'icon' => 'sunrise',
                'is_active' => true,
                'sort_order' => 1,
                'start_time' => '04:00:00',
                'end_time' => '05:00:00',
            ],
            [
                'name' => 'Beribadah',
                'slug' => 'beribadah',
                'description' => 'Melaksanakan ibadah sesuai agama dan kepercayaan masing-masing.',
                'icon' => 'heart',
                'is_active' => true,
                'sort_order' => 2,
                'start_time' => '05:00:00',
                'end_time' => '21:00:00',
            ],
            [
                'name' => 'Berolahraga',
                'slug' => 'berolahraga',
                'description' => 'Melakukan aktivitas fisik secara rutin untuk menjaga kesehatan tubuh.',
                'icon' => 'bike',
                'is_active' => true,
                'sort_order' => 3,
                'start_time' => '05:00:00',
                'end_time' => '08:00:00',
            ],
            [
                'name' => 'Makan Sehat dan Bergizi',
                'slug' => 'makan-sehat-dan-bergizi',
                'description' => 'Mengonsumsi makanan sehat dan bergizi seimbang.',
                'icon' => 'apple',
                'is_active' => true,
                'sort_order' => 4,
                'start_time' => '06:00:00',
                'end_time' => '20:00:00',
            ],
            [
                'name' => 'Gemar Belajar',
                'slug' => 'gemar-belajar',
                'description' => 'Meluangkan waktu untuk belajar dan mengembangkan pengetahuan.',
                'icon' => 'book-open',
                'is_active' => true,
                'sort_order' => 5,
                'start_time' => '07:00:00',
                'end_time' => '20:00:00',
            ],
            [
                'name' => 'Bermasyarakat',
                'slug' => 'bermasyarakat',
                'description' => 'Membangun kepedulian dan berpartisipasi dalam lingkungan masyarakat.',
                'icon' => 'users',
                'is_active' => true,
                'sort_order' => 6,
                'start_time' => '07:00:00',
                'end_time' => '19:00:00',
            ],
            [
                'name' => 'Tidur Cepat',
                'slug' => 'tidur-cepat',
                'description' => 'Membiasakan tidur tepat waktu agar tubuh mendapatkan istirahat cukup.',
                'icon' => 'moon',
                'is_active' => true,
                'sort_order' => 7,
                'start_time' => '19:00:00',
                'end_time' => '21:00:00',
            ],
        ];

        foreach ($habits as $habit) {
            Habit::updateOrCreate(
                ['slug' => $habit['slug']],
                $habit
            );
        }
    }
}
