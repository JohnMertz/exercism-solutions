<?php

declare(strict_types=1);

function toRoman(int $number): string
{
  $ret = [];
  while ($number > 0) {
    if ($number >= 1000) {
      $number -= 1000;
      array_push($ret, 'M');
    } elseif ($number >= 900) {
      $number += 100;
      array_push($ret, 'C');
    } elseif ($number >= 500) {
      $number -= 500;
      array_push($ret, 'D');
    } elseif ($number >= 400) {
      $number += 100;
      array_push($ret, 'C');
    } elseif ($number >= 100) {
      $number -= 100;
      array_push($ret, 'C');
    } elseif ($number >= 90) {
      $number += 10;
      array_push($ret, 'X');
    } elseif ($number >= 50) {
      $number -= 50;
      array_push($ret, 'L');
    } elseif ($number >= 40) {
      $number += 10;
      array_push($ret, 'X');
    } elseif ($number >= 10) {
      $number -= 10;
      array_push($ret, 'X');
    } elseif ($number >= 9) {
      $number += 1;
      array_push($ret, 'I');
    } elseif ($number >= 5) {
      $number -= 5;
      array_push($ret, 'V');
    } elseif ($number >= 4) {
      $number += 1;
      array_push($ret, 'I');
    } elseif ($number >= 1) {
      $number -= 1;
      array_push($ret, 'I');
    }
  }
  return join('', $ret);
}
