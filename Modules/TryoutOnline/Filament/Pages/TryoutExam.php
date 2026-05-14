<?php

namespace Modules\TryoutOnline\Filament\Pages;

use Filament\Pages\Page;
use UnitEnum;
use BackedEnum;
use Modules\TryoutOnline\Models\TryoutPackage;
use Modules\TryoutOnline\Models\TryoutQuestion;
use Modules\TryoutOnline\Models\TryoutQuestionOption;
use Modules\TryoutOnline\Models\TryoutUserTryout;
use Modules\TryoutOnline\Models\TryoutUserAnswer;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class TryoutExam extends Page
{
    protected string $view = 'tryout-online::filament.pages.tryout-exam';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationLabel = 'Try Out Online';

    protected static string | UnitEnum | null $navigationGroup = 'Try Out';

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'tryout-exam';

    protected static ?string $title = 'Try Out Online';

    // Properties untuk exam
    public $packageId = null;
    public $package = null;
    public $questions = [];
    public $currentQuestionIndex = 0;
    public $userAnswers = [];
    public $userTryout = null;
    public $examStarted = false;
    public $examFinished = false;
    public $timeRemaining = 0; // akan diset dari database
    public $showConfirmSubmit = false;

    protected $rules = [
        'userAnswers.*' => 'nullable|exists:tryout_question_options,id',
    ];

    public function mount($package = null)
    {
        if ($package) {
            $this->packageId = $package;
            $this->loadPackage();
        }
    }

    public function loadPackage()
    {
        $this->package = TryoutPackage::with(['questions.options'])
            ->where('id', $this->packageId)
            ->where('is_active', true)
            ->first();

        if (!$this->package) {
            Notification::make()
                ->title('Paket Try Out Tidak Ditemukan')
                ->body('Paket try out yang dipilih tidak tersedia')
                ->danger()
                ->send();
            return redirect()->route('filament.admin.pages.tryout-packages');
        }

        // Set duration dari database (convert menit ke detik)
        $this->timeRemaining = $this->package->duration_minutes * 60;

        $this->questions = $this->package->questions()->with('options')->orderBy('order_number')->get();
        
        // Initialize user answers array
        foreach ($this->questions as $question) {
            $this->userAnswers[$question->id] = null;
        }
    }

    public function getAvailablePackagesProperty()
    {
        return TryoutPackage::where('is_active', true)
            ->orderBy('title')
            ->get();
    }

    public function selectPackage($packageId)
    {
        $this->packageId = $packageId;
        $this->loadPackage();
    }

    public function startExam()
    {
        if (!$this->package) {
            Notification::make()
                ->title('Pilih Paket Try Out')
                ->body('Silakan pilih paket try out terlebih dahulu')
                ->warning()
                ->send();
            return;
        }

        // Check if user already has active tryout for this package
        $existingTryout = TryoutUserTryout::where('user_id', Auth::id())
            ->where('tryout_package_id', $this->packageId)
            ->where('status', 'in_progress')
            ->first();

        if ($existingTryout) {
            $this->userTryout = $existingTryout;
            
            // Calculate remaining time based on started_at
            $startedAt = Carbon::parse($this->userTryout->started_at);
            $totalDurationSeconds = $this->package->duration_minutes * 60;
            $elapsedSeconds = (int) $startedAt->diffInSeconds(now());
            $this->timeRemaining = (int) max(0, $totalDurationSeconds - $elapsedSeconds);
            
            // If time is up, auto submit
            if ($this->timeRemaining <= 0) {
                $this->timeUp();
                return;
            }
            
            // Load existing answers
            $existingAnswers = TryoutUserAnswer::where('tryout_user_tryout_id', $this->userTryout->id)->get();
            foreach ($existingAnswers as $answer) {
                $this->userAnswers[$answer->tryout_question_id] = $answer->tryout_question_option_id;
            }
        } else {
            // Create new tryout session
            $this->userTryout = TryoutUserTryout::create([
                'user_id' => Auth::id(),
                'tryout_package_id' => $this->packageId,
                'started_at' => now(),
                'status' => 'in_progress',
            ]);
            
            // Set full duration for new tryout
            $this->timeRemaining = $this->package->duration_minutes * 60;
        }

        $this->examStarted = true;
        $this->currentQuestionIndex = 0;
    }

    public function goToQuestion($index)
    {
        if ($index >= 0 && $index < count($this->questions)) {
            $this->currentQuestionIndex = $index;
        }
    }

    public function nextQuestion()
    {
        if ($this->currentQuestionIndex < count($this->questions) - 1) {
            $this->currentQuestionIndex++;
        }
    }

    public function previousQuestion()
    {
        if ($this->currentQuestionIndex > 0) {
            $this->currentQuestionIndex--;
        }
    }

    public function selectAnswer($questionId, $optionId)
    {
        $this->userAnswers[$questionId] = $optionId;
        
        // Save answer to database
        if ($this->userTryout) {
            TryoutUserAnswer::updateOrCreate(
                [
                    'tryout_user_tryout_id' => $this->userTryout->id,
                    'tryout_question_id' => $questionId,
                ],
                [
                    'tryout_question_option_id' => $optionId,
                    'answered_at' => now(),
                ]
            );
        }
    }

    public function confirmSubmit()
    {
        $this->showConfirmSubmit = true;
    }

    public function cancelSubmit()
    {
        $this->showConfirmSubmit = false;
    }

    public function submitExam()
    {
        if (!$this->userTryout) {
            return;
        }

        DB::transaction(function () {
            // Calculate score
            $totalQuestions = $this->questions->count();
            $correctAnswers = 0;

            foreach ($this->questions as $question) {
                $userAnswerId = $this->userAnswers[$question->id] ?? null;
                if ($userAnswerId) {
                    $correctOption = $question->options()->where('is_correct', true)->first();
                    if ($correctOption && $correctOption->id == $userAnswerId) {
                        $correctAnswers++;
                    }
                }
            }

            $score = ($correctAnswers / $totalQuestions) * 100;

            // Update tryout session
            $this->userTryout->update([
                'finished_at' => now(),
                'total_score' => $score,
                'status' => 'completed',
            ]);
        });

        $this->examFinished = true;
        $this->showConfirmSubmit = false;

        // Dispatch event to Alpine.js to unlock navigation
        $this->dispatch('exam-finished');

        Notification::make()
            ->title('Try Out Selesai')
            ->body('Try out berhasil diselesaikan dengan skor: ' . number_format($this->userTryout->total_score, 1) . '%')
            ->success()
            ->send();
    }

    public function timeUp()
    {
        // Auto submit when time is up
        $this->submitExam();
    }

    public function resetExam()
    {
        $this->examStarted = false;
        $this->examFinished = false;
        $this->currentQuestionIndex = 0;
        $this->userAnswers = [];
        $this->userTryout = null;
        $this->showConfirmSubmit = false;
        
        if ($this->package) {
            // Reset duration dari database
            $this->timeRemaining = $this->package->duration_minutes * 60;
            foreach ($this->questions as $question) {
                $this->userAnswers[$question->id] = null;
            }
        }
    }

    public function getCurrentQuestionProperty()
    {
        return $this->questions[$this->currentQuestionIndex] ?? null;
    }

    public function getAnsweredQuestionsCountProperty()
    {
        return collect($this->userAnswers)->filter()->count();
    }

    public function getProgressPercentageProperty()
    {
        if (empty($this->questions)) {
            return 0;
        }
        return ($this->answeredQuestionsCount / count($this->questions)) * 100;
    }

    public function getCorrectAnswersCountProperty()
    {
        $correctCount = 0;
        foreach ($this->questions as $question) {
            $userAnswerId = $this->userAnswers[$question->id] ?? null;
            if ($userAnswerId) {
                $correctOption = $question->options()->where('is_correct', true)->first();
                if ($correctOption && $correctOption->id == $userAnswerId) {
                    $correctCount++;
                }
            }
        }
        return $correctCount;
    }
}