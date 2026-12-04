<?php

declare(strict_types=1);

function translate(string $text): string
{
  $out = [];
  foreach (preg_split('/ /', $text) as $word) {
    if (preg_match('/^([aeiou]|xr|yt|ay)/', $word)) {
      $out[] = $word."ay";
    } elseif (preg_match('/^([^aeiou]?qu|[^aeiou][^aeiouy]*)(y?)(.*)/', $word, $matches)) {
      $out[] = $matches[2].$matches[3].$matches[1]."ay";
    }
  }
  return join(' ', $out);
}
