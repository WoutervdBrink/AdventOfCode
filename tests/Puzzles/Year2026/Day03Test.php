<?php

namespace Knevelina\AdventOfCode\Tests\Puzzles\Year2026;

use Knevelina\AdventOfCode\Puzzles\Year2025\Day03;
use Knevelina\AdventOfCode\Tests\PuzzleSolverTestCase;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Day03::class)]
class Day03Test extends PuzzleSolverTestCase
{
    #[Override]
    public static function getExamples(): array
    {
        return [
            // Part 1
            [1, 1, 1],
            [2, 1, 1],
            [3, 1, 1],
            [4, 1, 1],
            [5, 1, 2],
            [6, 1, 2],
            [7, 1, 2],
            [8, 1, 2],
            [9, 1, 5],
            [10, 1, 30],

            // Part 2
            [1, 2, 1],
            [11, 2, 1],
            [12, 2, 1],
            [13, 2, 1],
            [14, 2, 6],
            [15, 2, 6],
            [16, 2, 5],
            [17, 2, 196],
        ];
    }

    public function getSolutionForPart1(): int
    {
        return 415;
    }

    public function getSolutionForPart2(): int
    {
        return 2553;
    }
}
