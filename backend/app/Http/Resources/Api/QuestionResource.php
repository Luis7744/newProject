<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuestionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $data = [
            'id'         => $this->id,
            'type'       => $this->type,
            'statement'  => $this->statement,
            'difficulty' => $this->difficulty,
        ];

        if ($this->type === 'test') {
            $data['options'] = [
                'a' => $this->option_a,
                'b' => $this->option_b,
                'c' => $this->option_c,
                'd' => $this->option_d,
            ];
        }

        // correct_answer se omite: se valida en el servidor al registrar el intento
        return $data;
    }
}
