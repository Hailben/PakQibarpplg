<?php
$c = $f = $k = $r = null;
$show = false;

// ambil GET aman
function get($name){
    return $_GET[$name] ?? null;
}

// dari Celcius
function from_celcius($cel){
    global $c, $f, $k, $r, $show;

    $c = $cel;
    $f = ($cel * 9/5) + 32;
    $k = $cel + 273.15;
    $r = $cel * 4/5;

    $show = true;
}

// dari Fahrenheit
function from_farenheit($far){
    global $c, $f, $k, $r, $show;

    $f = $far;
    $c = ($far - 32) * 5/9;
    $k = $c + 273.15;
    $r = $c * 4/5;

    $show = true;
}

// dari Kelvin
function from_kelvin($kel){
    global $c, $f, $k, $r, $show;

    $k = $kel;
    $c = $kel - 273.15;
    $f = ($c * 9/5) + 32;
    $r = $c * 4/5;

    $show = true;
}

// dari Reamur
function from_reamur($rea){
    global $c, $f, $k, $r, $show;

    $r = $rea;
    $c = $rea * 5/4;
    $f = ($c * 9/5) + 32;
    $k = $c + 273.15;

    $show = true;
}

// proses
if (get('dor') === 'celci' && get('celcius') !== null) {
    from_celcius(get('celcius'));
}

if (get('dor') === 'fare' && get('farenheit') !== null) {
    from_farenheit(get('farenheit'));
}

if (get('dor') === 'kelv' && get('kelvin') !== null) {
    from_kelvin(get('kelvin'));
}

if (get('dor') === 'rea' && get('reamur') !== null) {
    from_reamur(get('reamur'));
}