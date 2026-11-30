<?php

namespace App\Services;

class CertaintyFactorService
{
    private const ZERO_EPSILON = 1e-12;

    private const COMPARE_EPSILON = 1e-9;

    /**
     * Hitung CF Evidence: CF(H,E) = CF(E) * CF(Rule).
     */
    public function calculateEvidence(float $cfUser, float $cfRule): float
    {
        return $this->clamp($cfUser * $cfRule);
    }

    /**
     * Kombinasikan dua nilai CF sesuai aturan tanda Certainty Factor.
     */
    public function combine(float $cfOld, float $cfNew): float
    {
        $old = $this->clamp($cfOld);
        $new = $this->clamp($cfNew);

        if ($this->isZero($old) && $this->isZero($new)) {
            return 0.0;
        }

        if ($this->isZero($old)) {
            return $new;
        }

        if ($this->isZero($new)) {
            return $old;
        }

        if ($old > 0.0 && $new > 0.0) {
            return $this->clamp($old + $new * (1.0 - $old));
        }

        if ($old < 0.0 && $new < 0.0) {
            return $this->clamp($old + $new * (1.0 + $old));
        }

        $denominator = 1.0 - min(abs($old), abs($new));

        if ($denominator < self::ZERO_EPSILON) {
            return 0.0;
        }

        return $this->clamp(($old + $new) / $denominator);
    }

    /**
     * Kombinasikan daftar CF Evidence secara berurutan dan kembalikan jejak langkahnya.
     *
     * @param  list<float>  $evidences
     * @return array{
     *     final_cf: float,
     *     steps: list<array{
     *         step: int,
     *         cf_lama: float,
     *         cf_baru: float,
     *         cf_combine: float,
     *         formula: string
     *     }>
     * }
     */
    public function combineSequential(array $evidences): array
    {
        if ($evidences === []) {
            return [
                'final_cf' => 0.0,
                'steps' => [],
            ];
        }

        $current = $this->clamp((float) $evidences[0]);
        $steps = [];
        $count = count($evidences);

        for ($i = 1; $i < $count; $i++) {
            $next = $this->clamp((float) $evidences[$i]);
            $combined = $this->combine($current, $next);

            $steps[] = [
                'step' => $i,
                'cf_lama' => $current,
                'cf_baru' => $next,
                'cf_combine' => $combined,
                'formula' => $this->detectFormulaType($current, $next),
            ];

            $current = $combined;
        }

        return [
            'final_cf' => $this->clamp($current),
            'steps' => $steps,
        ];
    }

    /**
     * Hitung persentase representasi skala nilai CF hanya jika nilai CF positif.
     */
    public function calculatePercentage(float $cfValue): ?float
    {
        $normalized = $this->clamp($cfValue);

        if ($normalized <= 0.0) {
            return null;
        }

        return round($normalized * 100.0, 2);
    }

    /**
     * Ambil label tingkat keyakinan dari konfigurasi jika tersedia rentang yang valid.
     */
    public function resolveConfidenceLevel(float $cfValue): ?string
    {
        $ranges = config('vark.confidence_levels', []);

        if (! is_array($ranges) || $ranges === []) {
            return null;
        }

        foreach ($ranges as $range) {
            if (! is_array($range)) {
                continue;
            }

            if (! isset($range['min'], $range['max'], $range['label'])) {
                continue;
            }

            $min = (float) $range['min'];
            $max = (float) $range['max'];

            if ($cfValue >= $min && $cfValue <= $max) {
                return (string) $range['label'];
            }
        }

        return null;
    }

    /**
     * Tentukan seluruh kategori dengan nilai CF tertinggi (mendukung kondisi seri).
     *
     * @param  array<int|string, float>  $categoryCfs
     * @return array{
     *     highest_ids: list<int|string>,
     *     max_cf: float,
     *     all_non_positive: bool
     * }
     */
    public function determineDominantCategories(array $categoryCfs): array
    {
        if ($categoryCfs === []) {
            return [
                'highest_ids' => [],
                'max_cf' => 0.0,
                'all_non_positive' => true,
            ];
        }

        $maxCf = max($categoryCfs);
        $highestIds = [];

        foreach ($categoryCfs as $categoryId => $value) {
            if (abs((float) $value - $maxCf) <= self::COMPARE_EPSILON) {
                $highestIds[] = $categoryId;
            }
        }

        return [
            'highest_ids' => $highestIds,
            'max_cf' => $this->clamp((float) $maxCf),
            'all_non_positive' => $maxCf <= self::ZERO_EPSILON,
        ];
    }

    private function detectFormulaType(float $cfOld, float $cfNew): string
    {
        if ($this->isZero($cfOld) || $this->isZero($cfNew)) {
            return 'netral';
        }

        if ($cfOld > 0.0 && $cfNew > 0.0) {
            return 'positif';
        }

        if ($cfOld < 0.0 && $cfNew < 0.0) {
            return 'negatif';
        }

        return 'campuran';
    }

    private function isZero(float $value): bool
    {
        return abs($value) < self::ZERO_EPSILON;
    }

    private function clamp(float $value): float
    {
        if ($value > 1.0) {
            return 1.0;
        }

        if ($value < -1.0) {
            return -1.0;
        }

        if ($this->isZero($value)) {
            return 0.0;
        }

        return $value;
    }
}
