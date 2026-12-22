<?php

declare(strict_types=1);

class WordSearch {

  public $grid = [];

  public function __construct(array $grid) {
    foreach ($grid as $row) $this->grid[] = str_split($row);
  }

  public function search(string $word): ?Result {
    for ($y = 1; $y <= sizeof($this->grid); $y++) {
      for ($x = 1; $x <= sizeof($this->grid[$y-1]); $x++) {
        if ($this->grid[$y-1][$x-1] == substr($word, 0, 1)) {
          if ($this->_check($word, $y, $x, 1, 0)) return new Result(start: new Location(row: $y, column: $x),
            end: new Location (row: $y+strlen($word)-1, column: $x)); // Top-to-bottom
          if ($this->_check($word, $y, $x, -1, 0)) return new Result(start: new Location(row: $y, column: $x),
            end: new Location (row: $y-strlen($word)+1, column: $x)); // Bottom-to-top
          if ($this->_check($word, $y, $x, 0, 1)) return new Result(start: new Location(row: $y, column: $x),
            end: new Location (row: $y, column: $x+strlen($word)-1)); // Left-to-right
          if ($this->_check($word, $y, $x, -1, 1)) return new Result(start: new Location(row: $y, column: $x),
            end: new Location (row: $y-strlen($word)+1, column: $x+strlen($word)-1)); // Bottom-left-to-top-right
          if ($this->_check($word, $y, $x, 1, 1)) return new Result(start: new Location(row: $y, column: $x),
            end: new Location (row: $y+strlen($word)-1, column: $x+strlen($word)-1)); // Top-left-to-bottom-right
          if ($this->_check($word, $y, $x, 0, -1)) return new Result(start: new Location(row: $y, column: $x),
            end: new Location (row: $y, column: $x-strlen($word)+1)); // Right-to-Left
          if ($this->_check($word, $y, $x, -1, -1)) return new Result(start: new Location(row: $y, column: $x),
            end: new Location (row: $y-strlen($word)+1, column: $x-strlen($word)+1)); // Bottom-right-to-top-left
          if ($this->_check($word, $y, $x, 1, -1)) return new Result(start: new Location(row: $y, column: $x),
            end: new Location (row: $y+strlen($word)-1, column: $x-strlen($word)+1)); // Top-right-to-bottom-left
        }
      }
    }
    return null;
  }

  private function _check(string $word, int $y, int $x, int $movey = 0, int $movex = 0): bool {
    foreach (str_split($word) as $letter) {
      if (!isset($this->grid[$y-1][$x-1]) || $this->grid[$y-1][$x-1] != $letter) return false;
      $y += $movey; $x += $movex;
    }
    return true;
  }
}
