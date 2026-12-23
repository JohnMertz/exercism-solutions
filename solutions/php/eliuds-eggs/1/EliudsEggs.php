<?php

declare(strict_types=1);

class EliudsEggs
{
  public function eggCount(int $displayValue): int
  {
    $sum = 0;
    while ($displayValue > 0) {
      $sum += (0b1 & $displayValue);
      $displayValue>>=1;
    }
    return $sum;
  }
}
