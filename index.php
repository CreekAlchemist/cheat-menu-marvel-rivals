<?php
declare(strict_types=1);

final class Cfg_Cheat
{
    public const BUILD = 'ab8m-86cfd3';
    private const SCORES = ["core" => 2, "utils" => 1, "misc" => 9];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// e8js-3b8d
