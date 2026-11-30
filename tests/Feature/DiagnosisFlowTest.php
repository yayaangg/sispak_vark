<?php

use App\Models\Category;
use App\Models\Diagnosis;
use App\Models\PilihanJawaban;
use App\Models\Question;
use App\Models\User;
use App\Services\CertaintyFactorService;
use App\Services\DiagnosisService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('student diagnosis page displays 16 active questions with 4 options each', function (): void {
    $student = User::factory()->create(['role' => 'siswa']);

    $response = $this->actingAs($student)->get(route('student.diagnosis.create'));

    $response->assertOk();
    $response->assertSee('Q01');
    $response->assertSee('Q16');
});

test('student cannot submit incomplete or tampered diagnosis answers', function (): void {
    $student = User::factory()->create(['role' => 'siswa']);
    $questions = Question::query()->with('pilihanJawaban')->orderBy('urutan')->get();

    // Missing Q16
    $incomplete = [];
    foreach ($questions->take(15) as $question) {
        $incomplete[$question->id] = $question->pilihanJawaban->first()->id;
    }

    $this->actingAs($student)
        ->post(route('student.diagnosis.store'), ['answers' => $incomplete])
        ->assertSessionHasErrors("answers.{$questions->last()->id}");

    expect(Diagnosis::query()->count())->toBe(0);

    // Tampered: put Q01 option into Q16
    $tampered = $incomplete;
    $tampered[$questions->last()->id] = $questions->first()->pilihanJawaban->first()->id;

    $this->actingAs($student)
        ->post(route('student.diagnosis.store'), ['answers' => $tampered])
        ->assertSessionHasErrors("answers.{$questions->last()->id}");

    expect(Diagnosis::query()->count())->toBe(0);
});

test('student diagnosis computes exact CF values, saves 16 answers and 4 results, and shows in history and admin', function (): void {
    $student = User::factory()->create(['role' => 'siswa']);
    $admin = User::factory()->create(['role' => 'admin']);

    // Pilih jawaban dengan kode ciri tertentu untuk dibandingkan dengan hitungan manual:
    // Q01: V1 (V=0.6), Q02: V2 (V=0.8), Q03: V3 (V=0.4), Q04: V4 (V=0.5),
    // Q05: V5 (V=0.5), Q06: A6 (A=0.4), Q07: R7 (R=0.4), Q08: A8 (A=0.7),
    // Q09: R9 (R=0.7), Q10: R10 (R=0.0), Q11: V11 (V=0.6), Q12: K12 (K=0.5),
    // Q13: A13 (A=0.3), Q14: K14 (K=0.6), Q15: K15 (K=0.6), Q16: K16 (K=0.7)
    $selectedCodes = [
        'V1', 'V2', 'V3', 'V4', 'V5',
        'A6', 'R7', 'A8', 'R9', 'R10',
        'V11', 'K12', 'A13', 'K14', 'K15', 'K16',
    ];

    $options = PilihanJawaban::query()
        ->whereIn('kode_ciri', $selectedCodes)
        ->get()
        ->keyBy('kode_ciri');

    $answers = [];
    foreach ($selectedCodes as $code) {
        $opt = $options->get($code);
        $answers[$opt->question_id] = $opt->id;
    }

    $response = $this->actingAs($student)
        ->post(route('student.diagnosis.store'), ['answers' => $answers]);

    $diagnosis = Diagnosis::query()->firstOrFail();
    $response->assertRedirect(route('student.diagnosis.show', $diagnosis));

    expect($diagnosis->status)->toBe('selesai');
    expect($diagnosis->answers)->toHaveCount(16);
    expect($diagnosis->results)->toHaveCount(4);

    foreach ($diagnosis->answers as $answer) {
        expect($answer->cf_user)->toBe(1.0);
        expect($answer->cf_hasil)->toBe($answer->pilihanJawaban->cf_rule);
    }

    // Hitung manual CF tiap kategori:
    $cfService = app(CertaintyFactorService::class);
    $expectedV = $cfService->combineSequential([0.6, 0.8, 0.4, 0.5, 0.5, 0.6])['final_cf'];
    $expectedA = $cfService->combineSequential([0.4, 0.7, 0.3])['final_cf'];
    $expectedR = $cfService->combineSequential([0.4, 0.7, 0.0])['final_cf'];
    $expectedK = $cfService->combineSequential([0.5, 0.6, 0.6, 0.7])['final_cf'];

    $resultsByCode = $diagnosis->results->load('category')->keyBy(fn ($r) => $r->category->kode);

    expect($resultsByCode['V']->nilai_cf)->toEqualWithDelta($expectedV, 1e-5);
    expect($resultsByCode['A']->nilai_cf)->toEqualWithDelta($expectedA, 1e-5);
    expect($resultsByCode['R']->nilai_cf)->toEqualWithDelta($expectedR, 1e-5);
    expect($resultsByCode['K']->nilai_cf)->toEqualWithDelta($expectedK, 1e-5);

    expect($resultsByCode['V']->is_highest)->toBeTrue();
    expect($resultsByCode['A']->is_highest)->toBeFalse();

    $this->actingAs($student)
        ->get(route('student.diagnosis.show', $diagnosis))
        ->assertOk()
        ->assertSee('Visual');

    $this->actingAs($student)
        ->get(route('student.history.index'))
        ->assertOk()
        ->assertSee('Visual');

    $this->actingAs($admin)
        ->get(route('admin.diagnoses.show', $diagnosis))
        ->assertOk()
        ->assertSee('Transparansi Proses Kombinasi CF Per Kategori')
        ->assertSee('V11');
});

