<?php

declare(strict_types=1);

class Matrix
{
  public array $rows = [];
  public array $columns = [];

  public function __construct(string $matrix) {
    foreach (preg_split('/\n/', $matrix) as $row) {
      $this->rows[] = preg_split('/,? /', $row);
      for ($i = 0; $i < sizeof($this->rows[0]); $i++) {
        $this->columns[$i][] = end($this->rows)[$i];
      }
    }
  }

  public function getRow(int $rowId): array {
    return $this->rows[$rowId-1];
  }

  public function getColumn(int $columnId): array {
    return $this->columns[$columnId-1];
  }
}
