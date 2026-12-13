<?php

declare(strict_types=1);

namespace AdventOfCode;

use AdventOfCode\Helpers\GlobHelper;
use AdventOfCode\Helpers\InputHelper;
use AdventOfCode\Helpers\Logger;
use function sprintf;

class DayRunner
{
    private string $yearPrefix;
    private string $dayPrefix;

    public const ENV_TEST = 'test';
    public const ENV_LIVE = 'live';

    private string $home;
    private array $availableDays = [];
    private int $selectedYear;
    private string $selectedDay; //string because leading zero, e.g. 08
    private int $selectedPart;
    private string $selectedEnv;

    //Markdown thingies
    private string $star = '*';
    private string $inProgress = '.';
    private string $bold = '';

    public function __construct(
        private readonly GlobHelper $globHelper,
        private readonly Logger     $logger,
        private readonly string     $campaign = 'aoc',
        array                       $argv = [],
    )
    {
        $this->home = (string)getcwd();

        $this->yearPrefix = match ($this->campaign) {
            'aoc' => 'Year',    //Advent of Code
            'ec' => 'EC',       //Everybody Codes
        };
        $this->dayPrefix = match ($this->campaign) {
            'aoc' => 'Day',
            'ec' => 'Quest',
        };

        $this->scanAvailableDays();

        if (count($argv) > 1) {
            $this->parseArguments($argv);
        } else {
            $this->selectedYear = $this->getMostRecentYear();
            $this->selectedDay = $this->getMostRecentDay($this->selectedYear);

            //TODO fix, this is broken
            $className = sprintf('AdventOfCode\%1$s%2$d\\Day%3$02d', $this->yearPrefix, $this->selectedYear, $this->selectedDay);
            $this->selectedPart = $className::PART1_COMPLETE ? 2 : 1;

            $this->selectedEnv = self::ENV_TEST;

            $this->showMenu();
        }
    }

    private function showMenu(): void
    {
        /**
         * when no arguments, show menu:
         * - [ENTER] run most recent day+part on test
         * - [1] Change above to live
         * - [2] Change part to [other part]
         * - [3] Change day (submenu)
         * - [4] Change year (submenu)
         * - [r] Completion report
         */
        $this->logger->log('Choose a puzzle solution to run:');
        $this->printSelectedYearDayPart();
        $this->printMenu();

        $input = $this->getInput('>');
        $this->processInput($input);
    }

    private function processInput(string $input): void
    {
        switch ($input) {
            case '':
                $this->runSelected();
                break;
            case '1':
                $this->flipEnv();
                $this->showMenu();
                break;
            case '2':
                $this->flipPart();
                $this->showMenu();
                break;
            case '3':
                $this->showDayMenu();
                break;
            case '4':
                $this->showYearMenu();
                break;
            case 'r':
                $this->createCompletionReport();
                break;
            case 'q':
            case 'x':
                return;
        }
    }

    private function parseArguments(array $argv): void
    {
        /**
         * CLI arguments accepted:
         * runday.php [year] [day] [part] [test|live] - run specified part (default env is test, i.e. sample input)
         *    e.g. runday.php 2015 08 1 live - run part 1 of the day 8 problem from AoC 2015 with live puzzle input
         * runday.php r - generate plaintext completion report
         * rundat.php r md - generate markdown completionreport for github readme
         */
        if (is_numeric($argv[1])) {
            $year = $argv[1] ?? (int)date('Y');
            $day = $argv[2] ?? '01';
            $part = $argv[3] ?? 1;
            $dataSet = $argv[4] ?? 'test';

            $this->runDay((int)$year, $day, (int)$part, $dataSet);
        } elseif ($argv[1] === 'r') {
            if ($argv[2] === 'md') {
                $this->star = ':star:';
                $this->inProgress = ':construction_worker:';
                $this->bold = '**';
            }
            $this->createCompletionReport();
        }
    }

    private function scanAvailableDays(): void
    {
        $years = $this->globHelper->getYears();
        foreach ($years as $yearStr) {
            $year = (int)str_replace($this->yearPrefix, '', $yearStr);
            $this->availableDays[$year] = array_map(
                fn(string $day) => str_replace($this->dayPrefix, '', $day),
                $this->globHelper->getDays($year)
            );
        }
    }

    private function printSelectedYearDayPart(): void
    {
        $this->logger->log(sprintf(
            '[ ] Year%d / Day%s / Part%d / %s',
            $this->selectedYear,
            $this->selectedDay,
            $this->selectedPart,
            strtoupper($this->selectedEnv)
        ));
    }

    private function printMenu(): void
    {
        $this->logger->log(sprintf(
            '[1] Change env to %s',
            strtoupper($this->selectedEnv === self::ENV_TEST ? self::ENV_LIVE : self::ENV_TEST)
        ));
        $this->logger->log(sprintf('[2] Change part to %d', $this->selectedPart === 1 ? 2 : 1));
        $this->logger->log('[3] Change day...');
        $this->logger->log('[4] Change year...');
        $this->logger->log('[r] Completion report');
        $this->logger->log('[x] Exit');
    }

    private function flipEnv(): void
    {
        $this->selectedEnv = $this->selectedEnv === self::ENV_TEST ? self::ENV_LIVE : self::ENV_TEST;
    }

    private function flipPart(): void
    {
        $this->selectedPart = $this->selectedPart === 1 ? 2 : 1;
    }

    private function getMostRecentDay(int $year): string
    {
        return $this->availableDays[$year][0];
    }

