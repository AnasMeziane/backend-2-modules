<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tentative;
use App\Models\Quiz;
use App\Models\ReponseEtudiant;
use Illuminate\Http\Request;

/**
 * @OA\Tag(
 *     name="Attempts",
 *     description="API endpoints for quiz attempts management"
 * )
 */
class TentativeController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/tentatives",
     *     tags={"Attempts"},
     *     summary="List all attempts",
     *     description="Get all quiz attempts (Admin/Professor only)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Page number",
     *         required=false,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="List of attempts",
     *         @OA\JsonContent(type="object")
     *     )
     * )
     */
    public function index(Request $request)
    {
        // Les étudiants ne peuvent pas voir toutes les tentatives
        if ($request->user()->role === 'ETUDIANT') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $perPage = $request->query('per_page', 15);
        $tentatives = Tentative::with(['user', 'quiz'])
            ->paginate($perPage);

        return response()->json($tentatives);
    }

    /**
     * @OA\Post(
     *     path="/api/quizzes/{quizId}/start",
     *     tags={"Attempts"},
     *     summary="Start a quiz attempt",
     *     description="Create a new attempt for a student to take a quiz",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="quizId",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Attempt started successfully",
     *         @OA\JsonContent(type="object")
     *     ),
     *     @OA\Response(response=403, description="Not a student")
     * )
     */
    public function start(Request $request, $quizId)
    {
        if ($request->user()->role !== 'ETUDIANT') {
            return response()->json(['message' => 'Only students can take quizzes'], 403);
        }

        $quiz = Quiz::findOrFail($quizId);

        if (!$quiz->est_publie) {
            return response()->json(['message' => 'This quiz is not published'], 403);
        }

        if ($quiz->groupe_id !== $request->user()->groupe_id) {
            return response()->json(['message' => 'You are not in the target group for this quiz'], 403);
        }

        $tentative = Tentative::create([
            'user_id' => $request->user()->id,
            'quiz_id' => $quizId,
            'date_debut' => now(),
            'date_fin' => null,
            'score_final' => null,
            'est_termine' => false,
        ]);

        return response()->json($tentative->load(['user', 'quiz']), 201);
    }

    /**
     * @OA\Post(
     *     path="/api/tentatives/{tentativeId}/submit",
     *     tags={"Attempts"},
     *     summary="Submit quiz attempt",
     *     description="Submit answers and finish a quiz attempt",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="tentativeId",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"reponses"},
     *             @OA\Property(
     *                 property="reponses",
     *                 type="array",
     *                 @OA\Items(
     *                     @OA\Property(property="question_id", type="integer"),
     *                     @OA\Property(property="reponse_id", type="integer")
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Attempt submitted successfully",
     *         @OA\JsonContent(type="object")
     *     )
     * )
     */
    public function submit(Request $request, $tentativeId)
    {
        $tentative = Tentative::findOrFail($tentativeId);

        if ($request->user()->id !== $tentative->user_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'reponses' => 'required|array',
            'reponses.*.question_id' => 'required|integer|exists:questions,id',
            'reponses.*.reponse_id' => 'required|integer|exists:reponses,id',
        ]);

        $score = 0;
        $totalPoints = 0;

        foreach ($validated['reponses'] as $answer) {
            $question = $tentative->quiz->questions()->findOrFail($answer['question_id']);
            $reponse = $question->reponses()->findOrFail($answer['reponse_id']);

            $totalPoints += $question->points;

            ReponseEtudiant::create([
                'tentative_id' => $tentativeId,
                'question_id' => $answer['question_id'],
                'reponse_id' => $answer['reponse_id'],
            ]);

            if ($reponse->est_correcte) {
                $score += $question->points;
            }
        }

        $percentage = $totalPoints > 0 ? ($score / $totalPoints) * 100 : 0;

        $tentative->update([
            'date_fin' => now(),
            'score_final' => $score,
            'est_termine' => true,
        ]);

        return response()->json([
            'message' => 'Quiz submitted successfully',
            'tentative' => $tentative,
            'score' => $score,
            'total_points' => $totalPoints,
            'percentage' => round($percentage, 2),
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/tentatives/{id}",
     *     tags={"Attempts"},
     *     summary="Get attempt details",
     *     description="Get details of a specific attempt",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Attempt details",
     *         @OA\JsonContent(type="object")
     *     )
     * )
     */
    public function show($id)
    {
        $tentative = Tentative::with(['user', 'quiz', 'reponsesEtudiants.reponse'])
            ->findOrFail($id);

        return response()->json($tentative);
    }

    /**
     * @OA\Get(
     *     path="/api/tentatives/student/my-attempts",
     *     tags={"Attempts"},
     *     summary="Get my attempts",
     *     description="Get all attempts of the current student",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Student attempts",
     *         @OA\JsonContent(type="object")
     *     )
     * )
     */
    public function myAttempts(Request $request)
    {
        $tentatives = Tentative::where('user_id', $request->user()->id)
            ->with(['quiz', 'reponsesEtudiants'])
            ->orderBy('date_debut', 'desc')
            ->get();

        return response()->json($tentatives);
    }

    /**
     * @OA\Get(
     *     path="/api/quizzes/{quizId}/attempts",
     *     tags={"Attempts"},
     *     summary="Get quiz attempts",
     *     description="Get all attempts for a specific quiz (Professor only)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="quizId",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Quiz attempts",
     *         @OA\JsonContent(type="object")
     *     )
     * )
     */
    public function quizAttempts(Request $request, $quizId)
    {
        $quiz = Quiz::findOrFail($quizId);

        // Seul l'auteur du quiz (prof) peut voir les tentatives de ce quiz
        if ($request->user()->id !== $quiz->auteur_id || $request->user()->role !== 'PROF') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $tentatives = Tentative::where('quiz_id', $quizId)
            ->with(['user', 'reponsesEtudiants'])
            ->orderBy('date_debut', 'desc')
            ->get();

        return response()->json($tentatives);
    }
}
