<?php
declare(strict_types=1);

namespace Foreign\Object\ST;

// See Foreign/Object.php: keys that PHP cannot store as property names (a
// leading NUL byte or a leading escape marker) are stored with a "\x01"
// prefix.
function escapeKey(string $k): string
{
    return $k !== '' && ($k[0] === "\0" || $k[0] === "\x01") ? "\x01" . $k : $k;
}

#[\PhpursExport('new')]
function newObject(): \Closure
{
    return static fn(): \stdClass => new \stdClass();
}

function peekImpl(callable $just, mixed $nothing, string $k, object $m): \Closure
{
    return static function () use ($just, $nothing, $k, $m): mixed {
        $ek = escapeKey($k);
        if (isset($m->$ek)) {
            return $just($m->$ek);
        }
        return \property_exists($m, $ek) ? $just($m->$ek) : $nothing;
    };
}

function poke(string $k, mixed $v, object $m): \Closure
{
    return static function () use ($k, $v, $m): object {
        $ek = escapeKey($k);
        $m->$ek = $v;
        return $m;
    };
}

function delete(string $k, object $m): \Closure
{
    return static function () use ($k, $m): object {
        $ek = escapeKey($k);
        unset($m->$ek);
        return $m;
    };
}
