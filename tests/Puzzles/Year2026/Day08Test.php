<?php

namespace Knevelina\AdventOfCode\Tests\Puzzles\Year2026;

use Knevelina\AdventOfCode\Puzzles\Year2025\Day08;
use Knevelina\AdventOfCode\Tests\PuzzleSolverTestCase;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Day08::class)]
class Day08Test extends PuzzleSolverTestCase
{
    #[Override]
    public static function getExamples(): array
    {
        return [
            [1, 1, 'dceacbed'],
            [1, 2, 'edebcaac'],
        ];
    }

    public function getSolutionForPart1(): string
    {
        return 'hfdwnrcnqcdwnqhf';
    }

    public function getSolutionForPart2(): string
    {
        return 'rchfddcqnrchfnwd';
    }
}
