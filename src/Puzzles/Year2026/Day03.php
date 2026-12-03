<?php

namespace Knevelina\AdventOfCode\Puzzles\Year2026;

use Ds\Set;
use Illuminate\Support\Collection;
use Knevelina\AdventOfCode\Contracts\PuzzleSolver;
use Knevelina\AdventOfCode\Data\Structures\Grid\Entry;
use Knevelina\AdventOfCode\Data\Structures\Grid\Grid;
use Knevelina\AdventOfCode\Data\Year2026\Day03\Square;
use Knevelina\AdventOfCode\Data\Year2026\Day03\Tile;
use Override;

class Day03 implements PuzzleSolver
{
    private static function parseInput(string $input): Grid
    {
        return Grid::fromInput($input, Tile::from(...));
    }

    private static function solve(string $input, bool $includedY): int
    {
        $grid = self::parseInput($input);

        /** @var Collection<Entry> $trees */
        $trees = collect($grid->getEntries())
            ->filter(fn (Entry $entry) => $entry->getValue() === Tile::Tree);

        /** @var Set<Square> $squares */
        $squares = new Set;

        foreach ($trees as $tree) {
            $x = $tree->getX();
            $y = $tree->getY();

            for (
                $dX = 1;
                $x + $dX < $grid->getWidth();
                $dX++
            ) {
                /*
                 * Candidate square structure:
                 *                 /-- $dX --\
                 *
                 *       $x,$y ----------                               } $dY
                 *       | NW            ---------- $x+$dX,$y+$dY
                 *       |                                   NE |
                 *      |                                       | $dX
                 *      | SW                                   |
                 *      $x-$dY,$y+$dX --                    SE |
                 *                      -- $x+$dX-$dY,$y+$dX+$dY
                 *                  $size
                 */

                if ($includedY) {
                    for (
                        $dY = 0;
                        ($y + $dY < $grid->getHeight());
                        $dY++
                    ) {
                        if (
                            // NW (implied)
                            // NE
                            $grid->getValue($x + $dX, $y + $dY) === Tile::Tree &&
                            // SE
                            $grid->getValue($x + $dX - $dY, $y + $dX + $dY) === Tile::Tree &&
                            // SW
                            $grid->getValue($x - $dY, $y + $dX) === Tile::Tree
                        ) {
                            $squares->add(new Square($x, $y, $dX, $dY));
                        }
                    }
                } else {
                    if (
                        // NW (implied)
                        // NE
                        $grid->getValue($x + $dX, $y) === Tile::Tree &&
                        // SE
                        $grid->getValue($x + $dX, $y + $dX) === Tile::Tree &&
                        // SW
                        $grid->getValue($x, $y + $dX) === Tile::Tree
                    ) {
                        $squares->add(new Square($x, $y, $dX, 0));
                    }
                }
            }
        }

        return $squares->count();
    }

    #[Override]
    public function part1(string $input): int
    {
        return self::solve($input, false);
    }

    #[Override]
    public function part2(string $input): int
    {
        return self::solve($input, true);
    }
}
