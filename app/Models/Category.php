<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kode', 'nama_kategori', 'deskripsi'])]
class Category extends Model
{
    /**
     * @return HasMany<PilihanJawaban, $this>
     */
    public function pilihanJawaban(): HasMany
    {
        return $this->hasMany(PilihanJawaban::class);
    }

    /**
     * @return HasMany<DiagnosisResult, $this>
     */
    public function diagnosisResults(): HasMany
    {
        return $this->hasMany(DiagnosisResult::class);
    }

    public function isUsedInHistory(): bool
    {
        return $this->diagnosisResults()->exists()
            || $this->pilihanJawaban()->whereHas('diagnosisAnswers')->exists();
    }
}
