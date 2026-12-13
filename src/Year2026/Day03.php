<?php

declare(strict_types=1);

namespace AdventOfCode\Year2026;

use AdventOfCode\AbstractDay;
use AdventOfCode\Traits\MatrixTrait;

class Day03 extends AbstractDay
{
    use MatrixTrait;

    public const PART1_COMPLETE = false;
    public const PART2_COMPLETE = false;

    public function part1(): void
    {
        $this->printMatrix();
        foreach ($this->matrix as $row) {
            foreach ($row as $cell) {
                if ($cell === '#') {
                    //tree!
                    //find tree squares
                }
            }
        }
    }

    public function part2(): void
    {
    }
}