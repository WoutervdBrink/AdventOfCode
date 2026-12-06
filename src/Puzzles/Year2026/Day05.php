<?php

namespace Knevelina\AdventOfCode\Puzzles\Year2026;

use Ds\Queue;
use Ds\Set;
use Knevelina\AdventOfCode\Contracts\PuzzleSolver;
use Knevelina\AdventOfCode\Data\Year2026\Day05\Button;
use Knevelina\AdventOfCode\Data\Year2026\Day05\Op;
use Knevelina\AdventOfCode\InputManipulator;
use Override;

class Day05 implements PuzzleSolver
{
    /**
     * @return array<int, Button>
     */
    private static function parseInput(string $input): array
    {
        return InputManipulator::splitLines($input, delimiter: ' ', manipulator: function (string $button): object {
            $button = trim($button, '[]');

            if ($button === 'oct' || $button === 'bksp') {
                return new Button($button === 'oct' ? Op::Oct : Op::Bksp);
            }

            if (is_numeric($button)) {
                return new Button(Op::Append, intval($button));
            }

            if ($button[0] === '*' || $button[0] === '/') {
                return new Button($button[0] === '*' ? Op::Multiply : Op::Divide, intval(substr($button, 1)));
            }

            $button = explode('->', $button, 2);

            return new Button(Op::Replace, intval($button[0]), intval($button[1]));
        });
    }

    #[Override]
    public function part1(string $input): int
    {
        $buttons = self::parseInput($input);

        /** @var Set<int> $numbers */
        $numbers = new Set;
        $numbers->add(0);

        /** @var Queue<array{value: int, pressed: int}> $queue */
        $queue = new Queue;
        $queue->push(['value' => 0, 'pressed' => 0]);

        while (! $queue->isEmpty()) {
            /** @var array{value: int, pressed: int} $state */
            $state = $queue->pop();

            foreach ($buttons as $button) {
                $applied = $button->apply($state['value']);
                if ($state['pressed'] < 2 && ! $numbers->contains($applied)) {
                    $queue->push(['value' => $applied, 'pressed' => $state['pressed'] + 1]);
                }
                $numbers->add($applied);
            }
        }

        return $numbers->sum();
    }

    #[Override]
    public function part2(string $input): int
    {
        $buttons = self::parseInput($input);

        /** @var Set<int> $numbers */
        $numbers = new Set;
        $numbers->add(0);

        /** @var Queue<array{value: int, pressed: int}> $queue */
        $queue = new Queue;
        $queue->push(['value' => 0, 'pressed' => 0]);

        while (! $queue->isEmpty()) {
            /** @var array{value: int, pressed: int} $state */
            $state = $queue->pop();

            foreach ($buttons as $button) {
                $applied = $button->apply($state['value']);
                if ($applied <= 9999 && ! $numbers->contains($applied)) {
                    $numbers->add($applied);
                    $queue->push(['value' => $applied, 'pressed' => $state['pressed'] + 1]);
                }
            }
        }

        return $numbers->sum();
    }
}
