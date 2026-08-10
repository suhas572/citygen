<?php

namespace App\Support\Rbac;

final class AdminRole
{
    public const SUPER_ADMIN = 'super-admin';

    public const ADMIN = 'admin';

    public const MODERATOR = 'moderator';

    public const GOVERNMENT_ADMIN = 'government-admin';

    public const DEPARTMENT_ADMIN = 'department-admin';

    public const OFFICER = 'officer';

    public const SUPPORT = 'support';

    public const ANALYTICS_VIEWER = 'analytics-viewer';

    /**
     * @return list<string>
     */
    public static function all(): array
    {
        return [
            self::SUPER_ADMIN,
            self::ADMIN,
            self::MODERATOR,
            self::GOVERNMENT_ADMIN,
            self::DEPARTMENT_ADMIN,
            self::OFFICER,
            self::SUPPORT,
            self::ANALYTICS_VIEWER,
        ];
    }
}
