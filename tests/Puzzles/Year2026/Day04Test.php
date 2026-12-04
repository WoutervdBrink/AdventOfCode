<?php

namespace Knevelina\AdventOfCode\Tests\Puzzles\Year2026;

use Knevelina\AdventOfCode\Puzzles\Year2025\Day04;
use Knevelina\AdventOfCode\Tests\PuzzleSolverTestCase;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Day04::class)]
class Day04Test extends PuzzleSolverTestCase
{
    #[Override]
    public static function getExamples(): array
    {
        return [
            // Part 1
            [1, 1, 3],
            [2, 1, 2],
            [3, 1, 5],
            [4, 1, 4],
            [5, 1, 1],
            [6, 1, 1],
            [7, 1, 16],
            [8, 1, 2],
            [9, 2, 16],
        ];
    }

    #[Override]
    public function getSolutionForPart1(): int
    {
        return 8126;
    }

    #[Override]
    public function getSolutionForPart2(): int
    {
        return 1746;
    }
}
