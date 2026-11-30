<?php

use App\Models\Category;
use App\Models\PilihanJawaban;
use App\Models\Question;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('migrations insert exact 4 categories, 16 questions, and 64 unique options with exact CF rules', function (): void {
    expect(Category::query()->count())->toBe(4);
    expect(Question::query()->count())->toBe(16);
    expect(PilihanJawaban::query()->count())->toBe(64);

    expect(Category::query()->pluck('kode')->sort()->values()->all())->toBe(['A', 'K', 'R', 'V']);

    $questions = Question::query()->with('pilihanJawaban.category')->orderBy('urutan')->get();
    expect($questions->pluck('kode_pertanyaan')->all())->toBe([
        'Q01', 'Q02', 'Q03', 'Q04', 'Q05', 'Q06', 'Q07', 'Q08',
        'Q09', 'Q10', 'Q11', 'Q12', 'Q13', 'Q14', 'Q15', 'Q16',
    ]);

    foreach ($questions as $question) {
        expect($question->pilihanJawaban)->toHaveCount(4);
        expect($question->pilihanJawaban->pluck('category.kode')->unique()->count())->toBe(4);
    }

    $expectedOptions = [
        'K1' => ['Q01', 'K', -0.5],
        'A1' => ['Q01', 'A', 0.7],
        'R1' => ['Q01', 'R', 0.4],
        'V1' => ['Q01', 'V', 0.6],
        'V2' => ['Q02', 'V', 0.8],
        'A2' => ['Q02', 'A', -0.4],
        'R2' => ['Q02', 'R', 0.7],
        'K2' => ['Q02', 'K', 0.6],
        'K3' => ['Q03', 'K', 0.6],
        'V3' => ['Q03', 'V', 0.4],
        'R3' => ['Q03', 'R', 0.6],
        'A3' => ['Q03', 'A', -0.5],
        'K4' => ['Q04', 'K', 0.6],
        'A4' => ['Q04', 'A', -0.4],
        'R4' => ['Q04', 'R', -0.4],
        'V4' => ['Q04', 'V', 0.5],
        'A5' => ['Q05', 'A', 0.2],
        'V5' => ['Q05', 'V', 0.5],
        'K5' => ['Q05', 'K', 0.5],
        'R5' => ['Q05', 'R', 0.1],
        'K6' => ['Q06', 'K', 0.5],
        'R6' => ['Q06', 'R', -0.3],
        'V6' => ['Q06', 'V', -0.3],
        'A6' => ['Q06', 'A', 0.4],
        'K7' => ['Q07', 'K', 0.5],
        'A7' => ['Q07', 'A', -0.3],
        'V7' => ['Q07', 'V', -0.5],
        'R7' => ['Q07', 'R', 0.4],
        'R8' => ['Q08', 'R', 0.5],
        'K8' => ['Q08', 'K', -0.5],
        'A8' => ['Q08', 'A', 0.7],
        'V8' => ['Q08', 'V', 0.5],
        'R9' => ['Q09', 'R', 0.7],
        'A9' => ['Q09', 'A', 0.4],
        'K9' => ['Q09', 'K', 0.5],
        'V9' => ['Q09', 'V', 0.5],
        'K10' => ['Q10', 'K', 0.6],
        'V10' => ['Q10', 'V', -0.2],
        'R10' => ['Q10', 'R', 0.0],
        'A10' => ['Q10', 'A', 0.4],
        'V11' => ['Q11', 'V', 0.6],
        'R11' => ['Q11', 'R', 0.4],
        'A11' => ['Q11', 'A', -0.5],
        'K11' => ['Q11', 'K', 0.6],
        'A12' => ['Q12', 'A', -0.4],
        'R12' => ['Q12', 'R', 0.5],
        'V12' => ['Q12', 'V', -0.4],
        'K12' => ['Q12', 'K', 0.5],
        'K13' => ['Q13', 'K', 0.6],
        'A13' => ['Q13', 'A', 0.3],
        'R13' => ['Q13', 'R', -0.3],
        'V13' => ['Q13', 'V', -0.5],
        'K14' => ['Q14', 'K', 0.6],
        'R14' => ['Q14', 'R', 0.0],
        'A14' => ['Q14', 'A', -0.4],
        'V14' => ['Q14', 'V', -0.4],
        'K15' => ['Q15', 'K', 0.6],
        'A15' => ['Q15', 'A', 0.4],
        'R15' => ['Q15', 'R', 0.5],
        'V15' => ['Q15', 'V', -0.4],
        'V16' => ['Q16', 'V', -0.4],
        'A16' => ['Q16', 'A', 0.3],
        'R16' => ['Q16', 'R', 0.4],
        'K16' => ['Q16', 'K', 0.7],
    ];

    $options = PilihanJawaban::query()->with(['question', 'category'])->get()->keyBy('kode_ciri');
    expect($options)->toHaveCount(64);

    foreach ($expectedOptions as $kodeCiri => [$expectedQuestion, $expectedCategory, $expectedCf]) {
        $option = $options->get($kodeCiri);
        expect($option)->not->toBeNull();
        expect($option->question->kode_pertanyaan)->toBe($expectedQuestion);
        expect($option->category->kode)->toBe($expectedCategory);
        expect($option->cf_rule)->toBe($expectedCf);
    }
});

test('admin seeder creates admin user idempotently with hashed password', function (): void {
    $this->seed(AdminSeeder::class);
    $this->seed(AdminSeeder::class);

    $admins = User::query()->where('role', 'admin')->get();
    expect($admins)->toHaveCount(1);

    $admin = $admins->first();
    expect($admin->email)->toBe('admin@sispak-vark.test');
    expect(Hash::check('admin12345', $admin->password))->toBeTrue();
    expect($admin->password)->not->toBe('admin12345');
});
