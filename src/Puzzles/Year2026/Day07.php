<?php

namespace Knevelina\AdventOfCode\Puzzles\Year2026;

use Ds\Queue;
use Ds\Set;
use InvalidArgumentException;
use Knevelina\AdventOfCode\Contracts\PuzzleSolver;
use Knevelina\AdventOfCode\Data\Year2026\Day07\Constraint;
use Knevelina\AdventOfCode\Data\Year2026\Day07\ConstraintType;
use Knevelina\AdventOfCode\Data\Year2026\Day07\Location;
use LogicException;
use Override;

class Day07 implements PuzzleSolver
{
    /**
     * @return array<string, Location>
     */
    private static function parseInput(string $input): array
    {
        $lines = explode("\n", $input);
        /** @var array<string, Location> $locations */
        $locations = [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            if (preg_match('/^([A-Z]+) is at (\d+),(\d+)$/', $line, $matches)) {
                $id = $matches[1];
                $x = (int) $matches[2];
                $y = (int) $matches[3];
                if (! isset($locations[$id])) {
                    $locations[$id] = new Location($id, $x, $y);
                } else {
                    $locations[$id]->x = $x;
                    $locations[$id]->y = $y;
                }

                continue;
            }

            if (preg_match('/^([A-Z]+) is ([+-]\d+),([+-]\d+) from ([A-Z]+)$/', $line, $matches)) {
                $id = $matches[1];
                $dx = (int) $matches[2];
                $dy = (int) $matches[3];
                $target = $matches[4];

                if (! isset($locations[$id])) {
                    $locations[$id] = new Location($id);
                }

                //                if (! $locations[$id]->isFound()) {
                // Only add constraints if the location is not known (somewhere else)
                $locations[$id]->constraints->add(new Constraint(ConstraintType::From, $target, $dx, $dy));
                //                }

                continue;
            }

            if (preg_match('/^([A-Z]+) is between ([A-Z]+) and ([A-Z]+)$/', $line, $matches)) {
                $id = $matches[1];
                $targets = [$matches[2], $matches[3]];
                if (! isset($locations[$id])) {
                    $locations[$id] = new Location($id);
                }

                //                                if (! $locations[$id]->isFound()) {
                // Only add constraints if the location is not known (somewhere else)
                $locations[$id]->constraints->add(new Constraint(ConstraintType::Between, $targets));
                //                                }

                continue;
            }

            throw new InvalidArgumentException('Invalid input: '.$line);
        }

        return $locations;
    }

    /**
     * @param  array<string, Location>  $locations
     */
    private static function printLocations(array $locations): void
    {
        foreach ($locations as $id => $location) {
            echo 'Location '.$id;
            if ($location->isFound()) {
                echo ' is at '.$location->x.', '.$location->y;
            }
            echo PHP_EOL;
            foreach ($location->constraints as $constraint) {
                echo '- is '.match ($constraint->type) {
                    ConstraintType::From => $constraint->dx.', '.$constraint->dy.' from '.$constraint->targets,
                    ConstraintType::Between => 'between '.$constraint->targets[0].' and '.$constraint->targets[1],
                }.PHP_EOL;
            }
        }
    }

    #[Override]
    public function part1(string $input): string
    {
        $locations = self::parseInput($input);

        /** @var Set<string> $seen */
        $seen = new Set;

        /** @var Queue<string> $queue */
        $queue = new Queue(['SHOVEL']);

        while (! $queue->isEmpty()) {
            $next = $queue->pop();
            $seen->add($next);
            foreach ($locations[$next]->constraints as $constraint) {
                $queue->push(...(is_array($constraint->targets) ? $constraint->targets : [$constraint->targets]));
            }
        }

        // Filter out locations that don't matter
        /** @var array<string, Location> $locations */
        $locations = array_filter($locations, fn (Location $location): bool => $seen->contains($location->id));

        while (true) {
            foreach ($locations as $location) {
                if ($location->isFound()) {
                    if ($location->id === 'SHOVEL') {
                        return $location->x.','.$location->y;
                    }

                    continue;
                }

                $constraints = $location->constraints->toArray();

                foreach ($constraints as $constraint) {
                    if ($constraint->type === ConstraintType::From) {
                        $target = $locations[$constraint->targets];
                        if ($target->isFound()) {
                            $location->x = $target->x + $constraint->dx;
                            $location->y = $target->y + $constraint->dy;

                            continue 2;
                        }
                    } else {
                        // Between
                        $targetA = $locations[$constraint->targets[0]];
                        $targetB = $locations[$constraint->targets[1]];
                        if ($targetA->isFound() && $targetB->isFound()) {
                            $location->x = ($targetA->x + $targetB->x) / 2;
                            $location->y = ($targetA->y + $targetB->y) / 2;

                            continue 2;
                        }
                    }
                }
            }
        }
    }

