<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'tanggal_diagnosa', 'status'])]
class Diagnosis extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_diagnosa' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<DiagnosisAnswer, $this>
     */
    public function answers(): HasMany
    {
        return $this->hasMany(DiagnosisAnswer::class);
    }

    /**
     * @return HasMany<DiagnosisResult, $this>
     */
    public function results(): HasMany
    {
        return $this->hasMany(DiagnosisResult::class);
    }

    /**
     * @return Collection<int, DiagnosisResult>
     */
    public function highestResults(): Collection
    {
        return $this->results->where('is_highest', true)->values();
    }

    public function hasAllNonPositiveResults(): bool
    {
        if ($this->results->isEmpty()) {
            return true;
        }

        return $this->results->max('nilai_cf') <= 0.0;
    }
}
