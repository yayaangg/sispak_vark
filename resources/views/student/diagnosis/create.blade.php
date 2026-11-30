@extends('layouts.app')

@section('title', 'Diagnosis Gaya Belajar VARK')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card p-4 mb-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
                <div>
                    <h1 class="h4 fw-bold mb-1">Kuesioner Diagnosis Gaya Belajar VARK</h1>
                    <p class="text-muted small mb-0">Pilih tepat satu jawaban yang paling menggambarkan kebiasaan belajar Anda pada setiap pertanyaan.</p>
                </div>
                <span class="badge text-bg-primary fs-6" id="progressBadge">0 / {{ $questions->count() }} Terjawab</span>
            </div>

            <div class="progress" style="height: 10px;">
                <div class="progress-bar" id="progressBar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
        </div>

        @if(!$isReady)
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                Kuesioner belum siap digunakan karena pertanyaan aktif atau pilihan jawabannya belum lengkap. Silakan hubungi admin.
            </div>
        @else
            <form id="diagnosisForm" action="{{ route('student.diagnosis.store') }}" method="POST">
                @csrf

                <!-- Indikator Nomor Pertanyaan -->
                <div class="card p-3 mb-4">
                    <div class="small text-muted mb-2 fw-semibold">Navigasi Nomor Pertanyaan:</div>
                    <div class="d-flex flex-wrap gap-2" id="questionNav">
                        @foreach($questions as $index => $question)
                            <button type="button"
                                class="btn btn-sm btn-outline-secondary question-nav-btn"
                                data-step="{{ $index }}"
                                data-question-id="{{ $question->id }}">
                                {{ $index + 1 }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Langkah Pertanyaan -->
                @foreach($questions as $index => $question)
                    <div class="card p-4 mb-4 question-step {{ $index === 0 ? '' : 'd-none' }}"
                         data-step="{{ $index }}"
                         data-question-id="{{ $question->id }}">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge text-bg-secondary">Pertanyaan {{ $index + 1 }} dari {{ $questions->count() }} ({{ $question->kode_pertanyaan }})</span>
                        </div>

                        <h2 class="h5 fw-bold mb-4">{{ $question->pertanyaan }}</h2>

                        <div class="d-grid gap-3">
                            @foreach($question->pilihanJawaban as $option)
                                @php
                                    $isChecked = (string) old("answers.{$question->id}") === (string) $option->id;
                                @endphp
                                <label class="card p-3 vark-option-card {{ $isChecked ? 'selected' : '' }}" for="option_{{ $option->id }}">
                                    <div class="form-check d-flex align-items-start gap-2 mb-0">
                                        <input class="form-check-input mt-1 flex-shrink-0 diagnosis-radio"
                                               type="radio"
                                               name="answers[{{ $question->id }}]"
                                               id="option_{{ $option->id }}"
                                               value="{{ $option->id }}"
                                               data-question-id="{{ $question->id }}"
                                               {{ $isChecked ? 'checked' : '' }}
                                               required>
                                        <span class="form-check-label">{{ $option->teks_jawaban }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                            <button type="button" class="btn btn-outline-secondary btn-prev" {{ $index === 0 ? 'disabled' : '' }}>
                                <i class="bi bi-arrow-left me-1"></i> Sebelumnya
                            </button>

                            @if($index < $questions->count() - 1)
                                <button type="button" class="btn btn-primary btn-next">
                                    Selanjutnya <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            @else
                                <button type="button" class="btn btn-success fw-semibold" id="openConfirmBtn">
                                    <i class="bi bi-check2-circle me-1"></i> Selesai &amp; Kirim Diagnosis
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach

                <div class="alert alert-danger d-none" id="incompleteAlert">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    <span id="incompleteMessage"></span>
                </div>
            </form>

            <!-- Modal Konfirmasi Pengiriman -->
            <div class="modal fade" id="confirmSubmitModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold">Konfirmasi Pengiriman Diagnosis</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p class="mb-0">Seluruh <strong>{{ $questions->count() }}</strong> pertanyaan telah Anda jawab. Apakah Anda yakin ingin mengirim jawaban dan melihat hasil diagnosis gaya belajar VARK?</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Periksa Kembali</button>
                            <button type="button" class="btn btn-success fw-semibold" id="confirmSubmitBtn">
                                <i class="bi bi-send-check me-1"></i> Ya, Kirim Jawaban
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
@if($isReady)
<script>
document.addEventListener('DOMContentLoaded', () => {
    const totalQuestions = {{ $questions->count() }};
    const steps = Array.from(document.querySelectorAll('.question-step'));
    const navButtons = Array.from(document.querySelectorAll('.question-nav-btn'));
    const radios = Array.from(document.querySelectorAll('.diagnosis-radio'));
    const progressBar = document.getElementById('progressBar');
    const progressBadge = document.getElementById('progressBadge');
    const incompleteAlert = document.getElementById('incompleteAlert');
    const incompleteMessage = document.getElementById('incompleteMessage');
    const form = document.getElementById('diagnosisForm');
    const openConfirmBtn = document.getElementById('openConfirmBtn');
    const confirmSubmitBtn = document.getElementById('confirmSubmitBtn');
    const confirmModalEl = document.getElementById('confirmSubmitModal');
    const confirmModal = new bootstrap.Modal(confirmModalEl);

    let currentStep = 0;

    function getAnsweredQuestionIds() {
        const answered = new Set();
        radios.forEach(radio => {
            if (radio.checked) {
                answered.add(radio.dataset.questionId);
            }
        });
        return answered;
    }

    function updateProgressAndCards() {
        const answered = getAnsweredQuestionIds();
        const count = answered.size;
        const pct = Math.round((count / totalQuestions) * 100);

        progressBar.style.width = `${pct}%`;
        progressBar.setAttribute('aria-valuenow', String(pct));
        progressBadge.textContent = `${count} / ${totalQuestions} Terjawab`;

        radios.forEach(radio => {
            const card = radio.closest('.vark-option-card');
            if (card) {
                card.classList.toggle('selected', radio.checked);
            }
        });

        navButtons.forEach((btn, idx) => {
            const qId = btn.dataset.questionId;
            const isAnswered = answered.has(qId);
            btn.classList.remove('btn-primary', 'btn-success', 'btn-outline-secondary', 'btn-outline-success');

            if (idx === currentStep) {
                btn.classList.add('btn-primary');
            } else if (isAnswered) {
                btn.classList.add('btn-success');
            } else {
                btn.classList.add('btn-outline-secondary');
            }
        });

        if (count === totalQuestions) {
            incompleteAlert.classList.add('d-none');
        }
    }

    function goToStep(stepIndex) {
        if (stepIndex < 0 || stepIndex >= steps.length) {
            return;
        }
        steps.forEach((step, idx) => {
            step.classList.toggle('d-none', idx !== stepIndex);
        });
        currentStep = stepIndex;
        updateProgressAndCards();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    radios.forEach(radio => {
        radio.addEventListener('change', updateProgressAndCards);
    });

    navButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            goToStep(Number(btn.dataset.step));
        });
    });

    document.querySelectorAll('.btn-prev').forEach(btn => {
        btn.addEventListener('click', () => goToStep(currentStep - 1));
    });

    document.querySelectorAll('.btn-next').forEach(btn => {
        btn.addEventListener('click', () => goToStep(currentStep + 1));
    });

    openConfirmBtn?.addEventListener('click', () => {
        const answered = getAnsweredQuestionIds();
        if (answered.size < totalQuestions) {
            const missingNumbers = [];
            steps.forEach((step, idx) => {
                if (!answered.has(step.dataset.questionId)) {
                    missingNumbers.push(idx + 1);
                }
            });
            incompleteMessage.textContent = `Harap lengkapi seluruh jawaban terlebih dahulu. Pertanyaan belum dijawab: nomor ${missingNumbers.join(', ')}.`;
            incompleteAlert.classList.remove('d-none');

            if (missingNumbers.length > 0) {
                goToStep(missingNumbers[0] - 1);
            }
            return;
        }

        incompleteAlert.classList.add('d-none');
        confirmModal.show();
    });

    confirmSubmitBtn?.addEventListener('click', () => {
        confirmSubmitBtn.disabled = true;
        form.submit();
    });

    updateProgressAndCards();
});
</script>
@endif
@endpush
