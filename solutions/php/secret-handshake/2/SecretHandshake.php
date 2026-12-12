<?php

declare(strict_types=1);

class SecretHandshake
{
  public function commands( $handshake): array
  {
    $ret = [];
    if ($handshake & 0b00001) array_push($ret, 'wink');
    if ($handshake & 0b00010) array_push($ret, 'double blink');
    if ($handshake & 0b00100) array_push($ret, 'close your eyes');
    if ($handshake & 0b01000) array_push($ret, 'jump');
    return ($handshake & 0b10000) ? array_reverse($ret) : $ret;
  }
}
