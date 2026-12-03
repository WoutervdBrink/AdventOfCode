<?php

namespace Knevelina\AdventOfCode\Puzzles\Year2026;

use Knevelina\AdventOfCode\CombinedPuzzleOutput;
use Knevelina\AdventOfCode\Contracts\CombinedPuzzleSolver;

use function count;
use function explode;

class Day03 extends CombinedPuzzleSolver
{
    public function solve(string $input): CombinedPuzzleOutput
    {
        /** @var array<int, string> $grid */
        $grid = explode("\n", $input);
        $gridHeight = count($grid);
        $gridWidth = strlen($grid[0] ?? '');
        $trees = [];

        foreach ($grid as $y => $line) {
            if (trim($line) === '') {
                $gridHeight--;

                continue;
            }

            $offset = 0;

            while (($x = strpos($line, '#', $offset)) !== false) {
                $trees[] = [$x, $y];
                $offset = $x + 1;
            }
        }

        $part1 = 0;
        $part2 = 0;

        $count = count($trees);

        for ($i = 0; $i < $count; $i++) {
            [$x1, $y1] = $trees[$i];

            for ($j = $i + 1; $j < $count; $j++) {
                [$x2, $y2] = $trees[$j];

                $dX = $x2 - $x1;
                $dY = $y2 - $y1;

                $swX = $x1 - $dY;
                $swY = $y1 + $dX;

                $seX = $x2 - $dY;
                $seY = $y2 + $dX;

                if (
                    $swX < 0 || $swX >= $gridWidth || $seX < 0 || $seX >= $gridWidth
                    ||
                    $swY < 0 || $swY >= $gridHeight || $seY < 0 || $seY >= $gridHeight
                ) {
                    continue;
                }

                if (
                    // Northwest and northeast are tree1 and tree2
                    // Southwest
                    $grid[$swY][$swX] === '#' &&
                    // Southeast
                    $grid[$seY][$seX] === '#'
                ) {
                    $part2++;

                    // Only count right angles for part 1
                    if ($dX === 0 || $dY === 0) {
                        $part1++;
                    }
                }
            }
        }

        return CombinedPuzzleOutput::of(
            (int) ceil($part1 / 2),
            (int) ceil($part2 / 2),
        );
    }
}
