<?php

use App\Models\Diagnosis;
use App\Models\Question;
use App\Models\User;
use App\Services\DiagnosisService;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('student can register, login, and logout', function (): void {
    $registerResponse = $this->post('/register', [
        'name' => 'Budi Santoso',
        'email' => 'budi@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $registerResponse->assertRedirect(route('student.dashboard'));
    $this->assertAuthenticated();

    $student = User::query()->where('email', 'budi@example.com')->first();
    expect($student)->not->toBeNull();
    expect($student->role)->toBe('siswa');
    expect(Hash::check('password123', $student->password))->toBeTrue();

    $this->post('/logout')->assertRedirect(route('login'));
    $this->assertGuest();

    $loginResponse = $this->post('/login', [
        'email' => 'budi@example.com',
        'password' => 'password123',
    ]);

    $loginResponse->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($student);
});

test('admin can login and role middleware restricts cross-role access', function (): void {
    $this->seed(AdminSeeder::class);
    $admin = User::query()->where('email', 'admin@sispak-vark.test')->firstOrFail();
    $student = User::factory()->create(['role' => 'siswa']);

    $this->post('/login', [
        'email' => $admin->email,
        'password' => 'admin12345',
    ])->assertRedirect(route('dashboard'));

    $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
    $this->actingAs($admin)->get('/siswa/dashboard')->assertForbidden();

    $this->actingAs($student)->get('/siswa/dashboard')->assertOk();
    $this->actingAs($student)->get('/admin/dashboard')->assertForbidden();
});

test('student cannot view another students diagnosis result', function (): void {
    $studentA = User::factory()->create(['role' => 'siswa']);
    $studentB = User::factory()->create(['role' => 'siswa']);

    $questions = Question::query()->with('pilihanJawaban')->orderBy('urutan')->get();
    $answers = [];
    foreach ($questions as $question) {
        $answers[$question->id] = $question->pilihanJawaban->first()->id;
    }

    /** @var Diagnosis $diagnosisA */
    $diagnosisA = app(DiagnosisService::class)->submitDiagnosis($studentA, $answers);

    $this->actingAs($studentA)
        ->get(route('student.diagnosis.show', $diagnosisA))
        ->assertOk();

    $this->actingAs($studentB)
        ->get(route('student.diagnosis.show', $diagnosisA))
        ->assertForbidden();
});
