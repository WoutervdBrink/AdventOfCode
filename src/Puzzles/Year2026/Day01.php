<?php

namespace Knevelina\AdventOfCode\Puzzles\Year2026;

use Knevelina\AdventOfCode\CombinedPuzzleOutput;
use Knevelina\AdventOfCode\Contracts\CombinedPuzzleSolver;
use Knevelina\AdventOfCode\InputManipulator;

class Day01 extends CombinedPuzzleSolver
{
    protected function solve(string $input): CombinedPuzzleOutput
    {
        $ids = InputManipulator::getListOfIntegers($input);

        $counts = array_reduce($ids, function (array $carry, int $id) {
            $carry[$id] = ($carry[$id] ?? 0) + 1;

            return $carry;
        }, []);

        arsort($counts);

        $max = array_keys($counts);

        return CombinedPuzzleOutput::of(
            ($max[0] ?? 1) *
            ($max[1] ?? 1) *
            ($max[2] ?? 1),

            ($max[count($max) - 1] ?? 1) *
            ($max[count($max) - 2] ?? 1) *
            ($max[count($max) - 3] ?? 1)
        );
    }
}
