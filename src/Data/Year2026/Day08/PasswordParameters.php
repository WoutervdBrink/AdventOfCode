<?php

namespace Knevelina\AdventOfCode\Data\Year2026\Day08;

use InvalidArgumentException;
use Knevelina\AdventOfCode\InputManipulator;

class PasswordParameters
{
    public function __construct(
        public readonly string $seed,
        public readonly int $start,
        public readonly int $length
    ) {}

    public int $targetLength {
        get {
            return $this->start + $this->length;
        }
    }

    public static function parse(string $input): self
    {
        $lines = InputManipulator::splitLines($input, manipulator: fn (string $line): array => explode(': ', $line));
        if (count($lines) < 3) {
            throw new InvalidArgumentException('Invalid input: contains '.count($lines).' but must contain at least 3 lines');
        }

        return new self($lines[0][1], (int) $lines[1][1], (int) $lines[2][1]);
    }
}
