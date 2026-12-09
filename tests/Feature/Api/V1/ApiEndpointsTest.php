<?php

namespace Tests\Feature\Api\V1;

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Gender;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiEndpointsTest extends TestCase
{
    use RefreshDatabase;

    private Gender $gender;
    private Country $country;

    protected function setUp(): void
    {
        parent::setUp();

        $this->gender = Gender::factory()->create(['name' => 'Женский']);
        $this->country = Country::factory()->create(['name' => 'Казахстан']);
    }

    private function makeUser(string $email = 'api@example.test'): User
    {
        return User::create([
            'fio' => 'API Test User',
            'birthday' => '2000-01-15',
            'gender_id' => $this->gender->id,
            'email' => $email,
            'password' => 'secret123',
        ]);
    }

    private function makeFilm(): Film
    {
        return Film::create([
            'name' => 'API Test Film',
            'country_id' => $this->country->id,
            'duration' => 100,
            'year_of_issue' => 2020,
            'age' => 12,
            'link_img' => null,
            'link_kinopoisk' => null,
            'link_video' => 'https://example.test/video',
        ]);
    }

    private function tokenFor(User $user): string
    {
        return $user->createToken('feature-test')->plainTextToken;
    }

    public function test_get_films_supports_filters_pagination_and_sorting(): void
    {
        $film = $this->makeFilm();

        $category = Category::factory()->create(['name' => 'Drama']);
        $film->categories()->attach($category);

        $this->getJson('/api/v1/films?size=1&sortBy=year&sortDir=desc&country='.$this->country->id)
            ->assertOk()
            ->assertJsonPath('page', 1)
            ->assertJsonPath('size', 1)
            ->assertJsonPath('total', 1)
            ->assertJsonPath('films.0.id', $film->id);
    }

    public function test_get_film_by_id(): void
    {
        $film = $this->makeFilm();

        $this->getJson('/api/v1/films/'.$film->id)
            ->assertOk()
            ->assertJsonPath('id', $film->id)
            ->assertJsonPath('country.name', 'Казахстан');
    }

    public function test_get_categories(): void
    {
        Category::factory()->create(['name' => 'Drama']);

        $this->getJson('/api/v1/categories')
            ->assertOk()
            ->assertJsonStructure(['categories' => [['id', 'name', 'parentCategory', 'filmCount']]]);
    }

    public function test_get_countries(): void
    {
        $this->getJson('/api/v1/countries')
            ->assertOk()
            ->assertJsonStructure(['countries' => [['id', 'name', 'filmCount']]]);
    }

    public function test_get_genders(): void
    {
        $this->getJson('/api/v1/genders')
            ->assertOk()
            ->assertJsonStructure(['genders' => [['id', 'name']]]);
    }

    public function test_get_only_approved_reviews_for_film(): void
    {
        $film = $this->makeFilm();
        $user = $this->makeUser();

        Review::create([
            'film_id' => $film->id,
            'user_id' => $user->id,
            'message' => 'Approved review',
            'is_approved' => true,
        ]);

        Review::create([
            'film_id' => $film->id,
            'user_id' => $user->id,
            'message' => 'Waiting review',
            'is_approved' => false,
        ]);

        $this->getJson('/api/v1/films/'.$film->id.'/reviews')
            ->assertOk()
            ->assertJsonCount(1, 'reviews')
            ->assertJsonPath('reviews.0.message', 'Approved review');
    }

    public function test_signup_creates_user_and_token(): void
    {
        $this->postJson('/api/v1/auth/signup', [
            'fio' => 'New API User',
            'email' => 'new-api@example.test',
            'password' => 'secret123',
            'birthday' => '2001-04-15',
            'gender_id' => $this->gender->id,
        ])
            ->assertCreated()
            ->assertJsonStructure(['status', 'token', 'id', 'fio']);

        $this->assertDatabaseHas('users', ['email' => 'new-api@example.test']);
    }

    public function test_signin_returns_token_for_valid_credentials(): void
    {
        $this->makeUser();

        $this->postJson('/api/v1/auth/signin', [
            'email' => 'api@example.test',
            'password' => 'secret123',
        ])
            ->assertOk()
            ->assertJsonStructure(['status', 'token', 'id', 'fio'])
            ->assertJsonPath('status', 'success');
    }

    public function test_signin_returns_401_for_wrong_password(): void
    {
        $this->makeUser();

        $this->postJson('/api/v1/auth/signin', [
            'email' => 'api@example.test',
            'password' => 'wrong123',
        ])
            ->assertUnauthorized()
            ->assertJson([
                'status' => 'invalid',
                'message' => 'Wrong email or password',
            ]);
    }

    public function test_signout_revokes_current_token(): void
    {
        $user = $this->makeUser();
        $token = $this->tokenFor($user);

        $this->withToken($token)
            ->postJson('/api/v1/auth/signout')
            ->assertOk()
            ->assertJson(['status' => 'success']);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_get_own_user_profile(): void
    {
        $user = $this->makeUser();

        $this->withToken($this->tokenFor($user))
            ->getJson('/api/v1/users/'.$user->id)
            ->assertOk()
            ->assertJsonPath('id', $user->id)
            ->assertJsonStructure(['gender', 'reviewCount', 'ratingCount']);
    }

    public function test_update_own_profile(): void
    {
        $user = $this->makeUser();

        $this->withToken($this->tokenFor($user))
            ->putJson('/api/v1/users', [
                'fio' => 'Updated API User',
                'email' => $user->email,
                'birthday' => '2002-02-02',
                'gender_id' => $this->gender->id,
            ])
            ->assertOk()
            ->assertJson(['status' => 'success']);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'fio' => 'Updated API User',
        ]);
    }

    public function test_delete_own_user_account(): void
    {
        $user = $this->makeUser();

        $this->withToken($this->tokenFor($user))
            ->deleteJson('/api/v1/users')
            ->assertNoContent();

        $this->assertSoftDeleted('users', ['id' => $user->id]);
    }

    public function test_create_review_for_own_user(): void
    {
        $user = $this->makeUser();
        $film = $this->makeFilm();

        $this->withToken($this->tokenFor($user))
            ->postJson('/api/v1/users/'.$user->id.'/reviews', [
                'film_id' => $film->id,
                'message' => 'Very good test film!',
            ])
            ->assertCreated()
            ->assertJsonPath('film.id', $film->id)
            ->assertJsonPath('is_approved', 0);
    }

    public function test_list_own_reviews(): void
    {
        $user = $this->makeUser();
        $film = $this->makeFilm();

        Review::create([
            'film_id' => $film->id,
            'user_id' => $user->id,
            'message' => 'My test review',
            'is_approved' => false,
        ]);

        $this->withToken($this->tokenFor($user))
            ->getJson('/api/v1/users/'.$user->id.'/reviews')
            ->assertOk()
            ->assertJsonCount(1, 'reviews')
            ->assertJsonPath('reviews.0.film.id', $film->id);
    }

    public function test_delete_own_review(): void
    {
        $user = $this->makeUser();
        $film = $this->makeFilm();

        $review = Review::create([
            'film_id' => $film->id,
            'user_id' => $user->id,
            'message' => 'My test review',
            'is_approved' => false,
        ]);

        $this->withToken($this->tokenFor($user))
            ->deleteJson('/api/v1/users/'.$user->id.'/reviews/'.$review->id)
            ->assertNoContent();

        $this->assertSoftDeleted('reviews', ['id' => $review->id]);
    }

    public function test_create_rating(): void
    {
        $user = $this->makeUser();
        $film = $this->makeFilm();

        $this->withToken($this->tokenFor($user))
            ->postJson('/api/v1/users/'.$user->id.'/ratings', [
                'film_id' => $film->id,
                'ball' => 5,
            ])
            ->assertCreated()
            ->assertJsonPath('score', 5)
            ->assertJsonPath('film.id', $film->id);
    }

    public function test_list_own_ratings(): void
    {
        $user = $this->makeUser();
        $film = $this->makeFilm();

        Rating::create([
            'film_id' => $film->id,
            'user_id' => $user->id,
            'ball' => 4,
        ]);

        $this->withToken($this->tokenFor($user))
            ->getJson('/api/v1/users/'.$user->id.'/ratings')
            ->assertOk()
            ->assertJsonCount(1, 'ratings')
            ->assertJsonPath('ratings.0.score', 4);
    }

    public function test_delete_own_rating(): void
    {
        $user = $this->makeUser();
        $film = $this->makeFilm();

        $rating = Rating::create([
            'film_id' => $film->id,
            'user_id' => $user->id,
            'ball' => 4,
        ]);

        $this->withToken($this->tokenFor($user))
            ->deleteJson('/api/v1/users/'.$user->id.'/ratings/'.$rating->id)
            ->assertNoContent();

        $this->assertDatabaseMissing('ratings', ['id' => $rating->id]);
    }
}