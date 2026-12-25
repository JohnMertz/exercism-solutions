<?php

declare(strict_types=1);

class Series
{
  public $digits = [];

  public function __construct(string $input)
  {
    foreach (str_split($input) as $d) {
      if (($d != "1" && intval($d, 10) == 1) || ($d != 0 && intval($d, 0) == 0)) throw new InvalidArgumentException("$d is not a digit");
      $this->digits[] = intval($d, 10);
    }
  }

  public function largestProduct(int $span): int
  {
    if ($span > sizeof($this->digits) || $span < 0) throw new InvalidArgumentException("invalid span");
    if ($span == 0) return 1;
    [ $largest, $working ] = [ 0 , [] ];
    foreach ($this->digits as $d) {
      $working[] = $d;
      if (sizeof($working) < $span) continue;
      if (sizeof($working) > $span) array_shift($working);
      $largest = max($largest, array_product($working));
    }
    return $largest;
  }
}