    private function getMostRecentYear(): int
    {
        return array_keys($this->availableDays)[0];
    }

    private function showDayMenu(): void
    {
        $this->logger->log(sprintf(PHP_EOL . 'Choose a day from year %d:', $this->selectedYear));
        foreach ($this->availableDays[$this->selectedYear] as $day) {
            $this->logger->log(sprintf('[%1$d] Day%1$02d', $day));
        }
        $input = $this->getInput('>');
        if (is_numeric($input)) {
            $this->selectedDay = str_pad($input, 2, '0', STR_PAD_LEFT);
        }

        $this->showMenu();
    }

    private function showYearMenu(): void
    {
        $this->logger->log(PHP_EOL . 'Choose a year:');
        $years = array_keys($this->availableDays);
        foreach ($years as $year) {
            $this->logger->log(sprintf('[%1$d] Year%1$d', $year));
        }
        $input = $this->getInput('>');
        if (is_numeric($input) && in_array(intval($input), $years)) {
            $this->selectedYear = (int)$input;
            $this->selectedDay = $this->availableDays[$year][0];
        } else {
            $this->logger->log(sprintf('Invalid year "%s"', $input));
        }

        $this->showMenu();
    }

    private function runSelected(): void
    {
        $this->runDay(
            $this->selectedYear,
            $this->selectedDay,
            $this->selectedPart,
            $this->selectedEnv
        );
    }

    private function runDay(int $year, string $day, int $part, string $dataSet): void
    {
        $classFile = sprintf('%1$s/src/%2$s%3$d/%4$s%5$02d.php', $this->home, $this->yearPrefix, $year, $this->dayPrefix, $day);

        chdir($this->home);
        if (is_readable($classFile) === false) {
            // e.g. Cannot find class file for Year2015/Day12!
            $this->logger->fatal(sprintf('FATAL: Cannot find class file for %s%d/%s%s!', $this->yearPrefix, $year, $this->dayPrefix, $day));
            $this->logger->fatal($classFile);
            exit(1);
        }
        $this->logger->log(sprintf('Loading file %s..', $classFile));

        $className = sprintf('AdventOfCode\%1$s%2$d\\%3$s%4$02d', $this->yearPrefix, $year, $this->dayPrefix, $day);
        $this->logger->log(sprintf('Loading class %s..', $className));
        $obj = new $className(new InputHelper($this->campaign), $this->logger, $dataSet, $part);

        $this->logger->log(sprintf('Running part%d with %s data!', $part, $dataSet));
        $this->logger->log(str_repeat('=', 30));
        $partFunc = sprintf('part%d', $part);

        $t = microtime(true);
        $obj->{$partFunc}();
        $runtime = microtime(true) - $t;

        $this->logger->log(str_repeat('=', 30));
        if ($runtime < 0.1) {
            $this->logger->log(sprintf('Runtime: %1$.3f us', 1_000_000 * $runtime));
        } elseif ($runtime < 1) {
            $this->logger->log(sprintf('Runtime: %1$.3f ms', 1_000 * $runtime));
        } else {
            $this->logger->log(sprintf('Runtime: %1$.3f s', $runtime));
        }
    }

    private function getInput(string $prompt): string
    {
        echo $prompt;
        $userInput = fgets(fopen('php://stdin', 'rb')) ?: '';

        return rtrim($userInput);
    }

    private function createCompletionReport(): void
    {
        if (count($this->availableDays) === 0) {
            printf('No year folders found in %s', $this->home . '/src' . PHP_EOL);
            exit(1);
        }
        $completedDays = [];

        chdir($this->home);
        foreach ($this->availableDays as $year => $days) {
            $completedDays[$year] = [];
            sort($days);
            foreach ($days as $day) {
                $completedDays[$year][$day] = $this->inProgress;
                $className = sprintf('AdventOfCode\Year%1$d\\Day%2$02d', $year, $day);
                if ($className::PART1_COMPLETE) {
                    $completedDays[$year][$day] = $this->star;
                }
                if ($className::PART2_COMPLETE) {
                    $completedDays[$year][$day] = $this->star . $this->star;
                }
            }
        }

        $this->showCompletionReport($completedDays);
    }

    private function showCompletionReport(array $completedDays): void
    {
        ksort($completedDays);
        $years = array_keys($completedDays);
        print '|       | ' . implode(' | ', $years) . ' |' . PHP_EOL;
        print '| :---  |';
        print str_repeat(' :--: |', count($years)) . PHP_EOL;
        for ($i = 1; $i <= 25; $i++) {
            $day = str_pad((string)$i, 2, '0', STR_PAD_LEFT);
            printf('|Day %s |  ', $day);
            foreach ($years as $year) {
                print str_pad($completedDays[$year][$day] ?? '', 4, ' ', STR_PAD_RIGHT);
                echo '|  ';
            }
            echo PHP_EOL;
        }
        print '|' . $this->bold . 'Total' . $this->bold . '  | ';

        foreach ($completedDays as $year => $days) {
            $maxStarCount = $year >= 2025 ? 24 : 50;
            $starCount = substr_count(implode('', $days), $this->star);
            if ($starCount === $maxStarCount) {
                print $this->bold . '100%' . $this->bold . ' | ';
            } else {
                print $this->bold . floor($starCount * 100 / $maxStarCount) . '%' . $this->bold . '  | ';
            }
        }
        echo PHP_EOL;
    }
}
