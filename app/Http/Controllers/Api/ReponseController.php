<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reponse;
use App\Models\Question;
use Illuminate\Http\Request;

/**
 * @OA\Tag(
 *     name="Answers",
 *     description="API endpoints for answer management"
 * )
 */
class ReponseController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/questions/{questionId}/reponses",
     *     tags={"Answers"},
     *     summary="List answers for a question",
     *     description="Get all possible answers for a question",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="questionId",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="List of answers",
     *         @OA\JsonContent(type="object")
     *     )
     * )
     */
    public function index($questionId)
    {
        $reponses = Reponse::where('question_id', $questionId)->get();

        return response()->json($reponses);
    }

    /**
     * @OA\Post(
     *     path="/api/questions/{questionId}/reponses",
     *     tags={"Answers"},
     *     summary="Create a new answer",
     *     description="Add an answer option to a question (Professor only)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="questionId",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"texte","est_correcte"},
     *             @OA\Property(property="texte", type="string", example="Paris"),
     *             @OA\Property(property="est_correcte", type="boolean", example=true)
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Answer created successfully",
     *         @OA\JsonContent(type="object")
     *     ),
     *     @OA\Response(response=403, description="Unauthorized")
     * )
     */
    public function store(Request $request, $questionId)
    {
        $question = Question::findOrFail($questionId);
        $quiz = $question->quiz;

        if ($request->user()->id !== $quiz->auteur_id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'texte' => 'required|string',
            'est_correcte' => 'required|boolean',
        ]);

        $reponse = Reponse::create([
            ...$validated,
            'question_id' => $questionId,
        ]);

        return response()->json($reponse, 201);
    }

    /**
     * @OA\Get(
     *     path="/api/reponses/{id}",
     *     tags={"Answers"},
     *     summary="Get answer details",
     *     description="Get a specific answer",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Answer details",
     *         @OA\JsonContent(type="object")
     *     )
     * )
     */
    public function show($id)
    {
        $reponse = Reponse::findOrFail($id);

        return response()->json($reponse);
    }

    /**
     * @OA\Put(
     *     path="/api/reponses/{id}",
     *     tags={"Answers"},
     *     summary="Update answer",
     *     description="Update answer details (Professor only)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="texte", type="string"),
     *             @OA\Property(property="est_correcte", type="boolean")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Answer updated successfully",
     *         @OA\JsonContent(type="object")
     *     )
     * )
     */
    public function update(Request $request, $id)
    {
        $reponse = Reponse::findOrFail($id);
        $question = $reponse->question;
        $quiz = $question->quiz;

        if ($request->user()->id !== $quiz->auteur_id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'texte' => 'string',
            'est_correcte' => 'boolean',
        ]);

        $reponse->update($validated);

        return response()->json($reponse);
    }

    /**
     * @OA\Delete(
     *     path="/api/reponses/{id}",
     *     tags={"Answers"},
     *     summary="Delete answer",
     *     description="Delete an answer (Professor only)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Answer deleted successfully"
     *     )
     * )
     */
    public function destroy(Request $request, $id)
    {
        $reponse = Reponse::findOrFail($id);
        $question = $reponse->question;
        $quiz = $question->quiz;

        if ($request->user()->id !== $quiz->auteur_id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $reponse->delete();

        return response()->json(['message' => 'Answer deleted successfully']);
    }
}
