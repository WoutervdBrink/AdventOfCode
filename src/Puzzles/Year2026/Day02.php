<?php

namespace Knevelina\AdventOfCode\Puzzles\Year2026;

use InvalidArgumentException;
use Knevelina\AdventOfCode\Contracts\PuzzleSolver;
use Knevelina\AdventOfCode\InputManipulator;
use Override;

class Day02 implements PuzzleSolver
{
    #[Override]
    public function part1(string $input): int
    {
        return self::calculateDistance(self::parseInput($input));
    }

    #[Override]
    public function part2(string $input): int
    {
        $input = self::parseInput($input);
        usort($input, function ($a, $b) {
            if ($a === 0) {
                $a = 6;
            }
            if ($b === 0) {
                $b = 6;
            }

            return $b <=> $a;
        });

        return self::calculateDistance($input);
    }

    private static function calculateDistance(array $input): int
    {
        $pos = 0;
        $distance = 0;

        for ($i = 0; $i < count($input); $i++) {
            $move = $input[$i];
            if ($move <= $pos) {
                $move += 6;
            }
            $distance += ($move - $pos);
            $pos = ($move % 6);
        }

        return $distance;
    }

    /**
     * @return array<int>
     */
    private static function parseInput(string $input): array
    {
        return InputManipulator::splitLines($input, delimiter: '', manipulator: fn (string $input): int => match ($input) {
            'r' => 0,
            'o' => 1,
            'y' => 2,
            'g' => 3,
            'b' => 4,
            'v' => 5,
            default => throw new InvalidArgumentException('Unexpected input '.$input)
        });
    }
}
