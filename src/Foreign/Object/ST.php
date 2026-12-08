<?php

// See Foreign/Object.php: keys that PHP cannot store as property names (a
// leading NUL byte or a leading escape marker) are stored with a "\x01"
// prefix.
$new = function () {
    return new \stdClass();
};

$peekImpl = function ($just, $nothing, $k, $m) {
    return function () use ($just, $nothing, $k, $m) {
        $ek = ($k !== '' && ($k[0] === "\0" || $k[0] === "\x01")) ? "\x01" . $k : $k;
        if (isset($m->$ek)) {
            return $just($m->$ek);
        }
        return \property_exists($m, $ek) ? $just($m->$ek) : $nothing;
    };
};

$poke = function ($k, $v, $m) {
    return function () use ($k, $v, $m) {
        $ek = ($k !== '' && ($k[0] === "\0" || $k[0] === "\x01")) ? "\x01" . $k : $k;
        $m->$ek = $v;
        return $m;
    };
};

$delete = function ($k, $m) {
    return function () use ($k, $m) {
        $ek = ($k !== '' && ($k[0] === "\0" || $k[0] === "\x01")) ? "\x01" . $k : $k;
        unset($m->$ek);
        return $m;
    };
};

$exports['new'] = $new;
$exports['peekImpl'] = $peekImpl;
$exports['poke'] = $poke;
$exports['delete'] = $delete;
return $exports;
