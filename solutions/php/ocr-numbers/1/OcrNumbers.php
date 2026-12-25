<?php

declare(strict_types=1);

function recognize(array $input): string
{
  $chars = [ '   ' => [ '  |' => [ '  |' => 1 ], '|_|' => [ '  |' => 4 ]], ' _ ' => [ ' _|' => [ '|_ ' => 2, ' _|' => 3 ], '|_ ' => [ ' _|' => 5, '|_|' => 6 ], '  |' => [ '  |' => 7 ], '|_|' => [ '|_|' => 8, ' _|' => 9 ], '| |' => [ '|_|' => 0 ] ] ];

  while ($input) {
    $out = (isset($out) ? "$out," : '');
    [ $top, $mid, $bot ] = [ str_split(array_shift($input), 3), str_split(array_shift($input), 3), str_split(array_shift($input), 3) ];
    if (strlen(end($top)) != 3) throw new InvalidArgumentException("columns not multiple of 3");
    if (!array_shift($input)) throw new InvalidArgumentException("rows not multiple of 4");
    for ($i = 0; $i < sizeof($top); $i++) $out .= isset($chars[$top[$i]][$mid[$i]][$bot[$i]]) ? $chars[$top[$i]][$mid[$i]][$bot[$i]] : '?';
  }
  return $out;
}
