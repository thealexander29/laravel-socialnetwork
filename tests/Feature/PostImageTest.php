<?php

namespace Tests\Feature;

use App\Models\PostImage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Testing\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PostImageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_a_post_image_can_be_stored_by_auth_user(): void
    {
        $this->withoutExceptionHandling();
        $image = File::create('test_image.jpg');
        $data = [
            'image' => $image,
        ];
        $response = $this->actingAsUser()->postJson($this->getPostImageStoreUri(), $data);
        $response->assertCreated();
        $this->assertDatabaseCount(self::POST_IMAGES_DATABASE, 1);
        $postImage = PostImage::query()->first();
        $response->assertExactJson([
            'data' => $this->makeJsonPostImage($postImage),
        ]);
    }

    public function test_a_post_image_cannot_be_stored_by_guest(): void
    {
        $image = File::create('test_image.jpg');
        $data = [
            'image' => $image,
        ];
        $response = $this->postJson($this->getPostImageStoreUri(), $data);
        $response->assertUnauthorized();
        $this->assertDatabaseCount(self::POST_IMAGES_DATABASE, 0);
    }

    public function test_a_post_image_with_empty_data_cannot_be_stored(): void
    {
        $response = $this->actingAsUser()->postJson($this->getPostImageStoreUri());
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'image',
        ]);
        $this->assertDatabaseCount(self::POST_IMAGES_DATABASE, 0);
    }

    public function test_a_post_image_with_empty_image_cannot_be_stored(): void
    {
        $data = [
            'image' => '',
        ];
        $response = $this->actingAsUser()->postJson($this->getPostImageStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('image');
        $this->assertDatabaseCount(self::POST_IMAGES_DATABASE, 0);
    }

    public function test_a_post_image_with_invalid_type_of_image_cannot_be_stored(): void
    {
        $data = [
            'image' => 123,
        ];
        $response = $this->actingAsUser()->postJson($this->getPostImageStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('image');
        $this->assertDatabaseCount(self::POST_IMAGES_DATABASE, 0);
    }
}
