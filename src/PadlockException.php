<?php

declare(strict_types=1);

namespace Lelectrolux\Padlock;

use Exception;

final class PadlockException extends Exception
{
    public static function passwordIsNotSet(): self
    {
        return new self('Password is not configured.');
    }
}
