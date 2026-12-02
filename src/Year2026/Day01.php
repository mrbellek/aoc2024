<?php

declare(strict_types=1);

namespace AdventOfCode\Year2026;

use AdventOfCode\AbstractDay;

class Day01 extends AbstractDay
{
    public const PART1_COMPLETE = true;
    public const PART2_COMPLETE = true;

    public function part1(): void
    {
        $tally = $this->getTally();
        arsort($tally);
        $top3 = array_keys(array_slice($tally, 0, 3, true));
        $this->log(sprintf('Top 3 IDs: %s, product is %d', implode(',', $top3), array_product($top3)));
    }

    public function part2(): void
    {
        $tally = $this->getTally();
        asort($tally);
        $bottom3 = array_keys(array_slice($tally, 0, 3, true));
        $this->log(sprintf('Bottom 3 IDs: %s, product is %d', implode(',', $bottom3), array_product($bottom3)));
    }

    private function getTally(): array
    {

        $tally = [];
        foreach ($this->input as $line) {
            if (!isset($tally[$line])) {
                $tally[$line] = 0;
            }
            $tally[$line]++;
        }

        return $tally;
    }
}