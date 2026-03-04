<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LessonAttemptRequest;
use App\Http\Resources\Api\LessonResource;
use App\Models\Lesson;
use App\Models\UserLessonProgress;
use App\Models\UserQuestionAttempt;
use App\Models\WeeklyLeagueEntry;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LessonController extends Controller
{
    public function show(Lesson $lesson): JsonResponse
    {
        abort_if(!$lesson->active, 404);

        $userId = Auth::id();

        // Cargar preguntas activas en orden aleatorio
        $lesson->load(['questions' => fn ($q) => $q->active()->inRandomOrder()]);

        // Cargar progreso del usuario
        $progress = UserLessonProgress::where('user_id', $userId)
            ->where('lesson_id', $lesson->id)
            ->first();
        $lesson->setRelation('userProgress', $progress);

        return response()->json((new LessonResource($lesson))->withQuestions());
    }

    public function attempt(LessonAttemptRequest $request, Lesson $lesson): JsonResponse
    {
        abort_if(!$lesson->active, 404);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $score = $request->integer('score');
        $passed = $score >= $lesson->min_pass_percentage;
        $xpEarned = 0;

        DB::transaction(function () use ($request, $lesson, $user, $score, $passed, &$xpEarned) {
            // 1. Registrar intentos por pregunta
            $attempts = collect($request->input('answers'))->map(fn ($a) => [
                'user_id'      => $user->id,
                'question_id'  => $a['question_id'],
                'is_correct'   => $a['is_correct'],
                'given_answer' => $a['given_answer'],
                'time_seconds' => $a['time_seconds'] ?? null,
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
            UserQuestionAttempt::insert($attempts->toArray());

            // 2. Upsert progreso de lección
            $progress = UserLessonProgress::firstOrNew([
                'user_id'   => $user->id,
                'lesson_id' => $lesson->id,
            ]);

            $isFirstPass = $passed && $progress->status !== 'passed';
            $progress->status              = $passed ? 'passed' : 'in_progress';
            $progress->best_score          = max($progress->best_score ?? 0, $score);
            $progress->attempts            = ($progress->attempts ?? 0) + 1;
            $progress->last_attempted_at   = now();
            if ($isFirstPass) {
                $progress->passed_at = now();
            }

            // 3. XP solo al superar (primera vez o mejorando puntuación)
            if ($passed) {
                $xpEarned = 50 * $lesson->difficulty;
                $progress->xp_earned = ($progress->xp_earned ?? 0) + $xpEarned;

                // Actualizar XP total del usuario
                $user->increment('xp', $xpEarned);

                // Actualizar liga semanal
                $weekKey = now()->format('o-\WW');
                WeeklyLeagueEntry::updateOrCreate(
                    ['user_id' => $user->id, 'week_key' => $weekKey],
                    ['xp_weekly' => DB::raw("xp_weekly + {$xpEarned}")]
                );
            }

            // 4. Si falla, perder una vida
            if (!$passed && $user->lives > 0) {
                $user->decrement('lives');
                DB::table('user_life_events')->insert([
                    'user_id'     => $user->id,
                    'type'        => 'lost',
                    'reason'      => 'session_failed',
                    'lives_after' => max(0, $user->lives),
                    'date'        => today(),
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
            }

            $progress->save();
            $user->last_activity_at = now();
            $user->save();
        });

        $user->refresh();

        return response()->json([
            'passed'     => $passed,
            'score'      => $score,
            'xp_earned'  => $xpEarned,
            'user'       => [
                'xp'    => $user->xp,
                'lives' => $user->lives,
            ],
            'progress'   => UserLessonProgress::where('user_id', $user->id)
                ->where('lesson_id', $lesson->id)
                ->first(),
        ]);
    }
}
