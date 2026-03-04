<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LessonResource extends JsonResource
{
    // Controla si se incluyen preguntas (false en listados, true en detalle)
    public bool $withQuestions = false;

    public function withQuestions(bool $value = true): static
    {
        $this->withQuestions = $value;
        return $this;
    }

    public function toArray(Request $request): array
    {
        $data = [
            'id'                  => $this->id,
            'name'                => $this->name,
            'slug'                => $this->slug,
            'description'         => $this->description,
            'difficulty'          => $this->difficulty,
            'estimated_minutes'   => $this->estimated_minutes,
            'min_pass_percentage' => $this->min_pass_percentage,
            'questions_count'     => $this->questions_count ?? $this->questions()->active()->count(),
            'user_progress'       => $this->whenLoaded('userProgress', fn () =>
                $this->userProgress ? [
                    'status'     => $this->userProgress->status,
                    'best_score' => $this->userProgress->best_score,
                    'attempts'   => $this->userProgress->attempts,
                    'xp_earned'  => $this->userProgress->xp_earned,
                    'passed_at'  => $this->userProgress->passed_at,
                ] : null
            ),
        ];

        if ($this->withQuestions) {
            $data['questions'] = QuestionResource::collection(
                $this->whenLoaded('questions', $this->questions)
            );
        }

        return $data;
    }
}
