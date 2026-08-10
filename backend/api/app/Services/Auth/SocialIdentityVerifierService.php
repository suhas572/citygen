<?php

namespace App\Services\Auth;

use App\Contracts\Auth\SocialIdentityVerifier;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;

final class SocialIdentityVerifierService implements SocialIdentityVerifier
{
    public function verify(string $provider, string $idToken): array
    {
        return match ($provider) {
            'google' => $this->verifyGoogle($idToken),
            'apple' => $this->verifyApple($idToken),
            default => throw ValidationException::withMessages([
                'provider' => ['Unsupported social provider.'],
            ]),
        };
    }

    /**
     * @return array{provider_user_id: string, email: ?string, name: ?string}
     */
    private function verifyGoogle(string $idToken): array
    {
        $clientId = config('citygen.auth.google_client_id');

        if (blank($clientId)) {
            throw new HttpException(503, 'Google sign-in is not configured.');
        }

        $response = Http::timeout(10)->get('https://oauth2.googleapis.com/tokeninfo', [
            'id_token' => $idToken,
        ]);

        if (! $response->ok()) {
            throw ValidationException::withMessages([
                'id_token' => ['Invalid Google identity token.'],
            ]);
        }

        $payload = $response->json();

        if (($payload['aud'] ?? null) !== $clientId) {
            throw ValidationException::withMessages([
                'id_token' => ['Google token audience mismatch.'],
            ]);
        }

        return [
            'provider_user_id' => (string) ($payload['sub'] ?? ''),
            'email' => $payload['email'] ?? null,
            'name' => $payload['name'] ?? null,
        ];
    }

    /**
     * @return array{provider_user_id: string, email: ?string, name: ?string}
     */
    private function verifyApple(string $idToken): array
    {
        $clientId = config('citygen.auth.apple_client_id');

        if (blank($clientId)) {
            throw new HttpException(503, 'Apple sign-in is not configured.');
        }

        $segments = explode('.', $idToken);

        if (count($segments) !== 3) {
            throw ValidationException::withMessages([
                'id_token' => ['Invalid Apple identity token.'],
            ]);
        }

        $payload = json_decode(base64_decode(strtr($segments[1], '-_', '+/')), true);

        if (! is_array($payload)) {
            throw ValidationException::withMessages([
                'id_token' => ['Invalid Apple identity token payload.'],
            ]);
        }

        if (($payload['aud'] ?? null) !== $clientId) {
            throw ValidationException::withMessages([
                'id_token' => ['Apple token audience mismatch.'],
            ]);
        }

        if (($payload['exp'] ?? 0) < time()) {
            throw ValidationException::withMessages([
                'id_token' => ['Apple identity token has expired.'],
            ]);
        }

        return [
            'provider_user_id' => (string) ($payload['sub'] ?? ''),
            'email' => $payload['email'] ?? null,
            'name' => null,
        ];
    }
}
