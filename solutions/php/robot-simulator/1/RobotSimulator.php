<?php

declare(strict_types=1);

class RobotSimulator
{
  public $move = [ 'north' => [ 0, 1 ], 'east' => [ 1, 0 ], 'south' => [ 0, -1 ], 'west' => [ -1, 0 ] ];
  public $turns = [ 'north', 'east', 'south', 'west' ];
  public $position = [];

  public function __construct(array $position, string $direction)
  {
    $this->position = $position;
    while ($this->turns[0] != $direction) array_push($this->turns, array_shift($this->turns));
  }

  public function instructions(string $instructions): void
  {
    foreach (str_split($instructions) as $i) {
      if ($i === 'R') array_push($this->turns, array_shift($this->turns));
      elseif ($i === 'L') array_unshift($this->turns, array_pop($this->turns));
      else $this->position = array_map(fn($a, $b) => $a + $b, $this->position, $this->move[$this->turns[0]]);
    }
  }

  public function getPosition(): array
  {
    return $this->position;
  }

  public function getDirection(): string
  {
    return $this->turns[0];
  }
}
