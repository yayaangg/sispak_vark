<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['question_id', 'category_id', 'kode_ciri', 'teks_jawaban', 'cf_rule', 'is_active'])]
class PilihanJawaban extends Model
{
    protected $table = 'pilihan_jawaban';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'cf_rule' => 'float',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Question, $this>
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return HasMany<DiagnosisAnswer, $this>
     */
    public function diagnosisAnswers(): HasMany
    {
        return $this->hasMany(DiagnosisAnswer::class);
    }

    /**
     * @param  Builder<PilihanJawaban>  $query
     * @return Builder<PilihanJawaban>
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
