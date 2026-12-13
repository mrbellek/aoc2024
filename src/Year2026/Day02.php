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
        $lastInstr = 'r';
        $unusedInstructions = str_split($this->input[0]);
        $instrLength = count($unusedInstructions);
        $length = 0;
        while (count($unusedInstructions) > 0) {
            $index = $this->findLongestDistance($lastInstr, $unusedInstructions);
            $instr = $unusedInstructions[$index];
            unset($unusedInstructions[$index]);
            $length += $this->findDistance($lastInstr, $instr);
            $lastInstr = $instr;
            sleep(1);
        }

        $this->log(sprintf(
            'Total distance after rearranging %d instrunctions: %d',
            $instrLength,
            $length,
        ));
    }

    private function findLongestDistance(string $from, array $list): int
    {
        $maxLength = 0;
        $maxIndex = 0;
        foreach ($list as $i => $instr) {
            $distance = $this->findDistance($from, $instr);
            if ($distance > $maxLength) {
                $maxIndex = $i;
            }
        }
        $this->debug(sprintf(
            'Longest distance from %s in %s is %s (length %d, index %d)',
            $from,
            implode($list),
            $list[$maxIndex],
            $maxLength,
            $maxIndex
        ));

        return $maxIndex;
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