    #[Override]
    public function part2(string $input): string
    {
        $locations = self::parseInput($input);

        /** @var array<int, array<int>> $matrix */
        $matrix = [];

        /** @var array<string, int> $locationColumnIndex */
        $locationColumnIndex = [];
        $key = 0;

        foreach ($locations as $id => $location) {
            if (! isset($locationColumnIndex[$id])) {
                $locationColumnIndex[$id] = $key++;
            }

            foreach ($location->constraints as $constraint) {
                if ($constraint->type === ConstraintType::From) {
                    if (! isset($locationColumnIndex[$constraint->targets])) {
                        $locationColumnIndex[$constraint->targets] = $key++;
                    }
                } else {
                    $targetA = $constraint->targets[0];
                    $targetB = $constraint->targets[1];
                    if (! isset($locationColumnIndex[$targetA])) {
                        $locationColumnIndex[$targetA] = $key++;
                    }
                    if (! isset($locationColumnIndex[$targetB])) {
                        $locationColumnIndex[$targetB] = $key++;
                    }
                }
            }
        }

        $size = $key;
        unset($key);

        foreach ($locations as $id => $location) {
            $row = array_fill(0, $size + 2, 0);

            if ($location->isFound()) {
                $row[$locationColumnIndex[$id]] = 1;
                $row[$size] = $location->x;
                $row[$size + 1] = $location->y;

                $matrix[] = $row;
            }

            foreach ($location->constraints as $constraint) {
                $row = array_fill(0, $size + 2, 0);

                if ($constraint->type === ConstraintType::From) {
                    /*
                     * A is x, y from B ==> B + <x,y> = A <=> A - B = <x,y>
                     *     [ 1, -1, 0 | <x,y> ]
                     */
                    /** @var string $target */
                    $target = $constraint->targets;

                    // Sneaky...
                    //                    if (isset($locationColumnIndex[$target])) {
                    $row[$locationColumnIndex[$id]] += 1;
                    $row[$locationColumnIndex[$target]] += -1;
                    $row[$size] = $constraint->dx;
                    $row[$size + 1] = $constraint->dy;

                    $matrix[] = $row;
                    //                    }
                } else {
                    /*
                     * A is between B and C ==> 2A = B + C <=> 2A - B - C = 0
                     *     [ 2, -1, -1 | <0,0> ]
                     */
                    /** @var string $targetA */
                    /** @var string $targetB */
                    [$targetA, $targetB] = $constraint->targets;

                    //                    if (isset($locationColumnIndex[$targetA]) && isset($locationColumnIndex[$targetB])) {
                    $row[$locationColumnIndex[$id]] += 2;
                    $row[$locationColumnIndex[$targetA]] += -1;
                    $row[$locationColumnIndex[$targetB]] += -1;

                    $matrix[] = $row;
                    //                    }
                }
            }
        }

        //        foreach ($matrix as $row) {
        //            foreach ($row as $cell) {
        //                printf('%8d', $cell);
        //            }
        //            echo PHP_EOL;
        //        }
        //        echo PHP_EOL;

        //        $matrix = [
        //            [0, 0, 2,  6, 12],
        //            [1, 1, 0, 10, 20],
        //            [2, 2, 0, 20, 40],
        //        ];
        //        $size = 3;

        // Gauss Jordan algo

        $pivotRow = 0;
        $rows = count($matrix);
        $cols = $size + 2;

        for ($col = 0; $col < $size; $col++) {
            if ($pivotRow === $rows) {
                break;
            }

            // Find suitable pivot
            $pivot = null;
            for ($row = $pivotRow; $row < $rows; $row++) {
                if ($pivot === null || abs($matrix[$pivot][$col]) < abs($matrix[$row][$col])) {
                    $pivot = $row;
                }
            }

            if (abs($matrix[$pivot][$col]) < 1e-9) {
                continue;
            }

            // Move the pivot into position
            $temp = $matrix[$pivot];
            $matrix[$pivot] = $matrix[$pivotRow];
            $matrix[$pivotRow] = $temp;

            // Normalize pivot row
            $divisor = $matrix[$pivotRow][$col];
            if ($divisor !== 1) {
                for ($j = 0; $j < $cols; $j++) {
                    $matrix[$pivotRow][$j] /= $divisor;
                }
            }

            // Eliminate this column in every other row
            for ($row = 0; $row < $rows; $row++) {
                if ($row === $pivotRow) {
                    continue;
                }

                $factor = $matrix[$row][$col];

                if ($factor !== 0) {
                    for ($j = 0; $j < $cols; $j++) {
                        $matrix[$row][$j] -= $factor * $matrix[$pivotRow][$j];
                    }
                }
            }

            $pivotRow++;
        }

        //        foreach ($matrix as $row) {
        //            foreach ($row as $cell) {
        //                printf('%16.9f', $cell);
        //            }
        //            echo PHP_EOL;
        //        }
        //        echo PHP_EOL;

        // Find X
        foreach ($matrix as $row) {
            $foundZeroes = 0;
            $foundOnes = 0;
            $foundOnesAt = 0;
            for ($col = 0; $col < $size; $col++) {
                $cell = $row[$col];
                if (abs($cell) < 1e-9) {
                    $foundZeroes++;
                } elseif (abs($cell - 1) < 1e-9) {
                    $foundOnes++;
                    $foundOnesAt = $col;
                }
            }
            if ($foundZeroes + $foundOnes === $size && $foundOnes === 1) {
                if ($foundOnesAt === $locationColumnIndex['X']) {
                    return $row[$size].','.$row[$size + 1];
                }
            }
        }

        throw new LogicException('Uh oh!');
    }
}
