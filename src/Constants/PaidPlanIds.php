<?php

declare(strict_types=1);

namespace Nextmail\Constants;

final class PaidPlanIds
{
    public const PROFESSIONAL = 'professional';
    public const STARTER = 'starter';
    public const BUSINESS = 'business';
    public const ENTERPRISE = 'enterprise';

    public static function values(): array
    {
        return [self::PROFESSIONAL, self::STARTER, self::BUSINESS, self::ENTERPRISE];
    }
}
