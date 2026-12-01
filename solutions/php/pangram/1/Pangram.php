<?php

declare(strict_types=1);

function isPangram(string $string): bool
{
  $letters = [];
  foreach (str_split($string) as $l) {
    if (ctype_alpha($l)) $letters[strtolower($l)] = 1;
  }
  return sizeof($letters) == 26 ? true : false;
}
