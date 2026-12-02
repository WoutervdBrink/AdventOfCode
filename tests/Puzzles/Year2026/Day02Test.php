<?php

namespace Knevelina\AdventOfCode\Tests\Puzzles\Year2026;

use Knevelina\AdventOfCode\Puzzles\Year2025\Day02;
use Knevelina\AdventOfCode\Tests\PuzzleSolverTestCase;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Day02::class)]
class Day02Test extends PuzzleSolverTestCase
{
    #[Override]
    public static function getExamples(): array
    {
        return [
            // Part 1
            [1, 1, 16],
            [2, 1, 11],
            [3, 1, 30],
            [4, 1, 35],

            // Part 2
            [5, 2, 32],
            [6, 2, 33],
            [7, 2, 55],
            [8, 2, 103],
        ];
    }

    public function getSolutionForPart1(): int
    {
        return 3960;
    }

    public function getSolutionForPart2(): int
    {
        return 6445;
    }
}
