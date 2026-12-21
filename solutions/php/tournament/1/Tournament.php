<?php

declare(strict_types=1);

class Tournament
{
  public $stats = [];

  public function __construct()
  {
  }

  public function tally(string $text): string
  {
    foreach (preg_split('/\n/', $text) as $line) {
      if ($line == '') continue;
      preg_match('/([^;]+);([^;]+);([^;]+)/', $line, $matches);
      if ($matches[3] == 'win') {
        isset($this->stats[$matches[1]]) ? $this->stats[$matches[1]]['W']++ : $this->stats[$matches[1]] = [ 'MP' => 0, 'W' => 1, 'D' => 0, 'L' => 0, 'P' => 0 ];
        isset($this->stats[$matches[2]]) ? $this->stats[$matches[2]]['L']++ : $this->stats[$matches[2]] = [ 'MP' => 0, 'W' => 0, 'D' => 0, 'L' => 1, 'P' => 0 ];
      } elseif ($matches[3] == 'loss') {
        isset($this->stats[$matches[1]]) ? $this->stats[$matches[1]]['L']++ : $this->stats[$matches[1]] = [ 'MP' => 0, 'W' => 0, 'D' => 0, 'L' => 1, 'P' => 0 ];
        isset($this->stats[$matches[2]]) ? $this->stats[$matches[2]]['W']++ : $this->stats[$matches[2]] = [ 'MP' => 0, 'W' => 1, 'D' => 0, 'L' => 0, 'P' => 0 ];
      } else {
        isset($this->stats[$matches[1]]) ? $this->stats[$matches[1]]['D']++ : $this->stats[$matches[1]] = [ 'MP' => 0, 'W' => 0, 'D' => 1, 'L' => 0, 'P' => 0 ];
        isset($this->stats[$matches[2]]) ? $this->stats[$matches[2]]['D']++ : $this->stats[$matches[2]] = [ 'MP' => 0, 'W' => 0, 'D' => 1, 'L' => 0, 'P' => 0 ];
      }
      $this->stats[$matches[1]]['MP']++;
      $this->stats[$matches[2]]['MP']++;
    }
    $teams = [];
    foreach (array_keys($this->stats) as $team) {
      $this->stats[$team]['P'] = $this->stats[$team]['W'] * 3 + $this->stats[$team]['D'];
      for ($i = 0; $i <= sizeof($teams); $i++) {
        if (!isset($teams[$i]) || $this->stats[$team]['P'] > $this->stats[$teams[$i]]['P'] || ($this->stats[$team]['P'] == $this->stats[$teams[$i]]['P'] && $team < $teams[$i])) {
          array_splice($teams, $i, 0, [ $team ]);
          break;
        }
      }
    }
    $ret[] = sprintf('%-30s | %2s | %2s | %2s | %2s | %2s', 'Team', 'MP', 'W', 'D', 'L', 'P');
    foreach ($teams as $team) {
      $ret[] = sprintf('%-30s | %2d | %2d | %2d | %2d | %2d', $team, $this->stats[$team]['MP'], $this->stats[$team]['W'], $this->stats[$team]['D'], $this->stats[$team]['L'], $this->stats[$team]['P']);
    }
    return join("\n", $ret);
  }
}
