<?php

declare(strict_types=1);

class SpiralMatrix
{
  public function draw(int $n): array
  {
    [ $x, $y, $ret ] = [ -1, 0, array_fill(0, $n, array_fill(0, $n, 0))];
    for ($i = 1; $i <= $n*$n; $i++) {
      if (isset($ret[$y][$x+1]) && $ret[$y][$x+1] == 0 && (!isset($ret[$y-1][$x]) || $ret[$y-1][$x] != 0)) $x++;
      elseif (isset($ret[$y+1][$x]) && $ret[$y+1][$x] == 0) $y++;
      elseif (isset($ret[$y][$x-1]) && $ret[$y][$x-1] == 0) $x--;
      else $y--;
      $ret[$y][$x] = $i;
    }
    return $ret;
  }
}
