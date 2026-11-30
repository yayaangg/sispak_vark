<?php

use App\Models\Category;
use App\Models\PilihanJawaban;
use App\Models\Question;
use App\Models\User;
use App\Services\DiagnosisService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admin dashboard shows stats and learning style distribution', function (): void {
    $admin = User::factory()->create(['role' => 'admin']);
    $student = User::factory()->create(['role' => 'siswa']);

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Total Pengguna')
        ->assertSee('Distribusi Gaya Belajar Dominan');
});

test('admin can manage users with search, filter, and safe deletion', function (): void {
    $admin = User::factory()->create(['role' => 'admin', 'name' => 'Admin Utama']);
    $studentWithDiag = User::factory()->create(['role' => 'siswa', 'name' => 'Siti Aminah']);
    $studentWithoutDiag = User::factory()->create(['role' => 'siswa', 'name' => 'Andi Wijaya']);

    $questions = Question::query()->with('pilihanJawaban')->orderBy('urutan')->get();
    $answers = [];
    foreach ($questions as $q) {
        $answers[$q->id] = $q->pilihanJawaban->first()->id;
    }
    app(DiagnosisService::class)->submitDiagnosis($studentWithDiag, $answers);

    $this->actingAs($admin)
        ->get(route('admin.users.index', ['search' => 'Siti', 'role' => 'siswa']))
        ->assertOk()
        ->assertSee('Siti Aminah')
        ->assertDontSee('Andi Wijaya');

    // Cannot delete user with diagnosis history
    $this->actingAs($admin)
        ->delete(route('admin.users.destroy', $studentWithDiag))
        ->assertSessionHas('error');
    expect(User::query()->find($studentWithDiag->id))->not->toBeNull();

    // Can delete user without diagnosis history
    $this->actingAs($admin)
        ->delete(route('admin.users.destroy', $studentWithoutDiag))
        ->assertSessionHas('success');
    expect(User::query()->find($studentWithoutDiag->id))->toBeNull();
});

test('admin cannot activate question without 4 active options and cannot delete used master data', function (): void {
    $admin = User::factory()->create(['role' => 'admin']);
    $categoryV = Category::query()->where('kode', 'V')->firstOrFail();
    $q1 = Question::query()->where('kode_pertanyaan', 'Q01')->firstOrFail();
    $optV1 = PilihanJawaban::query()->where('kode_ciri', 'V1')->firstOrFail();

    // Create new question (must be inactive initially)
    $this->actingAs($admin)
        ->post(route('admin.questions.store'), [
            'kode_pertanyaan' => 'Q17',
            'pertanyaan' => 'Pertanyaan uji tambahan?',
            'urutan' => 17,
        ])
        ->assertRedirect(route('admin.questions.index'));

    $q17 = Question::query()->where('kode_pertanyaan', 'Q17')->firstOrFail();
    expect($q17->is_active)->toBeFalse();

    // Cannot activate Q17 before having 4 active options
    $this->actingAs($admin)
        ->patch(route('admin.questions.toggle', $q17))
        ->assertSessionHas('error');
    expect($q17->fresh()->is_active)->toBeFalse();

    // Cannot delete existing category or question that has options/history
    $this->actingAs($admin)
        ->delete(route('admin.categories.destroy', $categoryV))
        ->assertSessionHas('error');

    $this->actingAs($admin)
        ->delete(route('admin.questions.destroy', $q1))
        ->assertSessionHas('error');

    // Validate CF Rule range (-1..1) when updating pilihan jawaban
    $this->actingAs($admin)
        ->put(route('admin.pilihan-jawaban.update', $optV1), [
            'question_id' => $optV1->question_id,
            'category_id' => $optV1->category_id,
            'kode_ciri' => $optV1->kode_ciri,
            'teks_jawaban' => $optV1->teks_jawaban,
            'cf_rule' => 1.5,
            'is_active' => true,
        ])
        ->assertSessionHasErrors('cf_rule');
});