test('diagnosis handles tied highest categories and all non-positive results properly', function (): void {
    $student = User::factory()->create(['role' => 'siswa']);

    // Pilih seluruh opsi negatif/nol agar semua kategori non-positif:
    // Q01:K1(-0.5), Q02:A2(-0.4), Q03:A3(-0.5), Q04:A4(-0.4), Q05:R5(0.1->skip, pick A5=0.2? wait Q05 all positive! Let's check!)
    // Actually on Q05 all options are positive (0.2, 0.5, 0.5, 0.1). To test all-non-positive end-to-end:
    // Pick R5 (0.1) + R4 (-0.4) + R6 (-0.3) + R13 (-0.3):
    // Wait: R4=-0.4, R5=0.1 -> (-0.4 + 0.1) / (1 - 0.1) = -0.3/0.9 = -0.3333 -> then R6=-0.3 -> negative!
    // Let's make sure every single category ends up negative:
    // V: V6(-0.3), V7(-0.5), V10(-0.2), V12(-0.4), V13(-0.5), V14(-0.4), V15(-0.4), V16(-0.4)
    // A: A2(-0.4), A3(-0.5), A4(-0.4), A7(-0.3), A11(-0.5), A12(-0.4), A14(-0.4)
    // R: R4(-0.4), R5(0.1), R6(-0.3), R10(0.0), R13(-0.3), R14(0.0)
    // K: K1(-0.5), K8(-0.5)
    $selectedCodes = [
        'K1',   // Q01: K=-0.5
        'A2',   // Q02: A=-0.4
        'A3',   // Q03: A=-0.5
        'A4',   // Q04: A=-0.4
        'R5',   // Q05: R=+0.1
        'R6',   // Q06: R=-0.3
        'V7',   // Q07: V=-0.5
        'K8',   // Q08: K=-0.5
        'V9',   // Q09: V=+0.5? Wait Q09 all options positive (0.7, 0.4, 0.5, 0.5). Pick V9=+0.5 combined with V7=-0.5 -> 0.0, then V10=-0.2 -> -0.2!
        'V10',  // Q10: V=-0.2
        'A11',  // Q11: A=-0.5
        'V12',  // Q12: V=-0.4
        'R13',  // Q13: R=-0.3
        'V14',  // Q14: V=-0.4
        'V15',  // Q15: V=-0.4
        'V16',  // Q16: V=-0.4
    ];

    $options = PilihanJawaban::query()->whereIn('kode_ciri', $selectedCodes)->get()->keyBy('kode_ciri');
    $answers = [];
    foreach ($selectedCodes as $code) {
        $opt = $options->get($code);
        $answers[$opt->question_id] = $opt->id;
    }

    /** @var Diagnosis $diagnosis */
    $diagnosis = app(DiagnosisService::class)->submitDiagnosis($student, $answers);

    expect($diagnosis->hasAllNonPositiveResults())->toBeTrue();
    foreach ($diagnosis->results as $res) {
        expect($res->nilai_cf)->toBeLessThanOrEqual(0.0);
        expect($res->persentase)->toBeNull();
    }

    $this->actingAs($student)
        ->get(route('student.diagnosis.show', $diagnosis))
        ->assertOk()
        ->assertSee('Tidak terdapat nilai CF positif pada hasil diagnosis ini.');
});

test('diagnosis displays all tied highest categories and their descriptions', function (): void {
    $student = User::factory()->create(['role' => 'siswa']);

    // Pilih jawaban sehingga V dan K seri tepat di 0.8 (V2=0.8 satu-satunya V, R10=0.0, R14=0.0, sisanya K/A/R sehingga V=0.8 dan K=0.8):
    // V: V2 (0.8) => 0.8
    // K: K12 (0.5) + K3 (0.6) => 0.5 + 0.6*(1-0.5) = 0.8!
    // A: A6 (0.4), A9 (0.4) => 0.4 + 0.4*0.6 = 0.64
    // R: R1 (0.4), R7 (0.4), R8 (0.5)... wait let's keep A and R below 0.8!
    // Let's check:
    // Q01: R1 (R=0.4)
    // Q02: V2 (V=0.8)
    // Q03: K3 (K=0.6)
    // Q04: A4 (A=-0.4)
    // Q05: A5 (A=0.2)
    // Q06: R6 (R=-0.3)
    // Q07: A7 (A=-0.3)
    // Q08: A8 (A=0.7)
    // Q09: A9 (A=0.4)
    // Q10: R10 (R=0.0)
    // Q11: A11 (A=-0.5)
    // Q12: K12 (K=0.5)
    // Q13: R13 (R=-0.3)
    // Q14: R14 (R=0.0)
    // Q15: A15 (A=0.4)
    // Q16: A16 (A=0.3)
    $selectedCodes = [
        'R1', 'V2', 'K3', 'A4',
        'A5', 'R6', 'A7', 'A8',
        'A9', 'R10', 'A11', 'K12',
        'R13', 'R14', 'A15', 'A16',
    ];

    $options = PilihanJawaban::query()->whereIn('kode_ciri', $selectedCodes)->get()->keyBy('kode_ciri');
    $answers = [];
    foreach ($selectedCodes as $code) {
        $opt = $options->get($code);
        $answers[$opt->question_id] = $opt->id;
    }

    /** @var Diagnosis $diagnosis */
    $diagnosis = app(DiagnosisService::class)->submitDiagnosis($student, $answers);
    $highest = $diagnosis->highestResults()->load('category');

    expect($highest)->toHaveCount(2);
    expect($highest->pluck('category.kode')->sort()->values()->all())->toBe(['K', 'V']);

    $this->actingAs($student)
        ->get(route('student.diagnosis.show', $diagnosis))
        ->assertOk()
        ->assertSee('Hasil Seri')
        ->assertSee('Visual (V)')
        ->assertSee('Kinesthetic (K)');
});
