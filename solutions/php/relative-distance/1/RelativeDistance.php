<?php

declare(strict_types=1);

function degreeOfSeparation(array $familyTree, string $personA, string $personB): int
{
    $graph = [];

    foreach ($familyTree as $parent => $children) {
        $graph[$parent] ??= [];
        $children = array_values($children);

        foreach ($children as $child) {
            $graph[$child] ??= [];
            $graph[$parent][$child] = true; // Parent relationship
            $graph[$child][$parent] = true; // Child relationship
        }
        foreach ($children as $child) {
            foreach ($children as $sibling) {
                if ($child !== $sibling) $graph[$child][$sibling] = true; // Sibling relationship
            }
        }
    }

    if ($personA === $personB) return 0;

    $distances = [$personA => 0];
    $queue = [$personA];

    for ($i = 0; $i < count($queue); $i++) {
        $person = $queue[$i];

        foreach (array_keys($graph[$person] ?? []) as $neighbor) {
            if (isset($distances[$neighbor])) continue; // Distance already known
            $distances[$neighbor] = $distances[$person] + 1; // Distance is one greater than last neighbour
            if ($neighbor === $personB) return $distances[$neighbor]; // Target found at shortest distance
            $queue[] = $neighbor; // Add new neighbour to queue for a subsequent loop
        }
    }

    return -1;
}
