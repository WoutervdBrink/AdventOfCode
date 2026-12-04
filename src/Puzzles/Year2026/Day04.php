<?php

namespace Knevelina\AdventOfCode\Puzzles\Year2026;

use Ds\Map;
use Knevelina\AdventOfCode\Contracts\PuzzleSolver;
use Knevelina\AdventOfCode\InputManipulator;
use LogicException;
use Override;

class Day04 implements PuzzleSolver
{
    public static function matches(string $pattern, string $instructions): bool
    {
        $barcode = str_repeat($instructions, ceil(strlen($pattern) / strlen($instructions)));
        $barcode = substr($barcode, 0, strlen($pattern));

        $regex = '/'.str_replace('?', '.', $pattern).'/';

        return (bool) preg_match($regex, $barcode);
    }

    public static function solve(string $pattern): int
    {
        if ($pattern === '') {
            return 0;
        }
        /** @var Map<string, int> $counts */
        $counts = new Map;
        for ($i = 0; $i < strlen($pattern); $i++) {
            $letter = $pattern[$i];
            $counts->put($letter, ($counts->hasKey($letter) ? $counts->get($letter) : 0) + 1);
        }

        // Edge case 1: no wildcards
        if (! $counts->hasKey('?')) {
            $instruction = '';
            for ($i = 0; $i < strlen($pattern); $i++) {
                $instruction .= $pattern[$i];
                if (self::matches($pattern, $instruction)) {
                    return $i + 1;
                }
            }
            throw new LogicException('Could not find instructions for a barcode without wildcards; this should never happen');
        }

        // Edge case 2: only wildcards, or only one letter
        if ($counts->count() <= 2) {
            return 1;
        }

        // We can now take a look at the actual pattern.
        // Wildcards before and after the pattern are not interesting.
        $innerPattern = trim($pattern, '?');

        for ($i = 2; $i <= strlen($innerPattern); $i++) {
            // Attempt to generate a pattern of length $i; if we can 'overlap' _any_ pattern without hitting
            // explicit colors twice, we're there!
            $occupied = array_fill(0, $i, '?');
            for ($j = 0; $j < strlen($innerPattern); $j++) {
                $innerPatternChr = $innerPattern[$j];
                if ($innerPatternChr === '?') {
                    continue;
                }
                $occupiedIdx = $j % $i;
                // Edge case, e.g. r?rg: if the pattern already contains the character that is required, that is not an issue.
                if ($occupied[$occupiedIdx] !== '?' && $occupied[$occupiedIdx] !== $innerPatternChr) {
                    continue 2;
                }
                $occupied[$occupiedIdx] = $innerPatternChr;
            }

            return $i;
        }

        // Should never happen.
        return 0;
    }

    #[Override]
    public function part1(string $input): int
    {
        /** @var array<int> $outcomes */
        $outcomes = InputManipulator::splitLines($input, manipulator: self::solve(...));

        return array_sum($outcomes);
    }

    #[Override]
    public function part2(string $input): int
    {
        return str_replace("\n", '', $input)
                |> trim(...)
                |> self::solve(...);
    }
}
