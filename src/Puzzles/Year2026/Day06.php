<?php

namespace Knevelina\AdventOfCode\Puzzles\Year2026;

use Ds\Map;
use Ds\Set;
use Knevelina\AdventOfCode\Contracts\PuzzleSolver;
use Knevelina\AdventOfCode\Data\Structures\Graph\Graph;
use Knevelina\AdventOfCode\Data\Structures\Graph\Vertex;
use LogicException;
use Override;

class Day06 implements PuzzleSolver
{
    /**
     * @return Graph<int>
     */
    private static function parseInput(string $input): Graph
    {
        $graph = new Graph;

        $input = explode("\n", $input);

        /** @var Map<int, Vertex<int>> $vertices */
        $vertices = new Map;

        /** @var array<int, array{0: int, 1: array<int>}> $connections */
        $connections = [];

        foreach ($input as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $line = explode('-', $line, 2);
            $id = (int) $line[0];
            if (! $vertices->hasKey($id)) {
                $vertices->put($id, $graph->createVertex(label: $id, value: $id));
            }
            $targets = array_map(intval(...), explode(',', $line[1]));
            foreach ($targets as $target) {
                if (! $vertices->hasKey($target)) {
                    $vertices->put($target, $graph->createVertex(label: $target, value: $target));
                }
            }
            $connections[] = [$id, $targets];
        }

        foreach ($connections as $connection) {
            $vertex = $vertices->get($connection[0]);
            foreach ($connection[1] as $target) {
                $graph->addEdge($vertex, $vertices->get($target));
                $graph->addEdge($vertices->get($target), $vertex);
            }
        }

        return $graph;
    }

    #[Override]
    public function part1(string $input): int
    {
        $graph = self::parseInput($input);

        /** @var Set<Vertex<int>> $minVertices */
        $minVertices = new Set;
        $minLength = PHP_INT_MAX;

        /** @var Set<Vertex<int>> $maxVertices */
        $maxVertices = new Set;
        $maxLength = 0;

        foreach ($graph->getVertices() as $vertex) {
            $incidence = $vertex->getIncidenceFrom();

            if ($incidence > $maxLength) {
                $maxLength = $incidence;
                $maxVertices->clear();
            }

            if ($incidence === $maxLength) {
                $maxVertices->add($vertex);
            }

            if ($incidence < $minLength) {
                $minLength = $incidence;
                $minVertices->clear();
            }

            if ($incidence === $minLength) {
                $minVertices->add($vertex);
            }
        }

        foreach ($maxVertices as $vertex) {
            /** @var ?int $dist */
            $dist = null;

            foreach ($minVertices as $corner) {
                $cornerDist = $graph->bfs($vertex, $corner);
                if ($dist === null) {
                    $dist = $cornerDist;
                } elseif ($dist !== $cornerDist) {
                    continue 2;
                }
            }

            return $vertex->value;
        }

        return 0;
    }

    #[Override]
    public function part2(string $input): string
    {
        $graph = self::parseInput($input);

        /** @var Set<Vertex<int>> $placed */
        $placed = new Set;

        $size = (int) ($graph->getVertices()
                |> count(...)
                |> sqrt(...));

        /** @var array<int, array<int, ?Vertex<int>>> $grid */
        $grid = array_fill(0, $size, []);
        for ($i = 0; $i < $size; $i++) {
            $grid[$i] = array_fill(0, $size, null);
        }

        $firstCorner = array_find($graph->getVertices(), fn (Vertex $vertex): bool => $vertex->getIncidenceFrom() === 2);
        if ($firstCorner === null) {
            throw new LogicException('Cannot find first corner');
        }
        $placed->add($firstCorner);
        $grid[0][0] = $firstCorner;

        $firstEdge = array_first($firstCorner->getNeighbors());
        if ($firstEdge === null) {
            throw new LogicException('Cannot find first edge');
        }
        $placed->add($firstEdge);
        $grid[0][1] = $firstEdge;

        for ($x = 2; $x < $size; $x++) {
            $previous = $grid[0][$x - 1];
            $neighbors = $previous->getNeighbors();
            $nextPiece = array_find($neighbors, fn (Vertex $neighbor): bool => $neighbor->getIncidenceFrom() !== 4 && ! $placed->contains($neighbor));
            if ($nextPiece === null) {
                throw new LogicException('At x='.$x.': cannot find next piece');
            }
            $placed->add($nextPiece);
            $grid[0][$x] = $nextPiece;
        }

        for ($y = 1; $y < $size; $y++) {
            for ($x = 0; $x < $size; $x++) {
                $topNeighbor = $grid[$y - 1][$x];
                $options = $topNeighbor->getNeighbors();
                $nextPiece = array_find($options, fn (Vertex $neighbor): bool => ! $placed->contains($neighbor));
                if ($nextPiece === null) {
                    throw new LogicException('At x='.$x.', y='.$y.': cannot find next piece');
                }
                $placed->add($nextPiece);
                $grid[$y][$x] = $nextPiece;
            }
        }

        $pos = [
            1 => ['x' => null, 'y' => null],
            2 => ['x' => null, 'y' => null],
            2026 => ['x' => null, 'y' => null],
        ];

        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x < $size; $x++) {
                foreach ([1, 2, 2026] as $id) {
                    if ($grid[$y][$x]->value === $id) {
                        $pos[$id] = ['x' => $x, 'y' => $y];
                    }
                }
            }
        }

        // Actual positions:
        // 1 is at (47,30)
        // 2 is at (29,59)
        // 3 is at (56,35) (not relevant)

        foreach ([false, true] as $swapAxes) {
            foreach ([false, true] as $flipX) {
                foreach ([false, true] as $flipY) {
                    $x1 = $pos[1]['x'];
                    $y1 = $pos[1]['y'];

                    $x2 = $pos[2]['x'];
                    $y2 = $pos[2]['y'];

                    $x2026 = $pos[2026]['x'];
                    $y2026 = $pos[2026]['y'];

                    if ($swapAxes) {
                        [$x1, $y1, $x2, $y2] = [$y1, $x1, $y2, $x2];
                        [$x2026, $y2026] = [$y2026, $x2026];
                    }

                    if ($flipX) {
                        [$x1, $x2] = [-$x1, -$x2];
                        $x2026 = -$x2026;
                    }

                    if ($flipY) {
                        [$y1, $y2] = [-$y1, -$y2];
                        $y2026 = -$y2026;
                    }

                    if (($x1 - $x2 === 47 - 29) && ($y1 - $y2 === 30 - 59)) {
                        // Found the correct orientation!
                        $offsetX = 47 - $x1; // 47 = offsetX + x1
                        $offsetY = 30 - $y1; // 30 = offsetY + y1

                        $x2026 += $offsetX;
                        $y2026 += $offsetY;

                        return $x2026.','.$y2026;
                    }
                }
            }
        }

        return '';
    }
}
