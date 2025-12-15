<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\Request;

/**
 * @OA\Tag(
 *     name="Questions",
 *     description="API endpoints for question management"
 * )
 */
class QuestionController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/quizzes/{quizId}/questions",
     *     tags={"Questions"},
     *     summary="List questions of a quiz",
     *     description="Get all questions for a specific quiz",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="quizId",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="List of questions",
     *         @OA\JsonContent(type="object")
     *     )
     * )
     */
    public function index($quizId)
    {
        $questions = Question::where('quiz_id', $quizId)
            ->with('reponses')
            ->get();

        return response()->json($questions);
    }

    /**
     * @OA\Post(
     *     path="/api/quizzes/{quizId}/questions",
     *     tags={"Questions"},
     *     summary="Create a new question",
     *     description="Add a question to a quiz (Professor only)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="quizId",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"enonce","points","type"},
     *             @OA\Property(property="enonce", type="string", example="Quelle est la capitale de la France?"),
     *             @OA\Property(property="points", type="integer", example=1),
     *             @OA\Property(property="type", type="string", enum={"QCM","QCU","LIBRE"}, example="QCM")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Question created successfully",
     *         @OA\JsonContent(type="object")
     *     ),
     *     @OA\Response(response=403, description="Unauthorized")
     * )
     */
    public function store(Request $request, $quizId)
    {
        $quiz = Quiz::findOrFail($quizId);

        if ($request->user()->id !== $quiz->auteur_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'enonce' => 'required|string',
            'points' => 'required|integer|min:1',
            'type' => 'required|in:QCM,QCU,LIBRE',
        ]);

        $question = Question::create([
            ...$validated,
            'quiz_id' => $quizId,
        ]);

        return response()->json($question, 201);
    }

    /**
     * @OA\Get(
     *     path="/api/questions/{id}",
     *     tags={"Questions"},
     *     summary="Get question details",
     *     description="Get a specific question with its answers",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Question details",
     *         @OA\JsonContent(type="object")
     *     )
     * )
     */
    public function show($id)
    {
        $question = Question::with('reponses')->findOrFail($id);

        return response()->json($question);
    }

    /**
     * @OA\Put(
     *     path="/api/questions/{id}",
     *     tags={"Questions"},
     *     summary="Update question",
     *     description="Update question details (Professor only)",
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
     *             @OA\Property(property="enonce", type="string"),
     *             @OA\Property(property="points", type="integer"),
     *             @OA\Property(property="type", type="string")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Question updated successfully",
     *         @OA\JsonContent(type="object")
     *     )
     * )
     */
    public function update(Request $request, $id)
    {
        $question = Question::findOrFail($id);
        $quiz = $question->quiz;

        if ($request->user()->id !== $quiz->auteur_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'enonce' => 'string',
            'points' => 'integer|min:1',
            'type' => 'in:QCM,QCU,LIBRE',
        ]);

        $question->update($validated);

        return response()->json($question);
    }

    /**
     * @OA\Delete(
     *     path="/api/questions/{id}",
     *     tags={"Questions"},
     *     summary="Delete question",
     *     description="Delete a question (Professor only)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Question deleted successfully"
     *     )
     * )
     */
    public function destroy(Request $request, $id)
    {
        $question = Question::findOrFail($id);
        $quiz = $question->quiz;

        if ($request->user()->id !== $quiz->auteur_id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $question->delete();

        return response()->json(['message' => 'Question deleted successfully']);
    }
}
