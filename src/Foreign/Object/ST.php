<?php

// See Foreign/Object.php: keys that PHP cannot store as property names (a
// leading NUL byte or a leading escape marker) are stored with a "\x01"
// prefix.
$_fo_key = function($k) {
    $s = (string)$k;
    return ($s !== '' && ($s[0] === "\0" || $s[0] === "\x01")) ? "\x01" . $s : $s;
};

$new = function() {
    return new \stdClass();
};

$peekImpl = function($just, $nothing, $k, $m) use (&$peekImpl, $_fo_key) {
    return function() use ($just, $nothing, $k, $m, $_fo_key) {
        $ek = $_fo_key($k);
        return property_exists($m, $ek) ? $just($m->$ek) : $nothing;
    };
};

$poke = function($k, $v, $m) use ($_fo_key) {
    return function() use ($k, $v, $m, $_fo_key) {
        $m->{$_fo_key($k)} = $v;
        return $m;
    };
};

$delete = function($k, $m) use ($_fo_key) {
    return function() use ($k, $m, $_fo_key) {
        unset($m->{$_fo_key($k)});
        return $m;
    };
};

$exports['new'] = $new;
$exports['peekImpl'] = $peekImpl;
$exports['poke'] = $poke;
$exports['delete'] = $delete;
return $exports;
