<?php

namespace Knevelina\AdventOfCode\Data\Year2026\Day07;

use Ds\Set;

class Location
{
    /** @var Set<Constraint> */
    public Set $constraints;

    public function __construct(
        public string $id,
        public ?int $x = null,
        public ?int $y = null,
        /**
         * @var Set<Constraint> $constraints
         */
        $constraints = null,
    ) {
        $this->constraints = $constraints ?? new Set;
    }

    public function isFound(): bool
    {
        return $this->x !== null && $this->y !== null;
    }
}
