<?php
declare(strict_types=1);

namespace Foreign\Object\Unsafe;

// See Foreign/Object.php: keys that PHP cannot store as property names are
// stored with a "\x01" prefix and must be escaped on access.
function escapeKey(string $k): string
{
    return $k !== '' && ($k[0] === "\0" || $k[0] === "\x01") ? "\x01" . $k : $k;
}

function unsafeIndex(object|array $m, string $k): mixed
{
    $ek = escapeKey($k);
    return \is_array($m) ? $m[$ek] : $m->{$ek};
}
