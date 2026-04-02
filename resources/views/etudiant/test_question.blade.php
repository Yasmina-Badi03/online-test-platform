@extends('etudiant.layout')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-secondary text-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Question {{ $currentQuestionIndex + 1 }}/{{ $totalQuestions }}</h4>
                        <div id="timer" class="badge bg-light text-primary px-3 py-2">
                            <i class="fas fa-clock me-2"></i>
                            <span id="countdown">{{ $question->duree_max }}</span> secondes
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="question-content mb-4">
                        <h5 class="question-text">{{ $question->ennonce }}</h5>
                    </div>

                    <form id="question-form" action="{{ route('etudiant.test.submitQuestion', ['id_test' => $id_test, 'index' => $currentQuestionIndex]) }}" method="POST">
                        @csrf
                        <div class="choices-container">
                            @foreach ($question->shuffled_choices as $choice)
                                <div class="choice-wrapper mb-3">
                                    <div class="form-check custom-choice">
                                        <input class="form-check-input visually-hidden" 
                                               type="checkbox" 
                                               name="answers[]" 
                                               value="{{ $choice }}" 
                                               id="choice-{{ $loop->index }}">
                                        <label class="form-check-label choice-label" for="choice-{{ $loop->index }}">
                                            <div class="choice-content">
                                                <span class="choice-letter">{{ chr(65 + $loop->index) }}</span>
                                                <span class="choice-text">{{ $choice }}</span>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="actions-container d-flex justify-content-between mt-4">
                            <button type="button" class="btn btn-outline-secondary px-4" 
                                    onclick="document.getElementById('skip-form').submit();">
                                <i class="fas fa-forward me-2"></i>Ignorer
                            </button>
                            <button type="submit" class="btn btn-primary px-4" id="submit-btn" disabled>
                                <i class="fas fa-check me-2"></i>Suivant
                            </button>
                        </div>
                    </form>

                    <form id="skip-form" action="{{ route('etudiant.test.skipQuestion', ['id_test' => $id_test, 'index' => $currentQuestionIndex]) }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.question-text {
    font-size: 1.25rem;
    color: #2c3e50;
    line-height: 1.6;
    padding-bottom: 1rem;
    border-bottom: 1px solid #e9ecef;
}

.custom-choice input[type="radio"] + label {
    cursor: pointer;
    display: block;
    width: 100%;
}

.choice-content {
    display: flex;
    align-items: center;
    padding: 1rem 1.25rem;
    background-color: #f8f9fa;
    border: 2px solid #e9ecef;
    border-radius: 0.5rem;
    transition: all 0.2s ease-in-out;
}

    .custom-choice input[type="checkbox"] + label {
        cursor: pointer;
        display: block;
        width: 100%;
    }

    .custom-choice input[type="checkbox"]:checked + label .choice-content {
        background-color: #e3f2fd;
        border-color: #1976d2;
    }

    .custom-choice input[type="checkbox"] + label .choice-content:hover {
        background-color: #e9ecef;
        transform: translateX(5px);
    }

.choice-letter {
    font-size: 1.1rem;
    font-weight: 600;
    color: #1976d2;
    width: 2rem;
    margin-right: 1rem;
}

.choice-text {
    font-size: 1.1rem;
    color: #495057;
}

.custom-choice input[type="radio"] + label .choice-content:hover {
    background-color: #e9ecef;
    transform: translateX(5px);
}

#timer {
    font-size: 1rem;
    font-weight: 500;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.actions-container {
    border-top: 1px solid #e9ecef;
    padding-top: 1.5rem;
    margin-top: 2rem;
}

@media (max-width: 768px) {
    .col-md-10 {
        padding: 0 1rem;
    }
    
    .choice-content {
        padding: 0.75rem 1rem;
    }
    
    .choice-text {
        font-size: 1rem;
    }
}
</style>

<script>
// Timer initialization
let countdown = {{ $question->duree_max }};
const countdownElement = document.getElementById('countdown');
const form = document.getElementById('question-form');
const submitButton = document.getElementById('submit-btn');
const timer = document.getElementById('timer');

// Handle choice selection
const checkboxes = document.querySelectorAll('input[name="answers[]"]');
checkboxes.forEach(checkbox => {
    checkbox.addEventListener('change', () => {
        const anyChecked = Array.from(checkboxes).some(cb => cb.checked);
        submitButton.disabled = !anyChecked;
        if (anyChecked) {
            submitButton.classList.remove('btn-primary');
            submitButton.classList.add('btn-success');
        } else {
            submitButton.classList.add('btn-primary');
            submitButton.classList.remove('btn-success');
        }
    });
});

// Timer countdown
const timerInterval = setInterval(() => {
    countdown--;
    countdownElement.textContent = countdown;
    
    // Warning state
    if (countdown <= 5) {
        timer.classList.remove('bg-light', 'text-secondary');
        timer.classList.add('bg-danger', 'text-white');
    }

    if (countdown <= 0) {
        clearInterval(timerInterval);
        submitButton.disabled = false;
        form.submit();
    }
}, 1000);

   
</script>
@endsection