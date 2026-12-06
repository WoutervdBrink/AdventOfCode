<?php

namespace Knevelina\AdventOfCode\Data\Year2026\Day05;

readonly class Button
{
    public function __construct(
        public Op $op,
        public ?int $a = null,
        public ?int $b = null,
    ) {}

    public function __toString(): string
    {
        return match ($this->op) {
            Op::Append => '['.$this->a.']',
            Op::Multiply => '[*'.$this->a.']',
            Op::Divide => '[/'.$this->a.']',
            Op::Replace => '['.$this->a.'->'.$this->b.']',
            Op::Oct => '[oct]',
            Op::Bksp => '[bksp]',
        };
    }

    public function apply(int $displayed): int
    {
        return intval(match ($this->op) {
            Op::Append => $displayed * 10 + $this->a,
            Op::Multiply => $displayed * $this->a,
            Op::Divide => floor($displayed / $this->a),
            Op::Replace => str_replace($this->a, $this->b, $displayed),
            Op::Oct => decoct($displayed),
            Op::Bksp => $displayed === 0 ? 0 : substr($displayed, 0, -1),
        });
    }
}
