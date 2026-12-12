<?php
declare(strict_types=1);

final class Cfg_Cheat
{
    public const BUILD = 'ab8m-86cfd3';
    private const SCORES = ["core" => 3, "utils" => 8, "misc" => 2];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// 7ufc-efc8
