@extends('layouts.test')

@section('title', 'Pengerjaan Tes DISC')

@section('topbar_right')
    <span id="saveStatusBadge" class="badge rounded-pill text-bg-light border text-secondary px-3 py-2 fw-medium">
        <i class="fa-regular fa-circle-check me-1"></i> Siap menyimpan
    </span>
    <a href="{{ route('test.review', $attempt) }}" class="btn btn-outline-dark btn-sm">
        <i class="fa-solid fa-list-check me-1"></i> <span class="d-none d-sm-inline">Review</span>
    </a>
@endsection

@push('styles')
<style>
    .statement-card {
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        background-color: #ffffff;
        transition: border-color 0.18s ease, background-color 0.18s ease, transform 0.15s ease;
    }

    .statement-card.is-most {
        border-color: #0f172a;
        background-color: #f8fafc;
    }

    .statement-card.is-least {
        border-color: #64748b;
        background-color: #f8fafc;
    }

    .choice-btn {
        min-width: 112px;
        border-radius: 9px;
        font-weight: 600;
        font-size: 0.85rem;
        padding: 0.55rem 0.9rem;
        border: 1.5px solid #cbd5e1;
        background-color: #ffffff;
        color: #334155;
        transition: all 0.15s ease;
        cursor: pointer;
    }

    .choice-btn:hover {
        border-color: #0f172a;
        color: #0f172a;
    }

    .choice-btn.active-most {
        background-color: #0f172a;
        border-color: #0f172a;
        color: #ffffff;
    }

    .choice-btn.active-least {
        background-color: #475569;
        border-color: #475569;
        color: #ffffff;
    }

    .group-pill {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 600;
        border: 1px solid #e2e8f0;
        background-color: #ffffff;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.15s ease;
        cursor: pointer;
    }

    .group-pill.answered {
        background-color: #e2e8f0;
        border-color: #cbd5e1;
        color: #0f172a;
    }

    .group-pill.current {
        background-color: #0f172a;
        border-color: #0f172a;
        color: #ffffff;
    }

    .fade-slide {
        animation: fadeSlideIn 0.2s ease-out;
    }

    @keyframes fadeSlideIn {
        from { opacity: 0.65; transform: translateY(4px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 767.98px) {
        .choice-btn {
            flex: 1 1 0;
            min-width: 0;
            text-align: center;
        }
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="mx-auto" style="max-width: 820px;">
        {{-- Progress Header --}}
        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-end mb-2">
                <div>
                    <span class="text-secondary small fw-semibold text-uppercase" style="letter-spacing: 0.06em;">Progres Pengerjaan</span>
                    <h1 id="questionHeading" class="h4 fw-bold text-dark mb-0 mt-1">
                        Pertanyaan {{ str_pad((string) $initialStep, 2, '0', STR_PAD_LEFT) }} dari {{ str_pad((string) $totalGroups, 2, '0', STR_PAD_LEFT) }}
                    </h1>
                </div>
                <div class="text-end">
                    <span id="progressPercentText" class="fw-bold text-dark fs-5">0%</span>
                    <div id="answeredCounterText" class="small text-secondary">0/{{ $totalGroups }} terjawab</div>
                </div>
            </div>
            <div class="progress" style="height: 8px; border-radius: 99px; background-color: #e2e8f0;">
                <div id="progressBar" class="progress-bar bg-dark" role="progressbar" style="width: 0%; transition: width 0.25s ease;"></div>
            </div>
        </div>

        {{-- Main Question Workspace --}}
        <div class="workspace-card p-3 p-md-4 p-lg-5 mb-4">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 pb-3 mb-3 border-bottom">
                <p id="groupPromptText" class="small text-secondary mb-0"></p>
                <div class="d-flex align-items-center gap-2 flex-shrink-0 small">
                    <span class="badge text-bg-dark">P = Paling Sesuai</span>
                    <span class="badge text-bg-secondary">K = Paling Tidak Sesuai</span>
                </div>
            </div>

            <div id="statementsContainer" class="vstack gap-3 fade-slide"></div>

            <div id="validationHint" class="mt-3 small text-secondary d-flex align-items-center gap-2">
                <i class="fa-regular fa-hand-pointer"></i>
                <span>Pilih <strong>1 pernyataan P (MOST)</strong> dan <strong>1 pernyataan berbeda K (LEAST)</strong> untuk melanjutkan.</span>
            </div>

            <div class="d-flex justify-content-between align-items-center gap-3 mt-4 pt-3 border-top">
                <button type="button" id="prevBtn" class="btn btn-outline-dark px-3 px-md-4">
                    <i class="fa-solid fa-arrow-left me-1"></i> Sebelumnya
                </button>

                <button type="button" id="nextBtn" class="btn btn-dark px-4 px-md-5" disabled>
                    <span id="nextBtnLabel">Selanjutnya</span> <i class="fa-solid fa-arrow-right ms-1"></i>
                </button>
            </div>
        </div>

        {{-- Compact Group Navigator --}}
        <div class="workspace-card p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small fw-semibold text-secondary">Navigasi Kelompok</span>
                <span class="small text-secondary">Klik nomor untuk berpindah kelompok</span>
            </div>
            <div id="groupNavigator" class="d-flex flex-wrap gap-2"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const groups = @json($groups);
    const savedAnswersInitial = @json($savedAnswers);
    const saveUrl = @json(route('test.save-answer', $attempt));
    const reviewUrl = @json(route('test.review', $attempt));
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    let currentStep = @json($initialStep);
    const totalGroups = groups.length;

    // Map groupId => { most_item_id, least_item_id }
    const answers = {};
    Object.keys(savedAnswersInitial || {}).forEach((groupId) => {
        answers[Number(groupId)] = {
            most_item_id: Number(savedAnswersInitial[groupId].most_item_id),
            least_item_id: Number(savedAnswersInitial[groupId].least_item_id),
        };
    });

    // Track in-progress partial selections per groupId
    const draftSelections = {};
    groups.forEach((g) => {
        const existing = answers[g.id];
        draftSelections[g.id] = existing
            ? { most: existing.most_item_id, least: existing.least_item_id }
            : { most: null, least: null };
    });

    const headingEl = document.getElementById('questionHeading');
    const promptEl = document.getElementById('groupPromptText');
    const containerEl = document.getElementById('statementsContainer');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const nextBtnLabel = document.getElementById('nextBtnLabel');
    const progressBar = document.getElementById('progressBar');
    const progressPercentText = document.getElementById('progressPercentText');
    const answeredCounterText = document.getElementById('answeredCounterText');
    const navigatorEl = document.getElementById('groupNavigator');
    const saveStatusBadge = document.getElementById('saveStatusBadge');
    const validationHint = document.getElementById('validationHint');

    let saveQueue = Promise.resolve();
    let debounceTimer = null;

    function pad2(n) {
        return String(n).padStart(2, '0');
    }

    function setSaveStatus(state, detail = '') {
        if (state === 'saving') {
            saveStatusBadge.className = 'badge rounded-pill text-bg-warning-subtle border border-warning-subtle text-dark px-3 py-2 fw-medium';
            saveStatusBadge.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Menyimpan...';
        } else if (state === 'saved') {
            saveStatusBadge.className = 'badge rounded-pill text-bg-success-subtle border border-success-subtle text-success-emphasis px-3 py-2 fw-medium';
            saveStatusBadge.innerHTML = `<i class="fa-solid fa-check me-1"></i> Tersimpan${detail ? ' (' + detail + ')' : ''}`;
        } else if (state === 'error') {
            saveStatusBadge.className = 'badge rounded-pill text-bg-danger-subtle border border-danger-subtle text-danger px-3 py-2 fw-medium';
            saveStatusBadge.innerHTML = '<i class="fa-solid fa-triangle-exclamation me-1"></i> Gagal menyimpan';
        } else {
            saveStatusBadge.className = 'badge rounded-pill text-bg-light border text-secondary px-3 py-2 fw-medium';
            saveStatusBadge.innerHTML = '<i class="fa-regular fa-circle-check me-1"></i> Siap menyimpan';
        }
    }

    function isGroupComplete(groupId) {
        const d = draftSelections[groupId];
        return d && d.most !== null && d.least !== null && d.most !== d.least;
    }

    function countAnswered() {
        return groups.filter((g) => isGroupComplete(g.id)).length;
    }

    function updateProgress() {
        const answered = countAnswered();
        const pct = totalGroups > 0 ? Math.round((answered / totalGroups) * 100) : 0;
        progressBar.style.width = `${pct}%`;
        progressPercentText.textContent = `${pct}%`;
        answeredCounterText.textContent = `${answered}/${totalGroups} terjawab`;
    }

    function renderNavigator() {
        navigatorEl.innerHTML = '';
        groups.forEach((g) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'group-pill';
            if (isGroupComplete(g.id)) {
                btn.classList.add('answered');
            }
            if (g.step === currentStep) {
                btn.classList.add('current');
            }
            btn.textContent = g.step;
            btn.title = `Kelompok ${g.step}`;
            btn.addEventListener('click', () => {
                currentStep = g.step;
                renderCurrentGroup();
            });
            navigatorEl.appendChild(btn);
        });
    }

    function persistGroupAnswer(group, selection, nextStepTarget) {
        clearTimeout(debounceTimer);
        setSaveStatus('saving');

        debounceTimer = setTimeout(() => {
            saveQueue = saveQueue.then(async () => {
                try {
                    const response = await fetch(saveUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({
                            group_id: group.id,
                            most_item_id: selection.most,
                            least_item_id: selection.least,
                            current_group_number: nextStepTarget,
                        }),
                    });

                    if (!response.ok) {
                        throw new Error('HTTP ' + response.status);
                    }

                    const data = await response.json();
                    answers[group.id] = {
                        most_item_id: selection.most,
                        least_item_id: selection.least,
                    };
                    setSaveStatus('saved', data.saved_at || '');
                } catch (err) {
                    setSaveStatus('error');
                }
            });
        }, 120);
    }

    function selectChoice(group, itemId, role) {
        const sel = draftSelections[group.id];

        if (role === 'most') {
            sel.most = (sel.most === itemId) ? null : itemId;
            if (sel.most !== null && sel.least === itemId) {
                sel.least = null;
            }
        } else {
            sel.least = (sel.least === itemId) ? null : itemId;
            if (sel.least !== null && sel.most === itemId) {
                sel.most = null;
            }
        }

        renderCurrentGroup(false);

        if (isGroupComplete(group.id)) {
            persistGroupAnswer(group, sel, currentStep);
        }
    }

    function renderCurrentGroup(animate = true) {
        const group = groups[currentStep - 1];
        if (!group) return;

        headingEl.textContent = `Pertanyaan ${pad2(currentStep)} dari ${pad2(totalGroups)}`;
        promptEl.textContent = group.prompt_text;

        if (animate) {
            containerEl.classList.remove('fade-slide');
            void containerEl.offsetWidth;
            containerEl.classList.add('fade-slide');
        }

        const sel = draftSelections[group.id];
        containerEl.innerHTML = '';

        group.items.forEach((item, index) => {
            const isMost = sel.most === item.id;
            const isLeast = sel.least === item.id;

            const card = document.createElement('div');
            card.className = 'statement-card p-3 p-md-4';
            if (isMost) card.classList.add('is-most');
            if (isLeast) card.classList.add('is-least');

            const layout = document.createElement('div');
            layout.className = 'd-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3';

            const textWrap = document.createElement('div');
            textWrap.className = 'd-flex align-items-start gap-2';

            const numBadge = document.createElement('span');
            numBadge.className = 'badge text-bg-light border text-secondary mt-1 flex-shrink-0';
            numBadge.textContent = String.fromCharCode(65 + index);

            const stmt = document.createElement('div');
            stmt.className = 'fw-medium text-dark';
            stmt.textContent = item.statement_text;

            textWrap.appendChild(numBadge);
            textWrap.appendChild(stmt);

            const controls = document.createElement('div');
            controls.className = 'd-flex gap-2 flex-shrink-0 w-100 w-md-auto';
            controls.style.maxWidth = '260px';

            const mostBtn = document.createElement('button');
            mostBtn.type = 'button';
            mostBtn.className = 'choice-btn' + (isMost ? ' active-most' : '');
            mostBtn.innerHTML = isMost
                ? '<i class="fa-solid fa-check me-1"></i> P (MOST)'
                : 'P (MOST)';
            mostBtn.setAttribute('aria-pressed', isMost ? 'true' : 'false');
            mostBtn.addEventListener('click', () => selectChoice(group, item.id, 'most'));

            const leastBtn = document.createElement('button');
            leastBtn.type = 'button';
            leastBtn.className = 'choice-btn' + (isLeast ? ' active-least' : '');
            leastBtn.innerHTML = isLeast
                ? '<i class="fa-solid fa-xmark me-1"></i> K (LEAST)'
                : 'K (LEAST)';
            leastBtn.setAttribute('aria-pressed', isLeast ? 'true' : 'false');
            leastBtn.addEventListener('click', () => selectChoice(group, item.id, 'least'));

            controls.appendChild(mostBtn);
            controls.appendChild(leastBtn);

            layout.appendChild(textWrap);
            layout.appendChild(controls);
            card.appendChild(layout);
            containerEl.appendChild(card);
        });

        const complete = isGroupComplete(group.id);
        prevBtn.disabled = currentStep <= 1;
        nextBtn.disabled = !complete;
        nextBtnLabel.textContent = currentStep === totalGroups ? 'Review & Kirim' : 'Selanjutnya';

        if (complete) {
            validationHint.innerHTML = '<i class="fa-solid fa-circle-check text-success"></i> <span class="text-success-emphasis fw-medium">Pilihan kelompok ini sudah lengkap. Anda dapat melanjutkan.</span>';
        } else {
            validationHint.innerHTML = '<i class="fa-regular fa-hand-pointer"></i> <span>Pilih <strong>1 pernyataan P (MOST)</strong> dan <strong>1 pernyataan berbeda K (LEAST)</strong> untuk melanjutkan.</span>';
        }

        updateProgress();
        renderNavigator();
    }

    prevBtn.addEventListener('click', () => {
        if (currentStep > 1) {
            currentStep -= 1;
            renderCurrentGroup();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });

    nextBtn.addEventListener('click', async () => {
        const group = groups[currentStep - 1];
        if (!group || !isGroupComplete(group.id)) return;

        // Wait for any pending save before navigating or moving to review
        await saveQueue;

        if (currentStep < totalGroups) {
            currentStep += 1;
            renderCurrentGroup();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        } else {
            window.location.href = reviewUrl;
        }
    });

    renderCurrentGroup();
});
</script>
@endpush
