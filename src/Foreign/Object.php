<?php
declare(strict_types=1);

namespace Foreign\Object;

// PHP rejects property names starting with a NUL byte, and a leading "\x01"
// is its own escape marker. Keys are stored with a single "\x01" prefix when
// they start with NUL or "\x01", and unescaped whenever they are handed back
// to PureScript. Ordinary keys keep their exact name, so objects built by
// other FFI files (JSON decoding) stay compatible.
function escapeKey(string $k): string
{
    return $k !== '' && ($k[0] === "\0" || $k[0] === "\x01") ? "\x01" . $k : $k;
}

function unescapeKey(int|string $k): string
{
    $s = (string) $k;
    return $s !== '' && $s[0] === "\x01" ? \substr($s, 1) : $s;
}

function _copyST(mixed $m): \Closure
{
    return static function () use ($m): \stdClass {
        if ($m instanceof \stdClass) {
            return clone $m;
        }
        $r = new \stdClass();
        foreach ($m as $k => $v) {
            $sk = (string) $k;
            $r->$sk = $v;
        }
        return $r;
    };
}

#[\PhpursExport('empty')]
function emptyObject(): \stdClass
{
    return new \stdClass();
}

function runST(callable $f): mixed
{
    return $f();
}

function _fmapObject(object|array $m0, callable $f): \stdClass
{
    $m = new \stdClass();
    foreach ($m0 as $k => $v) {
        $sk = (string) $k;
        $m->$sk = $f($v);
    }
    return $m;
}

function _mapWithKey(object|array $m0, callable $f): \stdClass
{
    $m = new \stdClass();
    foreach ($m0 as $k => $v) {
        $sk = (string) $k;
        $m->$sk = $f(unescapeKey($sk), $v);
    }
    return $m;
}

function _foldM(callable $bind, callable $f, mixed $mz, object|array $m): mixed
{
    $acc = $mz;
    if ($bind === ($GLOBALS['Data_Function_applyFlipped'] ?? null)) {
        foreach ($m as $k => $v) {
            $acc = $f($acc, unescapeKey($k), $v);
        }
        return $acc;
    }
    foreach ($m as $k => $v) {
        $pk = unescapeKey($k);
        $acc = $bind($acc, static fn(mixed $z): mixed => $f($z, $pk, $v));
    }
    return $acc;
}

function _foldSCObject(object|array $m, mixed $z, callable $f, callable $fromMaybe): mixed
{
    $acc = $z;
    foreach ($m as $k => $v) {
        $maybeR = $f($acc, unescapeKey($k), $v);
        $r = $fromMaybe(null, $maybeR);
        if ($r === null) {
            return $acc;
        }
        $acc = $r;
    }
    return $acc;
}

function all(callable $f, object|array $m): bool
{
    foreach ($m as $k => $v) {
        if (!$f(unescapeKey($k), $v)) {
            return false;
        }
    }
    return true;
}

function size(object|array $m): int
{
    return \count(\is_array($m) ? $m : (array) $m);
}

function _lookup(mixed $no, callable $yes, string $k, object|array $m): mixed
{
    $ek = escapeKey($k);
    if (\is_object($m)) {
        if (isset($m->$ek)) {
            return $yes($m->$ek);
        }
        return \property_exists($m, $ek) ? $yes($m->$ek) : $no;
    }
    return \array_key_exists($ek, $m) ? $yes($m[$ek]) : $no;
}

function _lookupST(mixed $no, callable $yes, string $k, object|array $m): \Closure
{
    return static function () use ($no, $yes, $k, $m): mixed {
        $ek = escapeKey($k);
        if (\is_object($m)) {
            if (isset($m->$ek)) {
                return $yes($m->$ek);
            }
            return \property_exists($m, $ek) ? $yes($m->$ek) : $no;
        }
        return \array_key_exists($ek, $m) ? $yes($m[$ek]) : $no;
    };
}

function toArrayWithKey(callable $f, object|array $m): array
{
    $r = [];
    foreach ($m as $k => $v) {
        $r[] = $f(unescapeKey($k), $v);
    }
    return $r;
}

/**
 * @return list<string>
 */
function keys(object|array $m): array
{
    $r = [];
    foreach ($m as $k => $_) {
        $r[] = unescapeKey($k);
    }
    return $r;
}
