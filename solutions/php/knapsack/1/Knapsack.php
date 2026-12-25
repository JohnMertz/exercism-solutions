<?php

declare(strict_types=1);

class Knapsack
{
  public function getMaximumValue(int $weight, array $items, int $offset=0, int $best_score=0, array $indexes = []): int
  {
    for ($index = $offset; $index < sizeof($items); $index++) {
      if ($items[$index]['weight'] > $weight) continue;

      $local_indexes = $indexes;
      array_push($local_indexes, $index);

      $score = 0;
      foreach ($local_indexes as $i) $score += $items[$i]['value'];

      if ($score > $best_score) $best_score = $score;
      $best_score = $this->getMaximumValue( $weight - $items[$index]['weight'], $items, $index+1, $best_score, $local_indexes );
    }

    return $best_score;
  }
}
