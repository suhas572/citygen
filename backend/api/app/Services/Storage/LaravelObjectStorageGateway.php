<?php

namespace App\Services\Storage;

use App\Contracts\Storage\ObjectStorageGateway;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class LaravelObjectStorageGateway implements ObjectStorageGateway
{
    public function __construct(
        private readonly string $diskName,
    ) {}

    public function disk(): string
    {
        return $this->diskName;
    }

    public function put(string $path, mixed $contents, array $options = []): bool
    {
        return $this->filesystem()->put($path, $contents, $options);
    }

    public function delete(string $path): bool
    {
        return $this->filesystem()->delete($path);
    }

    public function temporaryUrl(string $path, int $minutes = 15): string
    {
        $filesystem = $this->filesystem();

        if (! method_exists($filesystem, 'temporaryUrl')) {
            throw new RuntimeException("Disk [{$this->diskName}] does not support temporary URLs.");
        }

        return $filesystem->temporaryUrl($path, now()->addMinutes($minutes));
    }

    public function publicUrl(string $path): string
    {
        return $this->filesystem()->url($path);
    }

    private function filesystem(): Filesystem
    {
        return Storage::disk($this->diskName);
    }
}
