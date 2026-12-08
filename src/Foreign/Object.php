<?php

// PHP rejects property names starting with a NUL byte, and a leading "\x01"
// is its own escape marker. Keys are stored with a single "\x01" prefix when
// they start with NUL or "\x01", and unescaped whenever they are handed back
// to PureScript. Ordinary keys keep their exact name, so objects built by
// other FFI files (JSON decoding) stay compatible.
$_copyST = function ($m) {
    return function () use ($m) {
        if ($m instanceof \stdClass) {
            return clone $m;
        }
        $r = new \stdClass();
        foreach ($m as $k => $v) {
            $r->$k = $v;
        }
        return $r;
    };
};

$empty = new \stdClass();

$runST = function ($f) {
    return $f();
};

$_fmapObject = function ($m0, $f) {
    $m = new \stdClass();
    foreach ($m0 as $k => $v) {
        $m->$k = $f($v);
    }
    return $m;
};

$_mapWithKey = function ($m0, $f) {
    $m = new \stdClass();
    foreach ($m0 as $k => $v) {
        $s = (string) $k;
        $pk = ($s !== '' && $s[0] === "\x01") ? \substr($s, 1) : $s;
        $m->$k = $f($pk, $v);
    }
    return $m;
};

$_foldM = function ($bind, $f, $mz, $m) {
    $acc = $mz;
    if ($bind === ($GLOBALS['Data_Function_applyFlipped'] ?? null)) {
        foreach ($m as $k => $v) {
            $s = (string) $k;
            $pk = ($s !== '' && $s[0] === "\x01") ? \substr($s, 1) : $s;
            $acc = $f($acc, $pk, $v);
        }
        return $acc;
    }
    foreach ($m as $k => $v) {
        $s = (string) $k;
        $pk = ($s !== '' && $s[0] === "\x01") ? \substr($s, 1) : $s;
        $acc = $bind($acc, function ($z) use ($f, $pk, $v) {
            return $f($z, $pk, $v);
        });
    }
    return $acc;
};

$_foldSCObject = function ($m, $z, $f, $fromMaybe) {
    $acc = $z;
    foreach ($m as $k => $v) {
        $s = (string) $k;
        $pk = ($s !== '' && $s[0] === "\x01") ? \substr($s, 1) : $s;
        $maybeR = $f($acc, $pk, $v);
        $r = $fromMaybe(null, $maybeR);
        if ($r === null) {
            return $acc;
        }
        $acc = $r;
    }
    return $acc;
};

$all = function ($f, $m) {
    foreach ($m as $k => $v) {
        $s = (string) $k;
        $pk = ($s !== '' && $s[0] === "\x01") ? \substr($s, 1) : $s;
        if (!$f($pk, $v)) {
            return false;
        }
    }
    return true;
};

$size = function ($m) {
    return \count(\is_array($m) ? $m : (array) $m);
};

$_lookup = function ($no, $yes, $k, $m) {
    $ek = ($k !== '' && ($k[0] === "\0" || $k[0] === "\x01")) ? "\x01" . $k : $k;
    if (\is_object($m)) {
        if (isset($m->$ek)) {
            return $yes($m->$ek);
        }
        return \property_exists($m, $ek) ? $yes($m->$ek) : $no;
    }
    return \array_key_exists($ek, $m) ? $yes($m[$ek]) : $no;
};

$_lookupST = function ($no, $yes, $k, $m) {
    return function () use ($no, $yes, $k, $m) {
        $ek = ($k !== '' && ($k[0] === "\0" || $k[0] === "\x01")) ? "\x01" . $k : $k;
        if (\is_object($m)) {
            if (isset($m->$ek)) {
                return $yes($m->$ek);
            }
            return \property_exists($m, $ek) ? $yes($m->$ek) : $no;
        }
        return \array_key_exists($ek, $m) ? $yes($m[$ek]) : $no;
    };
};

$toArrayWithKey = function ($f, $m) {
    $r = [];
    foreach ($m as $k => $v) {
        $s = (string) $k;
        $pk = ($s !== '' && $s[0] === "\x01") ? \substr($s, 1) : $s;
        $r[] = $f($pk, $v);
    }
    return $r;
};

$keys = function ($m) {
    $r = [];
    foreach ($m as $k => $_) {
        $s = (string) $k;
        $r[] = ($s !== '' && $s[0] === "\x01") ? \substr($s, 1) : $s;
    }
    return $r;
};

$exports['_copyST'] = $_copyST;
$exports['empty'] = $empty;
$exports['runST'] = $runST;
$exports['_fmapObject'] = $_fmapObject;
$exports['_mapWithKey'] = $_mapWithKey;
$exports['_foldM'] = $_foldM;
$exports['_foldSCObject'] = $_foldSCObject;
$exports['all'] = $all;
$exports['size'] = $size;
$exports['_lookup'] = $_lookup;
$exports['_lookupST'] = $_lookupST;
$exports['toArrayWithKey'] = $toArrayWithKey;
$exports['keys'] = $keys;
return $exports;
