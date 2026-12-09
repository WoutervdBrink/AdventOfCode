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

    private static function characterAt(string $seed, int $position): string
    {
        if ($position < 1) {
            throw new InvalidArgumentException('Invalid position');
        }
        // Base case: the position lies within the seed.
        if ($position <= strlen($seed)) {
            return $seed[$position - 1];
        }

        // Determine which step generated this position.
        // n = (sqrt(1+8(p-s))-1)/2
        $generatedInStep = ceil((sqrt(1 + 8 * ($position - strlen($seed))) - 1) / 2);
        $lastPositionGeneratedInThatStep = strlen($seed) + ($generatedInStep * ($generatedInStep + 1)) / 2;

        // Calculate which earlier position was copied here.
        $sourcePosition = $generatedInStep + ($lastPositionGeneratedInThatStep - $position);

        // Repeat with that earlier position.
        return self::characterAt($seed, $sourcePosition);
    }

    #[Override]
    public function part2(string $input): string
    {
        $passwordParameters = PasswordParameters::parse($input);

        $password = '';

        for ($i = 0; $i < $passwordParameters->length; $i++) {
            $password .= self::characterAt($passwordParameters->seed, $passwordParameters->start + 100000000000000 + $i);
        }

        return $password;
    }
}
