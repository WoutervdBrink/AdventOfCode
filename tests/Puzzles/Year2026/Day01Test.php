<?php

namespace Knevelina\AdventOfCode\Tests\Puzzles\Year2026;

use Knevelina\AdventOfCode\Puzzles\Year2025\Day01;
use Knevelina\AdventOfCode\Tests\PuzzleSolverTestCase;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Day01::class)]
class Day01Test extends PuzzleSolverTestCase
{
    #[Override]
    public static function getExamples(): array
    {
        return [
            [1, 1, 186276],
            [1, 2, 193050],
        ];
    }

    public function getSolutionForPart1(): int
    {
        return 36376469;
    }

    public function getSolutionForPart2(): int
    {
        return 284762202;
    }
}
