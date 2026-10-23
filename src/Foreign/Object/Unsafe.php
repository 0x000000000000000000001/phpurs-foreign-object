<?php

// See Foreign/Object.php: keys that PHP cannot store as property names are
// stored with a "\x01" prefix and must be escaped on access.
$_fo_key = function ($k) {
    $s = (string) $k;
    return $s !== '' && ($s[0] === "\0" || $s[0] === "\x01") ? "\x01" . $s : $s;
};

$unsafeIndex = function ($m, $k) use (&$unsafeIndex, $_fo_key) {
    $ek = $_fo_key($k);
    return \is_array($m) ? $m[$ek] : $m->{$ek};
};

$exports['unsafeIndex'] = $unsafeIndex;
return $exports;
