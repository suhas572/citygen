<?php

namespace App\Contracts\Storage;

interface ObjectStorageGateway
{
    public function disk(): string;

    public function put(string $path, mixed $contents, array $options = []): bool;

    public function delete(string $path): bool;

    public function temporaryUrl(string $path, int $minutes = 15): string;

    public function publicUrl(string $path): string;
}
