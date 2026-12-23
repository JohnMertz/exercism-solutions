<?php

declare(strict_types=1);

class BafflingBirthdays
{
  public $monthDays = [ 31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31 ];

  public function sharedBirthday(array $birthdates): bool
  {
    $dates = [];
    foreach ($birthdates as $date) {
      $dayMonth = substr($date, 6, 5);
      if (isset($dates[$dayMonth])) return true;
      $dates[$dayMonth] = 1;
    }
    return false;
  }

  public function randomBirthdates(int $count): array
  {
    $dates = [];
    while ($count--) {
      [ $day, $month, $year ] = [ rand(1, 365), 0, 4 ];
      while ($day > $this->monthDays[$month]) $day -= $this->monthDays[$month++];
      while (($year % 4 == 0 && $year % 100 != 0) || $year % 400 == 0) $year = rand(0, 100) + 1926;
      $dates[] = sprintf("%4d-%02d-%02d", $year, $month+1, $day);
    }
    return $dates;
  }

  public function estimatedProbabilityOfSharedBirthday(int $groupSize): float
  {
    for ($n = 365; $n > 365-$groupSize; $n--) isset($p) ? $p *= $n / 365 : $p = 1;
    return 100 * (1 - $p);
  }
}
