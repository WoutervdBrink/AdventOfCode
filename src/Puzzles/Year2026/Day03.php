<?php

namespace Knevelina\AdventOfCode\Puzzles\Year2026;

use InvalidArgumentException;
use Knevelina\AdventOfCode\CombinedPuzzleOutput;
use Knevelina\AdventOfCode\Contracts\CombinedPuzzleSolver;
use Knevelina\AdventOfCode\Data\Year2026\Day03\Tile;

use function array_map;
use function count;
use function explode;
use function str_split;

class Day03 extends CombinedPuzzleSolver
{
    public function solve(string $input): CombinedPuzzleOutput
    {
        /** @var array<int, array<int, Tile>> $grid grid[y][x] */
        $grid = [];

        $input = explode("\n", $input);
        /** @var ?int $gridWidth */
        $gridWidth = null;

        foreach ($input as $line) {
            $line = str_split($line);

            if (count($line) === 0) {
                continue;
            }

            if ($gridWidth === null) {
                $gridWidth = count($line);
            } elseif (count($line) !== $gridWidth) {
                throw new InvalidArgumentException('Line of unexpected width '.count($line).' found; width was determined to be '.$gridWidth);
            }

            $grid[] = array_map(Tile::from(...), $line);
        }

        $gridHeight = count($grid);

        /** @var array<object{x: int, y: int}> $trees */
        $trees = [];
        for ($y = 0; $y < $gridHeight; $y++) {
            for ($x = 0; $x < $gridWidth; $x++) {
                if ($grid[$y][$x] === Tile::Tree) {
                    $trees[] = (object) compact('x', 'y');
                }
            }
        }

        $part1 = 0;
        $part2 = 0;

        for ($i = 0; $i < count($trees); $i++) {
            for ($j = $i + 1; $j < count($trees); $j++) {
                $tree1 = $trees[$i];
                $tree2 = $trees[$j];

                $dX = $tree2->x - $tree1->x;
                $dY = $tree2->y - $tree1->y;

                $sw = (object) ['x' => $tree1->x - $dY, 'y' => $tree1->y + $dX];
                $se = (object) ['x' => $tree2->x - $dY, 'y' => $tree2->y + $dX];

                if (
                    $sw->x < 0 || $sw->x >= $gridWidth || $se->x < 0 || $se->x >= $gridHeight
                    ||
                    $sw->y < 0 || $sw->y >= $gridHeight || $se->y < 0 || $se->y >= $gridWidth
                ) {
                    continue;
                }

                if (
                    // Northwest and northeast are tree1 and tree2
                    // Southwest
                    $grid[$sw->y][$sw->x] === Tile::Tree &&
                    // Southeast
                    $grid[$se->y][$se->x] === Tile::Tree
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
