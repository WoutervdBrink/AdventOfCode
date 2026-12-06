<?php

namespace Knevelina\AdventOfCode\Puzzles\Year2026;

use Ds\Map;
use Ds\Set;
use Knevelina\AdventOfCode\Contracts\PuzzleSolver;
use Knevelina\AdventOfCode\Data\Structures\Graph\Graph;
use Knevelina\AdventOfCode\Data\Structures\Graph\Vertex;
use Override;

class Day06 implements PuzzleSolver
{
    private static function parseInput(string $input): Graph
    {
        $graph = new Graph;

        $input = explode("\n", $input);

        /** @var Map<int, Vertex> $vertices */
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
    public function part2(string $input): int
    {
        return 0;
    }
}
