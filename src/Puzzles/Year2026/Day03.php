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

    #[Override]
    public function part1(string $input): int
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
                $size = 1;
                ($x + $size < $grid->getWidth()) && ($y + $size < $grid->getHeight());
                $size++
            ) {
                /*
                 * Candidate square structure:
                 *
                 *                  $size
                 *       $x,$y --------------- $x+$size,$y
                 *       | NW                         NE |
                 * $size |                               | $size
                 *       | SW                         SE |
                 *       $x,$y+$size --- $x+$size,$y+$size
                 *                  $size
                 */

                if (
                    // NW (implied)
                    // NE
                    $grid->getValue($x + $size, $y) === Tile::Tree &&
                    // SE
                    $grid->getValue($x + $size, $y + $size) === Tile::Tree &&
                    // SW
                    $grid->getValue($x, $y + $size) === Tile::Tree
                ) {
                    $squares->add(new Square($x, $y, $size));
                }
            }
        }

        return $squares->count();
    }

    #[Override]
    public function part2(string $input): int
    {
        // Prediction: rectangles as well :-)
        $grid = self::parseInput($input);

        /** @var Collection<Entry> $trees */
        $trees = collect($grid->getEntries())
            ->filter(fn (Entry $entry) => $entry->getValue() === Tile::Tree);

        // TODO
        return 0;
    }
}
