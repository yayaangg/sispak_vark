<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kode_pertanyaan', 'pertanyaan', 'urutan', 'is_active'])]
class Question extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return HasMany<PilihanJawaban, $this>
     */
    public function pilihanJawaban(): HasMany
    {
        return $this->hasMany(PilihanJawaban::class);
    }

    /**
     * @return HasMany<DiagnosisAnswer, $this>
     */
    public function diagnosisAnswers(): HasMany
    {
        return $this->hasMany(DiagnosisAnswer::class);
    }

    /**
     * @param  Builder<Question>  $query
     * @return Builder<Question>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function isUsedInHistory(): bool
    {
        return $this->diagnosisAnswers()->exists();
    }
}
