<?php

namespace Knevelina\AdventOfCode\Puzzles\Year2026;

use InvalidArgumentException;
use Knevelina\AdventOfCode\Contracts\PuzzleSolver;
use Knevelina\AdventOfCode\Data\Year2026\Day08\PasswordParameters;
use Override;

class Day08 implements PuzzleSolver
{
    #[Override]
    public function part1(string $input): string
    {
        return self::solve($input);
    }

    private static function solve(string $input, int $offset = 0): string
    {
        $passwordParameters = PasswordParameters::parse($input);

        $password = '';

        for ($i = 0; $i < $passwordParameters->length; $i++) {
            $password .= self::characterAt($passwordParameters->seed, $passwordParameters->start + $offset + $i);
        }

        return $password;
    }

    private static function characterAt(string $seed, int $position): string
    {
        if ($position < 1) {
            throw new InvalidArgumentException('Invalid position');
        }

        $seedLength = strlen($seed);
        while ($position > $seedLength) {
            // Determine which step generated this position.
            // n = (sqrt(1+8(p-s))-1)/2
            $generatedInStep = (int) ceil((sqrt(1 + 8 * ($position - $seedLength)) - 1) / 2);

            // Calculate which earlier position was copied here.
            $lastPositionGeneratedInThatStep = $seedLength + intdiv(($generatedInStep * ($generatedInStep + 1)), 2);
            $position = $generatedInStep + ($lastPositionGeneratedInThatStep - $position);
        }

        // Base case: the position lies within the seed.
        return $seed[$position - 1];
    }

    #[Override]
    public function part2(string $input): string
    {
        return self::solve($input, 100000000000000);
    }
}
