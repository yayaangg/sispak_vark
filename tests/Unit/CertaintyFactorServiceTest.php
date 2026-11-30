<?php

use App\Services\CertaintyFactorService;
use Tests\TestCase;

uses(TestCase::class);

beforeEach(function (): void {
    $this->service = new CertaintyFactorService;
});

test('calculates CF evidence as CF user multiplied by CF rule', function (): void {
    expect($this->service->calculateEvidence(1.0, 0.7))->toBe(0.7);
    expect($this->service->calculateEvidence(1.0, -0.5))->toBe(-0.5);
    expect($this->service->calculateEvidence(1.0, 0.0))->toBe(0.0);
});

test('combines two positive CF values correctly', function (): void {
    // 0.6 + 0.8 * (1 - 0.6) = 0.6 + 0.32 = 0.92
    expect($this->service->combine(0.6, 0.8))->toEqualWithDelta(0.92, 1e-9);
});

test('combines two negative CF values correctly', function (): void {
    // -0.5 + (-0.4) * (1 + (-0.5)) = -0.5 - 0.2 = -0.7
    expect($this->service->combine(-0.5, -0.4))->toEqualWithDelta(-0.7, 1e-9);
});

test('combines positive and negative CF values correctly', function (): void {
    // (0.6 + (-0.4)) / (1 - min(0.6, 0.4)) = 0.2 / 0.6 = 1/3
    expect($this->service->combine(0.6, -0.4))->toEqualWithDelta(1 / 3, 1e-9);
});

test('combines negative and positive CF values correctly', function (): void {
    // (-0.5 + 0.7) / (1 - min(0.5, 0.7)) = 0.2 / 0.5 = 0.4
    expect($this->service->combine(-0.5, 0.7))->toEqualWithDelta(0.4, 1e-9);
});

test('handles zero values neutrally during combination', function (): void {
    expect($this->service->combine(0.5, 0.0))->toBe(0.5);
    expect($this->service->combine(0.0, 0.5))->toBe(0.5);
    expect($this->service->combine(-0.4, 0.0))->toBe(-0.4);
    expect($this->service->combine(0.0, -0.4))->toBe(-0.4);
    expect($this->service->combine(0.0, 0.0))->toBe(0.0);
});

test('combines three or more evidences sequentially matching manual calculation', function (): void {
    // Contoh: Visual V1=0.6, V2=0.8, V3=0.4, V15=-0.4
    // Step 1: 0.6 & 0.8 => 0.6 + 0.8*(1 - 0.6) = 0.92
    // Step 2: 0.92 & 0.4 => 0.92 + 0.4*(1 - 0.92) = 0.952
    // Step 3: 0.952 & -0.4 => (0.952 - 0.4) / (1 - 0.4) = 0.552 / 0.6 = 0.92
    $result = $this->service->combineSequential([0.6, 0.8, 0.4, -0.4]);

    expect($result['final_cf'])->toEqualWithDelta(0.92, 1e-9);
    expect($result['steps'])->toHaveCount(3);
    expect($result['steps'][0]['formula'])->toBe('positif');
    expect($result['steps'][1]['formula'])->toBe('positif');
    expect($result['steps'][2]['formula'])->toBe('campuran');
});

test('handles values near 1 and -1 safely within bounds', function (): void {
    $nearOne = $this->service->combine(0.99, 0.99);
    $nearMinusOne = $this->service->combine(-0.99, -0.99);

    expect($nearOne)->toBeLessThanOrEqual(1.0);
    expect($nearOne)->toBeGreaterThanOrEqual(-1.0);
    expect($nearOne)->toEqualWithDelta(0.9999, 1e-9);

    expect($nearMinusOne)->toBeLessThanOrEqual(1.0);
    expect($nearMinusOne)->toBeGreaterThanOrEqual(-1.0);
    expect($nearMinusOne)->toEqualWithDelta(-0.9999, 1e-9);

    expect($this->service->combine(1.0, 0.5))->toBe(1.0);
    expect($this->service->combine(-1.0, -0.5))->toBe(-1.0);
});

test('handles division by zero safely when combining 1.0 and -1.0', function (): void {
    expect($this->service->combine(1.0, -1.0))->toBe(0.0);
    expect($this->service->combine(-1.0, 1.0))->toBe(0.0);
});

test('calculates percentage only for positive CF values', function (): void {
    expect($this->service->calculatePercentage(0.85))->toBe(85.0);
    expect($this->service->calculatePercentage(0.0))->toBeNull();
    expect($this->service->calculatePercentage(-0.5))->toBeNull();
});

test('determines dominant categories including ties and all non-positive cases', function (): void {
    $tied = $this->service->determineDominantCategories([
        1 => 0.8,
        2 => 0.8,
        3 => 0.4,
        4 => -0.2,
    ]);

    expect($tied['highest_ids'])->toBe([1, 2]);
    expect($tied['max_cf'])->toBe(0.8);
    expect($tied['all_non_positive'])->toBeFalse();

    $allNegative = $this->service->determineDominantCategories([
        1 => -0.2,
        2 => -0.5,
        3 => 0.0,
        4 => -0.4,
    ]);

    expect($allNegative['highest_ids'])->toBe([3]);
    expect($allNegative['max_cf'])->toBe(0.0);
    expect($allNegative['all_non_positive'])->toBeTrue();
});

test('resolves confidence level from configuration when ranges exist', function (): void {
    expect($this->service->resolveConfidenceLevel(0.8))->toBeNull();

    config()->set('vark.confidence_levels', [
        ['min' => 0.0, 'max' => 0.49, 'label' => 'Rendah'],
        ['min' => 0.5, 'max' => 1.0, 'label' => 'Tinggi'],
    ]);

    expect($this->service->resolveConfidenceLevel(0.75))->toBe('Tinggi');
    expect($this->service->resolveConfidenceLevel(0.25))->toBe('Rendah');
    expect($this->service->resolveConfidenceLevel(-0.3))->toBeNull();
});
