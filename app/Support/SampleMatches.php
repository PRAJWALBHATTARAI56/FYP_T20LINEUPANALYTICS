<?php

namespace App\Support;

class SampleMatches
{
    public static function all(): array
    {
        return [
            [
                'id' => 'SAMP-01',
                'title' => 'Sample innings 1',
                'xi' => [
                    ['name' => 'A. Sharma', 'role' => 'opener'],
                    ['name' => 'B. Khan', 'role' => 'opener'],
                    ['name' => 'C. Rai', 'role' => 'batter'],
                    ['name' => 'D. Thapa', 'role' => 'batter'],
                    ['name' => 'E. Gurung', 'role' => 'batter'],
                    ['name' => 'F. Lama', 'role' => 'all-rounder'],
                    ['name' => 'G. Poudel', 'role' => 'wicketkeeper'],
                    ['name' => 'H. Magar', 'role' => 'bowler'],
                    ['name' => 'I. Karki', 'role' => 'bowler'],
                    ['name' => 'J. Basnet', 'role' => 'death bowler'],
                    ['name' => 'K. Shrestha', 'role' => 'bowler'],
                ],
                'bench' => [
                    'opener' => 'L. Adhikari',
                    'batter' => 'M. Tamang',
                    'all-rounder' => 'N. Bhandari',
                    'wicketkeeper' => 'O. KC',
                    'bowler' => 'P. Rana',
                    'death bowler' => 'P. Rana',
                ],
                'base' => ['runs' => 172, 'wickets' => 6],
                'after' => [
                    'A. Sharma' => ['runs' => 161, 'wickets' => 6],
                    'J. Basnet' => ['runs' => 184, 'wickets' => 5],
                    'F. Lama' => ['runs' => 168, 'wickets' => 6],
                ],
            ],
            [
                'id' => 'SAMP-02',
                'title' => 'Sample innings 2',
                'xi' => [
                    ['name' => 'R. Oli', 'role' => 'opener'],
                    ['name' => 'S. KC', 'role' => 'opener'],
                    ['name' => 'T. Maharjan', 'role' => 'batter'],
                    ['name' => 'U. Joshi', 'role' => 'batter'],
                    ['name' => 'V. Pant', 'role' => 'batter'],
                    ['name' => 'W. Ghale', 'role' => 'all-rounder'],
                    ['name' => 'X. Dong', 'role' => 'wicketkeeper'],
                    ['name' => 'Y. Limbu', 'role' => 'bowler'],
                    ['name' => 'Z. Rai', 'role' => 'bowler'],
                    ['name' => 'A. BK', 'role' => 'death bowler'],
                    ['name' => 'B. Chaudhary', 'role' => 'bowler'],
                ],
                'bench' => [
                    'opener' => 'C. Subba',
                    'batter' => 'D. Ale',
                    'all-rounder' => 'E. Waiba',
                    'wicketkeeper' => 'F. Magar',
                    'bowler' => 'G. Pun',
                    'death bowler' => 'G. Pun',
                ],
                'base' => ['runs' => 158, 'wickets' => 7],
                'after' => [
                    'R. Oli' => ['runs' => 149, 'wickets' => 7],
                    'A. BK' => ['runs' => 171, 'wickets' => 6],
                    'W. Ghale' => ['runs' => 155, 'wickets' => 7],
                ],
            ],
        ];
    }
}
