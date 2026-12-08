<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Gender;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        $male = Gender::firstOrCreate(['name' => 'Мужской']);
        $female = Gender::firstOrCreate(['name' => 'Женский']);

        $kazakhstan = Country::firstOrCreate(['name' => 'Казахстан']);
        $usa = Country::firstOrCreate(['name' => 'США']);

        $drama = Category::firstOrCreate([
            'name' => 'Драма',
            'parent_id' => null,
        ]);

        $comedy = Category::firstOrCreate([
            'name' => 'Комедия',
            'parent_id' => null,
        ]);

        $users = [];

        $userData = [
            [
                'fio' => 'Айдана Тестовая',
                'birthday' => '2000-05-12',
                'gender_id' => $female->id,
                'email' => 'aidana.test@example.test',
            ],
            [
                'fio' => 'Александр Тестовый',
                'birthday' => '1998-11-03',
                'gender_id' => $male->id,
                'email' => 'alex.test@example.test',
            ],
        ];

        foreach ($userData as $data) {
            $user = User::withTrashed()->firstOrCreate(
                ['email' => $data['email']],
                [
                    'fio' => $data['fio'],
                    'birthday' => $data['birthday'],
                    'gender_id' => $data['gender_id'],
                    'password' => 'password',
                ]
            );

            if ($user->trashed()) {
                $user->restore();
            }

            $users[] = $user;
        }

        $filmData = [
            [
                'name' => 'Тестовый фильм: Путь домой',
                'country_id' => $kazakhstan->id,
                'duration' => 110,
                'year_of_issue' => 2022,
                'age' => 12,
                'link_img' => 'https://example.com/poster-1.jpg',
                'link_kinopoisk' => 'https://www.kinopoisk.ru/',
                'link_video' => 'https://example.com/video-1',
                'categories' => [$drama->id],
            ],
            [
                'name' => 'Тестовый фильм: Большая комедия',
                'country_id' => $usa->id,
                'duration' => 95,
                'year_of_issue' => 2023,
                'age' => 6,
                'link_img' => 'https://example.com/poster-2.jpg',
                'link_kinopoisk' => null,
                'link_video' => 'https://example.com/video-2',
                'categories' => [$comedy->id],
            ],
        ];

        $films = [];

        foreach ($filmData as $data) {
            $categoryIds = $data['categories'];
            unset($data['categories']);

            $film = Film::withTrashed()->firstOrCreate(
                [
                    'name' => $data['name'],
                    'country_id' => $data['country_id'],
                ],
                $data
            );

            if ($film->trashed()) {
                $film->restore();
            }

            $film->categories()->syncWithoutDetaching($categoryIds);
            $films[] = $film;
        }

        $reviewData = [
            [
                'film_id' => $films[0]->id,
                'user_id' => $users[0]->id,
                'message' => 'Хороший тестовый фильм, понравился сюжет.',
                'is_approved' => true,
            ],
            [
                'film_id' => $films[1]->id,
                'user_id' => $users[1]->id,
                'message' => 'Тестовый отзыв ожидает одобрения.',
                'is_approved' => false,
            ],
        ];

        foreach ($reviewData as $data) {
            $review = Review::withTrashed()->firstOrCreate(
                [
                    'film_id' => $data['film_id'],
                    'user_id' => $data['user_id'],
                    'message' => $data['message'],
                ],
                ['is_approved' => $data['is_approved']]
            );

            if ($review->trashed()) {
                $review->restore();
            }
        }

        Rating::updateOrCreate(
            ['film_id' => $films[0]->id, 'user_id' => $users[0]->id],
            ['ball' => 9]
        );

        Rating::updateOrCreate(
            ['film_id' => $films[1]->id, 'user_id' => $users[1]->id],
            ['ball' => 7]
        );
    }
}
