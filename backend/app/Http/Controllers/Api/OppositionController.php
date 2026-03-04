<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\OppositionResource;
use App\Models\Opposition;
use App\Models\UserLessonProgress;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OppositionController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        // lessons_count: subquery manual porque la cadena es oposición→bloque→tema→lección (2 intermedios)
        $oppositions = Opposition::active()
            ->withCount('blocks')
            ->addSelect([
                'lessons_count' => DB::table('lessons')
                    ->join('topics', 'topics.id', '=', 'lessons.topic_id')
                    ->join('blocks', 'blocks.id', '=', 'topics.block_id')
                    ->whereColumn('blocks.opposition_id', 'oppositions.id')
                    ->selectRaw('count(*)'),
            ])
            ->orderBy('name')
            ->get();

        return OppositionResource::collection($oppositions);
    }

    public function show(Opposition $opposition): JsonResponse
    {
        $userId = Auth::id();

        // Cargar árbol completo: bloques → temas → lecciones (activas)
        $opposition->load([
            'blocks.topics.lessons' => function ($query) {
                $query->where('active', true)->orderBy('order');
            },
        ]);

        // Cargar el progreso del usuario para todas las lecciones de esta oposición
        $lessonIds = $opposition->blocks->flatMap(fn ($b) => $b->topics)->flatMap(fn ($t) => $t->lessons)->pluck('id');

        $progressByLesson = UserLessonProgress::where('user_id', $userId)
            ->whereIn('lesson_id', $lessonIds)
            ->get()
            ->keyBy('lesson_id');

        // Inyectar progreso en cada lección
        foreach ($opposition->blocks as $block) {
            foreach ($block->topics as $topic) {
                foreach ($topic->lessons as $lesson) {
                    $lesson->setRelation('userProgress', $progressByLesson->get($lesson->id));
                }
            }
        }

        return response()->json(new OppositionResource($opposition));
    }
}
