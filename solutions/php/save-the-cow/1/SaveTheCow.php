<?php

declare(strict_types=1);

class SaveTheCow
{

  public $state = 'Ongoing';
  public $remainingFailures = 9;
  public $solution;
  public $maskedWord;

  public function __construct(string $word)
  {
    $this->solution = $word;
    $this->maskedWord = str_repeat('_', strlen($this->solution));
  }

  public function guess(string $letter): void
  {
    if ($this->state == 'Lose') throw new Exception('cannot guess after the game is lost');
    if ($this->state == 'Win') throw new Exception('cannot guess after the game is won');

    $valid = 0;
    for ($i = 0; $i < strlen($this->solution); $i++) {
      if (substr($this->solution, $i, 1) == $letter && substr($this->maskedWord, $i, 1) == '_') {
        $this->maskedWord[$i] = $letter;
        if ($this->solution == $this->maskedWord) $this->state = 'Win';
        $valid = 1;
      }
    }
    if ($valid == 1) return;
    elseif ($this->remainingFailures == 0) $this->state = 'Lose';
    else $this->remainingFailures -= 1;
  }
}
