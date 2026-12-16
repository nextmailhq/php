<?php

declare(strict_types=1);

namespace Nextmail\Constants;

final class NotificationKinds
{
    public const WORKSPACE_INVITATION = 'workspace-invitation';
    public const HELD_MAIL = 'held-mail';

    public static function values(): array
    {
        return [self::WORKSPACE_INVITATION, self::HELD_MAIL];
    }
}
