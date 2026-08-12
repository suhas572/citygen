<?php

namespace App\Support\Rbac;

final class AdminPermission
{
    public const ACCESS = 'admin.access';

    public const USERS_VIEW = 'users.view';

    public const USERS_MANAGE = 'users.manage';

    public const USERS_BAN = 'users.ban';

    public const ROLES_VIEW = 'roles.view';

    public const ROLES_MANAGE = 'roles.manage';

    public const AUDIT_VIEW = 'audit.view';

    public const CATEGORIES_MANAGE = 'categories.manage';

    public const REPORTS_VIEW = 'reports.view';

    public const REPORTS_MODERATE = 'reports.moderate';

    public const REPORTS_RESOLVE = 'reports.resolve';

    public const FLAGS_MANAGE = 'flags.manage';

    public const SETTINGS_MANAGE = 'settings.manage';

    public const ANALYTICS_VIEW = 'analytics.view';

    public const GOVERNMENT_VIEW = 'government.view';

    public const GOVERNMENT_MANAGE = 'government.manage';

    /**
     * @return list<string>
     */
    public static function all(): array
    {
        return [
            self::ACCESS,
            self::USERS_VIEW,
            self::USERS_MANAGE,
            self::USERS_BAN,
            self::ROLES_VIEW,
            self::ROLES_MANAGE,
            self::AUDIT_VIEW,
            self::CATEGORIES_MANAGE,
            self::REPORTS_VIEW,
            self::REPORTS_MODERATE,
            self::REPORTS_RESOLVE,
            self::FLAGS_MANAGE,
            self::SETTINGS_MANAGE,
            self::ANALYTICS_VIEW,
            self::GOVERNMENT_VIEW,
            self::GOVERNMENT_MANAGE,
        ];
    }
}
