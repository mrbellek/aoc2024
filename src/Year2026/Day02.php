<?php

declare(strict_types=1);

namespace AdventOfCode\Year2026;

use AdventOfCode\AbstractDay;

class Day02 extends AbstractDay
{
    public const PART1_COMPLETE = true;
    public const PART2_COMPLETE = false;

    private const PATTERN = 'roygbv';

    public function part1(): void
    {
        $instructions = str_split($this->input[0]);
        $length = 0;
        $from = 'r';
        foreach ($instructions as $to) {
            $length += $this->findDistance($from, $to);
            $from = $to;
        }

        $this->log(sprintf(
            'Total distance after %d instrunctions: %d',
            count($instructions),
            $length,
        ));
    }

    public function part2(): void
    {

    }

    private function findDistance(string $from, string $to): int
    {
        $pattern = self::PATTERN . self::PATTERN;
        $fromPos = strpos($pattern, $from);
        $toPos = strpos($pattern, $to, $fromPos + 1);
        $this->debug(sprintf(
            'Distance from %s to %s in %s: %d',
            $from,
            $to,
            $pattern,
            $toPos - $fromPos,
        ));

        return $toPos - $fromPos;
    }
}