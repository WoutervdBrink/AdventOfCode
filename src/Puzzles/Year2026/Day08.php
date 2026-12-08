<?php

namespace Knevelina\AdventOfCode\Puzzles\Year2026;

use Knevelina\AdventOfCode\Contracts\PuzzleSolver;
use Knevelina\AdventOfCode\Data\Year2026\Day08\PasswordParameters;
use Override;

class Day08 implements PuzzleSolver
{
    #[Override]
    public function part1(string $input): string
    {
        $passwordParameters = PasswordParameters::parse($input);
        $string = $passwordParameters->seed;
        $step = 1;
        while (strlen($string) < $passwordParameters->targetLength) {
            $substr = substr($string, $step - 1, $step);
            $substr = strrev($substr);
            $string .= $substr;
            $step++;
        }

        return substr($string, $passwordParameters->start - 1, $passwordParameters->length);
    }

    #[Override]
    public function part2(string $input): int
    {
        return 0;
    }
}
