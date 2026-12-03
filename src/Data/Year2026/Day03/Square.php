<?php

namespace Knevelina\AdventOfCode\Data\Year2026\Day03;

readonly class Square
{
    public function __construct(
        public int $x,
        public int $Y,
        public int $dX,
        public int $dY,
    ) {}
}
