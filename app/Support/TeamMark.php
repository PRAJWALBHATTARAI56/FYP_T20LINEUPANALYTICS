<?php

namespace App\Support;

class TeamMark
{
    public static function for(string $team): array
    {
        $codes = self::codes();
        $code = $codes[$team] ?? null;

        return [
            'team' => $team,
            'code' => $code,
            'short' => self::short($team),
        ];
    }

    public static function codes(): array
    {
        return [
            'Argentina' => 'ar',
            'Australia' => 'au',
            'Austria' => 'at',
            'Bahamas' => 'bs',
            'Bahrain' => 'bh',
            'Bangladesh' => 'bd',
            'Barbados' => 'bb',
            'Belgium' => 'be',
            'Belize' => 'bz',
            'Bermuda' => 'bm',
            'Bhutan' => 'bt',
            'Botswana' => 'bw',
            'Brazil' => 'br',
            'Bulgaria' => 'bg',
            'Cambodia' => 'kh',
            'Cameroon' => 'cm',
            'Canada' => 'ca',
            'Cayman Islands' => 'ky',
            'Chile' => 'cl',
            'China' => 'cn',
            'Cook Islands' => 'ck',
            'Costa Rica' => 'cr',
            'Croatia' => 'hr',
            'Cyprus' => 'cy',
            'Czech Republic' => 'cz',
            'Denmark' => 'dk',
            'England' => 'gb-eng',
            'Estonia' => 'ee',
            'Eswatini' => 'sz',
            'Falkland Islands' => 'fk',
            'Fiji' => 'fj',
            'Finland' => 'fi',
            'France' => 'fr',
            'Gambia' => 'gm',
            'Germany' => 'de',
            'Ghana' => 'gh',
            'Gibraltar' => 'gi',
            'Greece' => 'gr',
            'Guernsey' => 'gg',
            'Hong Kong' => 'hk',
            'Hungary' => 'hu',
            'ICC World XI' => 'xi',
            'India' => 'in',
            'Indonesia' => 'id',
            'Iran' => 'ir',
            'Ireland' => 'ie',
            'Isle of Man' => 'im',
            'Israel' => 'il',
            'Italy' => 'it',
            'Ivory Coast' => 'ci',
            'Japan' => 'jp',
            'Jersey' => 'je',
            'Kenya' => 'ke',
            'Kuwait' => 'kw',
            'Lesotho' => 'ls',
            'Luxembourg' => 'lu',
            'Malawi' => 'mw',
            'Malaysia' => 'my',
            'Maldives' => 'mv',
            'Mali' => 'ml',
            'Malta' => 'mt',
            'Mexico' => 'mx',
            'Mongolia' => 'mn',
            'Mozambique' => 'mz',
            'Myanmar' => 'mm',
            'Namibia' => 'na',
            'Nepal' => 'np',
            'Netherlands' => 'nl',
            'New Zealand' => 'nz',
            'Nigeria' => 'ng',
            'Norway' => 'no',
            'Oman' => 'om',
            'Pakistan' => 'pk',
            'Panama' => 'pa',
            'Papua New Guinea' => 'pg',
            'Peru' => 'pe',
            'Philippines' => 'ph',
            'Portugal' => 'pt',
            'Qatar' => 'qa',
            'Romania' => 'ro',
            'Rwanda' => 'rw',
            'Samoa' => 'ws',
            'Saudi Arabia' => 'sa',
            'Scotland' => 'gb-sct',
            'Serbia' => 'rs',
            'Seychelles' => 'sc',
            'Sierra Leone' => 'sl',
            'Singapore' => 'sg',
            'Slovenia' => 'si',
            'South Africa' => 'za',
            'South Korea' => 'kr',
            'Spain' => 'es',
            'Sri Lanka' => 'lk',
            'St Helena' => 'sh',
            'Suriname' => 'sr',
            'Swaziland' => 'sz',
            'Sweden' => 'se',
            'Switzerland' => 'ch',
            'Tanzania' => 'tz',
            'Thailand' => 'th',
            'Timor-Leste' => 'tl',
            'Turkey' => 'tr',
            'Turks and Caicos Island' => 'tc',
            'Uganda' => 'ug',
            'United Arab Emirates' => 'ae',
            'United States of America' => 'us',
            'Uzbekistan' => 'uz',
            'Vanuatu' => 'vu',
            'West Indies' => 'wi',
            'Zambia' => 'zm',
            'Zimbabwe' => 'zw',
        ];
    }

    private static function short(string $team): string
    {
        $parts = preg_split('/\s+/', trim($team)) ?: [];
        if (count($parts) === 1) {
            return strtoupper(substr($parts[0], 0, 2));
        }

        $letters = '';
        foreach ($parts as $part) {
            $letters .= strtoupper(substr($part, 0, 1));
            if (strlen($letters) === 2) {
                break;
            }
        }

        return $letters !== '' ? $letters : 'T';
    }
}
