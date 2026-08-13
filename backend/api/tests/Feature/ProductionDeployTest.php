<?php

it('production deploy scripts and compose stack exist', function () {
    $root = realpath(base_path('../../'));

    $required = [
        'infrastructure/docker/docker-compose.production.yml',
        'infrastructure/docker/api.Dockerfile',
        'infrastructure/docker/Caddyfile',
        'infrastructure/docker/api-entrypoint.sh',
        'infrastructure/scripts/deploy-production.sh',
        'infrastructure/scripts/setup-production-env.sh',
        'infrastructure/scripts/smoke-deploy.sh',
        'infrastructure/scripts/backup-mysql.sh',
        'infrastructure/scripts/restore-mysql-drill.sh',
        'infrastructure/scripts/monitor-health.sh',
        'infrastructure/scripts/build-mobile-release.sh',
        'backend/api/.env.production.example',
    ];

    foreach ($required as $path) {
        expect(file_exists($root.'/'.$path))->toBeTrue("Missing: {$path}");
    }
});
