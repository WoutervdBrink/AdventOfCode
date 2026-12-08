<?php

namespace Knevelina\AdventOfCode\Tests\Puzzles\Year2026;

use Knevelina\AdventOfCode\Puzzles\Year2025\Day06;
use Knevelina\AdventOfCode\Tests\PuzzleSolverTestCase;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Day06::class)]
class Day06Test extends PuzzleSolverTestCase
{
    #[Override]
    public static function getExamples(): array
    {
        return [
            [1, 1, 6],
        ];
    }

    public function getSolutionForPart1(): int
    {
        return 538;
    }

    public function getSolutionForPart2(): string
    {
        return '41,52';
    }
}
