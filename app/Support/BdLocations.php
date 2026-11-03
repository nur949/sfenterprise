<?php

namespace App\Support;

/**
 * Bangladesh districts and thanas with Bangla names and other spellings, from resources/data/bd_locations.php
 * (all 64 districts, every upazila, plus city thanas). Used for the dealer filters and so the dealer search
 * finds "ভালুকা", "Valuka" and "Bhaluka" alike.
 */
class BdLocations
{
    private static ?array $data = null;

    /** District => ['bn' => ..., 'alt' => [...], 'thanas' => [name => ['bn' => ..., 'alt' => [...]]]]. */
    public static function all(): array
    {
        return self::$data ??= require resource_path('data/bd_locations.php');
    }

    /** District => Bangla name, A to Z. */
    public static function districts(): array
    {
        return array_map(fn ($d) => $d['bn'], self::all());
    }

    /** Thana => Bangla name for one district, A to Z; empty for an unknown district. */
    public static function thanas(?string $district): array
    {
        return array_map(fn ($t) => $t['bn'], self::all()[$district]['thanas'] ?? []);
    }

    /**
     * District names, nearest first, for a point inside Bangladesh; empty for a point outside it.
     * Distance to the district centre is close enough to tell which district a visitor is in.
     *
     * @return string[]
     */
    public static function nearestDistricts(float $lat, float $lng): array
    {
        if ($lat < 20.5 || $lat > 26.7 || $lng < 88 || $lng > 92.8) {
            return [];
        }

        $distance = fn (array $p) => (($p[0] - $lat) ** 2) + ((($p[1] - $lng) * cos(deg2rad($lat))) ** 2);
        $centres = array_map($distance, require resource_path('data/bd_district_coords.php'));
        asort($centres);

        return array_keys($centres);
    }

    /** Every thana name in the country, for the admin suggestions. */
    public static function thanaNames(): array
    {
        $names = [];
        foreach (self::all() as $district) {
            array_push($names, ...array_keys($district['thanas']));
        }

        return array_values(array_unique($names));
    }

    /** Search words for a district and thana: Bangla names plus other spellings, normalised. */
    public static function keywords(?string $district, ?string $thana): string
    {
        $d = self::all()[$district] ?? null;
        $words = $d ? [$d['bn'], ...$d['alt']] : [];

        if ($d && $thana && ($t = $d['thanas'][$thana] ?? null)) {
            array_push($words, $t['bn'], ...$t['alt']);
        }

        return self::normalize(implode(' ', $words));
    }

    /**
     * Places whose name (English, Bangla or another spelling) is what the visitor typed, e.g. "সাভার" or
     * "Valuka". Whole-name matches only, so a short query does not pull in half the country.
     *
     * @return array<int, array{district: string, thana: ?string, names: string[]}> names = English spellings
     */
    public static function match(string $term): array
    {
        $needle = self::normalize(trim($term));
        if (mb_strlen($needle) < 3) {
            return [];
        }

        $is = fn (array $names) => in_array($needle, array_map([self::class, 'normalize'], $names), true);
        $latin = fn (array $names) => array_values(array_filter($names, fn ($n) => ! preg_match('/\p{Bengali}/u', $n)));

        $found = [];
        foreach (self::all() as $district => $d) {
            if ($is([$district, $d['bn'], ...$d['alt']])) {
                $found[] = ['district' => $district, 'thana' => null, 'names' => $latin([$district, ...$d['alt']])];
            }
            foreach ($d['thanas'] as $thana => $t) {
                if ($is([$thana, $t['bn'], ...$t['alt']])) {
                    $found[] = ['district' => $district, 'thana' => $thana, 'names' => $latin([$thana, ...$t['alt']])];
                }
            }
        }

        return $found;
    }

    /**
     * Folds spelling differences people make when typing Bangla (ণ/ন, ী/ি, ূ/ু, nukta letters, chandrabindu)
     * and drops the apostrophe in "Cox's", so stored keywords and the typed query meet in the middle.
     */
    public static function normalize(string $text): string
    {
        return mb_strtolower(strtr($text, [
            "\u{09A3}" => "\u{09A8}", // ণ => ন
            "\u{09C0}" => "\u{09BF}", // ী => ি
            "\u{09C2}" => "\u{09C1}", // ূ => ু
            "\u{0981}" => '',         // chandrabindu
            "\u{09DC}" => "\u{09A1}", // ড় => ড
            "\u{09DD}" => "\u{09A2}", // ঢ় => ঢ
            "\u{09DF}" => "\u{09AF}", // য় => য
            "\u{09BC}" => '',         // nukta, for the two-character forms of the three above
            "'" => '', "\u{2019}" => '',
        ]));
    }
}
