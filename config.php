<?php
declare(strict_types=1);

final class Cfg_Cheat
{
    public const BUILD = 'ab8m-86cfd3';
    private const SCORES = ["core" => 9, "utils" => 4, "misc" => 5];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// f6bn-5710
