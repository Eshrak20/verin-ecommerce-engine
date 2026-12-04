<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class UpdateProfileTest extends TestCase
{
    use DatabaseMigrations;

    public function test_guest_cannot_update_profile_with_form_data(): void
    {
        $this->post('/api/v1/auth/update-profile', ['name' => 'Changed'], $this->apiHeaders())
            ->assertUnauthorized()->assertJsonPath('success', false)->assertJsonPath('message', 'Unauthenticated.');

        $this->assertDatabaseCount('users', 0);
    }

    public function test_invalid_bearer_token_cannot_update_profile(): void
    {
        $this->withToken('invalid-token')->post('/api/v1/auth/update-profile', ['name' => 'Changed'], $this->apiHeaders())
            ->assertUnauthorized()->assertJsonPath('code', 401);
    }

    public function test_api_token_is_required(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/v1/auth/update-profile', ['name' => 'Changed'])
            ->assertUnauthorized()->assertJsonPath('success', false);
    }

    public function test_user_can_update_own_profile_and_myprofile_returns_the_updated_data(): void
    {
        $user = User::factory()->create(['name' => 'Old Name']);
        $other = User::factory()->create(['name' => 'Other Customer']);
        $this->withToken($user->createToken('customer')->plainTextToken);
        $fields = [
            'name' => 'Updated Customer', 'phone' => '01712345678',
            'date_of_birth' => '1995-02-12', 'gender' => 'male',
            'address_line_1' => 'House 10', 'address_line_2' => 'Road 5',
            'city' => 'Dhaka', 'state' => 'Dhaka', 'postal_code' => '1207', 'country' => 'Bangladesh',
        ];

        $this->post('/api/v1/auth/update-profile', $fields, $this->apiHeaders())
            ->assertOk()->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Profile updated successfully.')
            ->assertJsonPath('data.user.id', $user->id)
            ->assertJsonPath('data.user.name', 'Updated Customer')
            ->assertJsonPath('data.user.profile.phone', '01712345678')
            ->assertJsonPath('data.user.profile.avatar_url', null)
            ->assertJsonMissingPath('data.user.password');

        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Updated Customer', 'email' => $user->email]);
        $this->assertDatabaseHas('users', ['id' => $other->id, 'name' => 'Other Customer']);
        unset($fields['name'], $fields['date_of_birth']);
        $this->assertSame('1995-02-12', $user->profile()->sole()->date_of_birth->toDateString());
        $this->assertDatabaseHas('user_profiles', ['user_id' => $user->id, ...$fields]);
        $this->getJson('/api/v1/auth/myprofile', $this->apiHeaders())
            ->assertOk()->assertJsonPath('data.user.name', 'Updated Customer')
            ->assertJsonPath('data.user.profile.city', 'Dhaka');
    }

    public function test_partial_update_preserves_omitted_fields_and_can_clear_nullable_fields(): void
    {
        $user = User::factory()->create(['name' => 'Customer']);
        $profile = $user->profile()->create(['phone' => '01700000000', 'city' => 'Dhaka', 'country' => 'Bangladesh']);
        Sanctum::actingAs($user);

        $this->postJson('/api/v1/auth/update-profile', ['city' => 'Chattogram', 'phone' => null], $this->apiHeaders())
            ->assertOk()->assertJsonPath('data.user.profile.phone', null)
            ->assertJsonPath('data.user.profile.city', 'Chattogram');

        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Customer']);
        $this->assertDatabaseHas('user_profiles', [
            'id' => $profile->id, 'user_id' => $user->id, 'phone' => null,
            'city' => 'Chattogram', 'country' => 'Bangladesh',
        ]);
        $this->assertDatabaseCount('user_profiles', 1);
    }

    public function test_avatar_upload_replaces_the_old_managed_photo_only_after_success(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('avatars/old.jpg', 'old photo');
        $user = User::factory()->create();
        $user->profile()->create(['avatar' => 'avatars/old.jpg']);
        Sanctum::actingAs($user);

        $response = $this->post('/api/v1/auth/update-profile', [
            'avatar' => UploadedFile::fake()->image('new.png'),
        ], $this->apiHeaders());

        $response->assertOk();
        $path = $user->profile()->sole()->avatar;
        Storage::disk('public')->assertExists($path);
        Storage::disk('public')->assertMissing('avatars/old.jpg');
        $response->assertJsonPath('data.user.profile.avatar', $path)
            ->assertJsonPath('data.user.profile.avatar_url', Storage::disk('public')->url($path));
        $this->getJson('/api/v1/auth/myprofile', $this->apiHeaders())
            ->assertJsonPath('data.user.profile.avatar_url', Storage::disk('public')->url($path));
    }

    public function test_failed_update_rolls_back_name_and_preserves_old_photo_and_removes_new_upload(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('avatars/old.jpg', 'old photo');
        $user = User::factory()->create(['name' => 'Original']);
        $user->profile()->create(['avatar' => 'avatars/old.jpg']);
        Sanctum::actingAs($user);
        UserProfile::saving(function (): void {
            throw new \RuntimeException('Simulated profile save failure');
        });

        try {
            $this->post('/api/v1/auth/update-profile', [
                'name' => 'Changed', 'avatar' => UploadedFile::fake()->image('new.jpg'),
            ], $this->apiHeaders())->assertInternalServerError()
                ->assertJsonPath('message', 'Unable to update your profile. Please try again.')
                ->assertJsonPath('success', false);

            $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Original']);
            $this->assertDatabaseHas('user_profiles', ['user_id' => $user->id, 'avatar' => 'avatars/old.jpg']);
            Storage::disk('public')->assertExists('avatars/old.jpg');
            $this->assertSame(['avatars/old.jpg'], Storage::disk('public')->allFiles('avatars'));
        } finally {
            UserProfile::flushEventListeners();
        }
    }

    #[DataProvider('invalidProfileData')]
    public function test_invalid_fields_return_422_and_leave_profile_unchanged(array $data, string $field): void
    {
        $user = User::factory()->create(['name' => 'Original']);
        Sanctum::actingAs($user);

        $this->postJson('/api/v1/auth/update-profile', $data, $this->apiHeaders())
            ->assertUnprocessable()->assertJsonPath('success', false)
            ->assertJsonStructure(['data' => ['errors' => [$field]]]);

        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Original', 'email' => $user->email]);
        $this->assertDatabaseCount('user_profiles', 0);
    }

    public static function invalidProfileData(): array
    {
        return [
            'empty request' => [[], 'profile'],
            'empty name' => [['name' => ' '], 'name'],
            'long name' => [['name' => str_repeat('x', 256)], 'name'],
            'invalid phone type' => [['phone' => ['017']], 'phone'],
            'long phone' => [['phone' => str_repeat('1', 31)], 'phone'],
            'invalid date format' => [['date_of_birth' => '12/02/1995'], 'date_of_birth'],
            'future birth date' => [['date_of_birth' => '2999-01-01'], 'date_of_birth'],
            'long gender' => [['gender' => str_repeat('x', 31)], 'gender'],
            'long address' => [['address_line_1' => str_repeat('x', 256)], 'address_line_1'],
            'long city' => [['city' => str_repeat('x', 256)], 'city'],
            'long postal code' => [['postal_code' => str_repeat('1', 31)], 'postal_code'],
            'protected email' => [['name' => 'Changed', 'email' => 'new@example.com'], 'email'],
            'protected password' => [['password' => 'changed-password'], 'password'],
            'protected roles' => [['roles' => ['Super Admin']], 'roles'],
            'protected status' => [['is_active' => true], 'is_active'],
            'protected verification' => [['email_verified_at' => '2026-01-01'], 'email_verified_at'],
            'another user id' => [['name' => 'Changed', 'user_id' => 999], 'user_id'],
            'protected metadata' => [['metadata' => ['admin' => true]], 'metadata'],
        ];
    }

    public function test_non_image_and_oversized_avatar_are_rejected(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->post('/api/v1/auth/update-profile', [
            'avatar' => UploadedFile::fake()->create('file.pdf', 10, 'application/pdf'),
        ], $this->apiHeaders())->assertUnprocessable()->assertJsonPath('data.errors.avatar.0', 'The profile photo must be an image.');
        $this->post('/api/v1/auth/update-profile', [
            'avatar' => UploadedFile::fake()->image('huge.jpg')->size(5121),
        ], $this->apiHeaders())->assertUnprocessable()->assertJsonPath('data.errors.avatar.0', 'The profile photo must be 5 MB or smaller.');

        $this->assertDatabaseCount('user_profiles', 0);
        Storage::disk('public')->assertEmpty();
    }

    public function test_name_only_update_does_not_create_an_empty_profile(): void
    {
        $user = User::factory()->create(['name' => 'Original']);
        Sanctum::actingAs($user);

        $this->postJson('/api/v1/auth/update-profile', ['name' => 'Updated'], $this->apiHeaders())
            ->assertOk()->assertJsonPath('data.user.name', 'Updated')->assertJsonPath('data.user.profile', null);

        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Updated']);
        $this->assertDatabaseCount('user_profiles', 0);
    }

    public function test_login_and_myprofile_keep_external_avatar_urls(): void
    {
        $user = User::factory()->create(['password' => 'password']);
        $user->profile()->create(['avatar' => 'https://images.example.com/customer.jpg']);

        $this->postJson('/api/v1/auth/login', ['email' => $user->email, 'password' => 'password'], $this->apiHeaders())
            ->assertOk()->assertJsonPath('data.user.profile.avatar_url', 'https://images.example.com/customer.jpg');
        Sanctum::actingAs($user);
        $this->getJson('/api/v1/auth/myprofile', $this->apiHeaders())
            ->assertOk()->assertJsonPath('data.user.profile.avatar_url', 'https://images.example.com/customer.jpg');
    }

    /** @return array<string, string> */
    private function apiHeaders(): array
    {
        return ['api_token' => config('services.api.token')];
    }

    /**
     * Only migrate profile dependencies because the legacy footer cleanup does not support SQLite.
     *
     * @return array<string, mixed>
     */
    protected function migrateFreshUsing(): array
    {
        return ['--path' => [
            'database/migrations/0001_01_01_000000_create_users_table.php',
            'database/migrations/2026_10_06_093626_create_personal_access_tokens_table.php',
            'database/migrations/2026_10_06_093647_create_user_profiles_table.php',
            'database/migrations/2026_10_08_110428_add_is_active_to_users_table.php',
        ]];
    }
}
