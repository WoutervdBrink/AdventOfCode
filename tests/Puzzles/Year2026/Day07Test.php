<?php

namespace Knevelina\AdventOfCode\Tests\Puzzles\Year2026;

use Knevelina\AdventOfCode\Puzzles\Year2025\Day07;
use Knevelina\AdventOfCode\Tests\PuzzleSolverTestCase;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Day07::class)]
class Day07Test extends PuzzleSolverTestCase
{
    #[Override]
    public static function getExamples(): array
    {
        return [
            [1, 1, '10185,13797'],
        ];
    }

    public function getSolutionForPart1(): string
    {
        return '16570,19483';
    }

    public function getSolutionForPart2(): string
    {
        return '19764,17662';
    }
}
