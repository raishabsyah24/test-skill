<?php

namespace App\Services;

class SkillTestService
{
    /** 1️⃣ String → Slug (URL friendly) — huruf kecil, non-alfanumerik jadi '-', tanpa '--' ganda. */
    public static function toSlug(string $text): string
    {
        $text = mb_strtolower($text, 'UTF-8');
        // Ganti semua non huruf/angka dengan '-'
        $text = preg_replace('/[^a-z0-9]+/u', '-', $text);
        // Hilangkan duplikasi '-'
        $text = preg_replace('/-+/u', '-', $text);
        // Trim '-' di awal/akhir
        return trim($text, '-');
    }

    /** 2️⃣ Hitung kemunculan kata (abaikan tanda baca, case-insensitive) */
    public static function wordCount(string $sentence): array
    {
        // Hapus tanda baca, sisakan huruf/angka & spasi
        $clean = preg_replace('/[^\p{L}\p{N}\s]+/u', '', $sentence);
        $clean = mb_strtolower($clean, 'UTF-8');
        $parts = preg_split('/\s+/u', trim($clean)) ?: [];
        $parts = array_filter($parts, fn ($w) => $w !== '');
        return array_count_values($parts);
    }

    /** 3️⃣ Produk termahal: kembalikan "name" atau null jika kosong */
    public static function findMostExpensiveProduct(array $products): ?string
    {
        if (empty($products)) {
            return null;
        }
        $maxName = null;
        $maxPrice = PHP_INT_MIN;

        foreach ($products as $p) {
            if (!isset($p['price']) || !isset($p['name'])) {
                // Abaikan item tidak valid
                continue;
            }
            $price = (float) $p['price'];
            if ($price > $maxPrice) {
                $maxPrice = $price;
                $maxName  = (string) $p['name'];
            }
        }
        return $maxName;
    }

    /** 4️⃣ Faktorial rekursif (n >= 0) */
    public static function factorial(int $n): int
    {
        if ($n < 0) {
            throw new \InvalidArgumentException('n must be >= 0');
        }
        if ($n <= 1) return 1;
        return $n * self::factorial($n - 1);
    }

    /** 5️⃣ Password kuat: ≥8, ada huruf kecil, besar, angka, simbol */
    public static function isStrongPassword(string $password): bool
    {
        return (bool) preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^\w\s]).{8,}$/u', $password);
    }

    /** 6️⃣ Palindrome (abaikan spasi & tanda baca, case-insensitive) */
    public static function isPalindrome(string $text): bool
    {
        $clean = preg_replace('/[^\p{L}\p{N}]+/u', '', $text);
        $clean = mb_strtolower($clean, 'UTF-8');
        // Balik string dengan multibyte support
        $rev = implode('', array_reverse(preg_split('//u', $clean, -1, PREG_SPLIT_NO_EMPTY)));
        return $clean === $rev;
    }

    /** 7️⃣ FizzBuzz 1..100 (array) */
    public static function fizzBuzz(): array
    {
        $out = [];
        for ($i = 1; $i <= 100; $i++) {
            $val = '';
            if ($i % 3 === 0) $val .= 'Fizz';
            if ($i % 5 === 0) $val .= 'Buzz';
            $out[] = $val !== '' ? $val : $i;
        }
        return $out;
    }

    /** 8️⃣ Cari pasangan angka yang jumlahnya = target (return pasangan pertama atau null) */
    public static function findPairSum(array $numbers, int $target): ?array
    {
        $seen = [];
        foreach ($numbers as $n) {
            $n = (int) $n;
            $need = $target - $n;
            if (isset($seen[$need])) {
                // Pasangan pertama yang ditemukan
                return [$need, $n];
            }
            $seen[$n] = true;
        }
        return null;
    }
}
