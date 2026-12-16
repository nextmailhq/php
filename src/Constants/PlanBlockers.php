<?php

declare(strict_types=1);

namespace Nextmail\Constants;

final class PlanBlockers
{
    public const DOMAINS = 'domains';
    public const PEOPLE = 'people';
    public const SENDS = 'sends';
    public const STORAGE = 'storage';
    public const RECEIVED = 'received';

    public static function values(): array
    {
        return [self::DOMAINS, self::PEOPLE, self::SENDS, self::STORAGE, self::RECEIVED];
    }
}
