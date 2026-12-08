<?php

namespace Knevelina\AdventOfCode\Data\Year2026\Day07;

readonly class Constraint
{
    public function __construct(
        public ConstraintType $type,
        /** @var string|array{0: string, 1:string} $targets */
        public string|array $targets,
        public ?int $dx = 0,
        public ?int $dy = 0,
    ) {}
}
