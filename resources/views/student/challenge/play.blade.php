@extends('layouts.student')

@section('title', 'Question du quiz')

@section('page-title', $challenge->title ?? 'Challenge')

@section('extra-css')
<style>
    .card-play {
        max-width: 700px;
        margin: 0 auto;
    }
    .progress-quiz {
        height: 6px;
        background: rgba(255,255,255,0.2);
        border-radius: 3px;
        margin-bottom: 1.5rem;
    }
    .progress-quiz-fill {
        height: 100%;
        background: linear-gradient(90deg, #38bdf8, #2563eb);
        border-radius: 3px;
        transition: width 1s linear;
    }
    .question-meta {
        color: #94a3b8;
        font-size: 0.9rem;
        margin-bottom: 1rem;
        display: flex;
        justify-content: space-between;
    }
    .timer {
        color: #fca5a5;
        font-weight: bold;
    }
    h3 {
        font-size: 1.4rem;
        font-weight: 600;
        color: white;
        margin: 1.5rem 0;
    }
    .form-group {
        margin-bottom: 1rem;
    }
    .radio-label {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        padding: 0.8rem 1rem;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 1rem;
        cursor: pointer;
        transition: all 0.2s;
        color: #e2e8f0;
    }
    .radio-label:hover {
        background: rgba(56,189,248,0.1);
        border-color: #38bdf8;
    }
    .radio-label input[type="radio"] {
        accent-color: #38bdf8;
        width: 1.2rem;
        height: 1.2rem;
        margin: 0;
    }
    .btn-submit {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: linear-gradient(90deg, #2563eb, #38bdf8);
        border: none;
        padding: 0.7rem 1.5rem;
        border-radius: 2rem;
        font-weight: 600;
        color: white;
        text-decoration: none;
        transition: 0.2s;
        cursor: pointer;
    }
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(56,189,248,0.4);
    }
    .next-wrapper {
        display: flex;
        justify-content: flex-end;
        margin-top: 2rem;
    }
    .question-block {
        margin-bottom: 3rem;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        padding-bottom: 2rem;
    }
    .question-block:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
</style>
@endsection

@section('content')
<div class="card card-play">
    <div class="progress-quiz">
        <div class="progress-quiz-fill" id="timer-bar" style="width:100%;"></div>
    </div>
    <div class="question-meta">
        <span>Répondez à toutes les questions</span>
        <span class="timer" id="timer-text"><i class="far fa-clock"></i> Calcul en cours...</span>
    </div>
    
    <form method="POST" action="{{ route('student.attempt.submit', $attempt->id) }}" id="quiz-form">
        @csrf
        @foreach($challenge->questions as $index => $question)
        <div class="question-block">
            <div class="question-meta" style="margin-bottom: 0;">Question {{ $index + 1 }}/{{ $challenge->questions->count() }}</div>
            <h3>{{ $question->content }}</h3>
            
            @foreach($question->answers as $answer)
            <div class="form-group">
                <label class="radio-label">
                    <input type="radio" name="answers[{{ $question->id }}]" value="{{ $answer->id }}">
                    {{ $answer->content }}
                </label>
            </div>
            @endforeach
        </div>
        @endforeach
        
        <div class="next-wrapper">
            <button type="submit" class="btn-submit">Soumettre le challenge <i class="fas fa-check"></i></button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let remainingSeconds = {{ $remaining }};
        const totalSeconds = {{ $challenge->duration_minutes * 60 }};
        const timerText = document.getElementById('timer-text');
        const timerBar = document.getElementById('timer-bar');
        const form = document.getElementById('quiz-form');
        
        function updateTimer() {
            if (remainingSeconds <= 0) {
                timerText.innerHTML = '<i class="far fa-clock"></i> Temps écoulé !';
                timerBar.style.width = '0%';
                form.submit();
                return;
            }
            
            const m = Math.floor(remainingSeconds / 60);
            const s = remainingSeconds % 60;
            timerText.innerHTML = `<i class="far fa-clock"></i> ${m}:${s.toString().padStart(2, '0')}`;
            
            const percent = (remainingSeconds / totalSeconds) * 100;
            timerBar.style.width = percent + '%';
            
            remainingSeconds--;
            setTimeout(updateTimer, 1000);
        }
        
        updateTimer();
    });
</script>
@endsection
