<?php

declare(strict_types=1);

function encode(string $input): string
{
  [ $c, $l, $out ] = [ '', 1, '' ];
  foreach (str_split($input."\0") as $i) {
    if ($i != $c) [ $out, $l, $c ] = [ $out.($l == 1 ? $c : "$l$c"), 1, $i ];
    else $l++;
  }
  return $out;
}

function decode(string $input): string
{
  [ $l, $out ] = [ '', '' ];
  foreach (str_split($input) as $i) {
    if (intval($i, 10)) $l .= $i;
    else [ $out, $l ] = [ $out.str_repeat($i, ($l == '' ? 1 : intval($l, 10))), '' ];
  }
  return $out;
}
