<?php

// PHP rejects property names starting with a NUL byte, and a leading "\x01"
// is its own escape marker. Keys are stored with a single "\x01" prefix when
// they start with NUL or "\x01", and unescaped whenever they are handed back
// to PureScript. Ordinary keys keep their exact name, so objects built by
// other FFI files (JSON decoding) stay compatible.
$_fo_key = function ($k) {
    $s = (string) $k;
    return $s !== '' && ($s[0] === "\0" || $s[0] === "\x01") ? "\x01" . $s : $s;
};

$_fo_plain = function ($k) {
    $s = (string) $k;
    return $s !== '' && $s[0] === "\x01" ? \substr($s, 1) : $s;
};

$_copyST = function ($m) {
    return function () use ($m) {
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

$_fmapObject = function ($m0, $f) use (&$_fmapObject) {
    $m = new \stdClass();
    foreach ($m0 as $k => $v) {
        $m->$k = $f($v);
    }
    return $m;
};

$_mapWithKey = function ($m0, $f) use (&$_mapWithKey, $_fo_plain) {
    $m = new \stdClass();
    foreach ($m0 as $k => $v) {
        $m->$k = $f($_fo_plain($k))($v);
    }
    return $m;
};

$_foldM = function ($bind, $f, $mz, $m) use (&$_foldM, $_fo_plain) {
    $acc = $mz;
    foreach ($m as $k => $v) {
        $g = function ($z) use ($f, $k, $v, $_fo_plain) {
            return $f($z)($_fo_plain($k))($v);
        };
        $acc = $bind($acc)($g);
    }
    return $acc;
};

$_foldSCObject = function ($m, $z, $f, $fromMaybe) use (&$_foldSCObject, $_fo_plain) {
    $acc = $z;
    foreach ($m as $k => $v) {
        $maybeR = $f($acc)($_fo_plain($k))($v);
        $r = $fromMaybe(null)($maybeR);
        if ($r === null) {
            return $acc;
        } else {
            $acc = $r;
        }
    }
    return $acc;
};

$all = function ($f, $m) use (&$all, $_fo_plain) {
    foreach ($m as $k => $v) {
        if (!$f($_fo_plain($k))($v)) {
            return false;
        }
    }
    return true;
};

$size = function ($m) {
    $s = 0;
    foreach ($m as $k => $v) {
        $s++;
    }
    return $s;
};

$_lookup = function ($no, $yes, $k, $m) use (&$_lookup, $_fo_key) {
    $ek = $_fo_key($k);
    if (\is_array($m)) {
        return \array_key_exists($ek, $m) ? $yes($m[$ek]) : $no;
    }
    return property_exists($m, $ek) ? $yes($m->$ek) : $no;
};

$_lookupST = function ($no, $yes, $k, $m) use (&$_lookupST, $_fo_key) {
    return function () use ($no, $yes, $k, $m, $_fo_key) {
        $ek = $_fo_key($k);
        if (\is_array($m)) {
            return \array_key_exists($ek, $m) ? $yes($m[$ek]) : $no;
        }
        return property_exists($m, $ek) ? $yes($m->$ek) : $no;
    };
};

$toArrayWithKey = function ($f, $m) use (&$toArrayWithKey, $_fo_plain) {
    $r = [];
    foreach ($m as $k => $v) {
        $r[] = $f($_fo_plain($k))($v);
    }
    return $r;
};

$keys = function ($m) use ($_fo_plain) {
    $r = [];
    foreach ($m as $k => $v) {
        $r[] = $_fo_plain($k);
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
