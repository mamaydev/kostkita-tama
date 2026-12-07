<?php

namespace Tests\Unit\Services;

use App\Services\WebpImageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class WebpImageServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_jpeg_is_converted_to_a_downscaled_webp_file(): void
    {
        $stored = app(WebpImageService::class)->store(
            UploadedFile::fake()->image('landscape.jpg', 2400, 1200),
            'property-photos/1/1',
        );

        $this->assertSame('image/webp', $stored['mime_type']);
        $this->assertSame(1600, $stored['width']);
        $this->assertSame(800, $stored['height']);
        $this->assertGreaterThan(0, $stored['size_bytes']);
        $this->assertStringStartsWith('property-photos/1/1/', $stored['path']);
        $this->assertStringEndsWith('.webp', $stored['path']);
        Storage::disk('public')->assertExists($stored['path']);

        $dimensions = getimagesize(Storage::disk('public')->path($stored['path']));
        $this->assertSame([1600, 800], [$dimensions[0], $dimensions[1]]);
        $this->assertSame('image/webp', $dimensions['mime']);
    }

    public function test_small_images_are_not_upscaled(): void
    {
        $stored = app(WebpImageService::class)->store(
            UploadedFile::fake()->image('small.png', 640, 480),
            'room-photos/1/1',
        );

        $this->assertSame(640, $stored['width']);
        $this->assertSame(480, $stored['height']);
    }

    public function test_portrait_images_keep_their_aspect_ratio(): void
    {
        $stored = app(WebpImageService::class)->store(
            UploadedFile::fake()->image('portrait.jpg', 1200, 2400),
            'room-photos/1/1',
        );

        $this->assertSame(800, $stored['width']);
        $this->assertSame(1600, $stored['height']);
    }

    public function test_webp_and_png_inputs_are_accepted(): void
    {
        $service = app(WebpImageService::class);

        $webp = $service->store(UploadedFile::fake()->image('input.webp', 300, 200), 'photos');
        $png = $service->store(UploadedFile::fake()->image('input.png', 300, 200), 'photos');

        $this->assertSame('image/webp', $webp['mime_type']);
        $this->assertSame('image/webp', $png['mime_type']);
        $this->assertSame([300, 200], [$webp['width'], $webp['height']]);
    }

    public function test_jpeg_exif_orientation_is_applied_before_resizing(): void
    {
        $file = UploadedFile::fake()->createWithContent('rotated.jpg', $this->jpegWithOrientation(6));

        $this->assertSame(6, exif_read_data($file->getRealPath())['Orientation'] ?? null);

        $stored = app(WebpImageService::class)->store($file, 'property-photos/1/1');

        $this->assertSame(400, $stored['width']);
        $this->assertSame(800, $stored['height']);
    }

    public function test_invalid_content_is_rejected(): void
    {
        $this->expectException(ValidationException::class);

        app(WebpImageService::class)->store(
            UploadedFile::fake()->createWithContent('not-an-image.jpg', 'plain text'),
            'photos',
        );
    }

    public function test_images_above_the_input_dimension_limit_are_rejected(): void
    {
        try {
            app(WebpImageService::class)->store(
                UploadedFile::fake()->image('panorama.png', 6001, 1),
                'photos',
            );
            $this->fail('Expected oversized image to be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('photos', $exception->errors());
        }

        $this->assertCount(0, Storage::disk('public')->allFiles());
    }

    private function jpegWithOrientation(int $orientation): string
    {
        $image = imagecreatetruecolor(800, 400);
        $this->assertNotFalse($image);
        imagefilledrectangle(
            $image,
            0,
            0,
            799,
            399,
            (int) imagecolorallocate($image, 200, 100, 50),
        );

        ob_start();
        imagejpeg($image);
        $jpeg = (string) ob_get_clean();
        imagedestroy($image);

        $tiff = "II\x2A\x00\x08\x00\x00\x00";
        $tiff .= pack('v', 1);
        $tiff .= pack('v', 0x0112);
        $tiff .= pack('v', 3);
        $tiff .= pack('V', 1);
        $tiff .= pack('v', $orientation)."\x00\x00";
        $tiff .= pack('V', 0);
        $exif = "Exif\x00\x00".$tiff;
        $segment = "\xFF\xE1".pack('n', strlen($exif) + 2).$exif;

        return substr($jpeg, 0, 2).$segment.substr($jpeg, 2);
    }
}
