<?php
declare(strict_types=1);

namespace Foreign\Object\ST\Unsafe;

function unsafeFreeze(mixed $m): \Closure
{
    return static fn(): mixed => $m;
}
