<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use Illuminate\Http\Request;

/**
 * @OA\Tag(
 *     name="Quizzes",
 *     description="API endpoints for quiz management"
 * )
 */
class QuizController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/quizzes",
     *     tags={"Quizzes"},
     *     summary="List all quizzes",
     *     description="Get all quizzes with pagination",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Page number",
     *         required=false,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Items per page",
     *         required=false,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="List of quizzes",
     *         @OA\JsonContent(type="object")
     *     )
     * )
     */
    public function index(Request $request)
    {
        $perPage = $request->query('per_page', 15);
        $quizzes = Quiz::with(['module', 'groupe', 'auteur', 'questions'])
            ->paginate($perPage);

        return response()->json($quizzes);
    }

    /**
     * @OA\Post(
     *     path="/api/quizzes",
     *     tags={"Quizzes"},
     *     summary="Create a new quiz",
     *     description="Create a new quiz (Professor only)",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"titre","duree_minutes","module_id","groupe_id"},
     *             @OA\Property(property="titre", type="string", example="Quiz Mathématiques"),
     *             @OA\Property(property="description", type="string", example="Quiz sur les équations"),
     *             @OA\Property(property="duree_minutes", type="integer", example=30),
     *             @OA\Property(property="module_id", type="integer", example=1),
     *             @OA\Property(property="groupe_id", type="integer", example=1),
     *             @OA\Property(property="est_publie", type="boolean", example=false)
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Quiz created successfully",
     *         @OA\JsonContent(type="object")
     *     ),
     *     @OA\Response(response=403, description="Unauthorized")
     * )
     */
    public function store(Request $request)
    {
        // Seuls les professeurs peuvent créer des quiz
        if ($request->user()->role !== 'PROF') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duree_minutes' => 'required|integer|min:1',
            'module_id' => 'required|exists:modules,id',
            'groupe_id' => 'required|exists:groupes,id',
            'est_publie' => 'boolean',
        ]);

        $quiz = Quiz::create([
            ...$validated,
            'auteur_id' => $request->user()->id,
            'date_creation' => now(),
        ]);

        return response()->json($quiz->load(['module', 'groupe', 'auteur']), 201);
    }

    /**
     * @OA\Get(
     *     path="/api/quizzes/{id}",
     *     tags={"Quizzes"},
     *     summary="Get quiz details",
     *     description="Get a specific quiz with its questions",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Quiz details",
     *         @OA\JsonContent(type="object")
     *     ),
     *     @OA\Response(response=404, description="Quiz not found")
     * )
     */
    public function show($id)
    {
        $quiz = Quiz::with(['module', 'groupe', 'auteur', 'questions.reponses'])
            ->findOrFail($id);

        return response()->json($quiz);
    }

    /**
     * @OA\Put(
     *     path="/api/quizzes/{id}",
     *     tags={"Quizzes"},
     *     summary="Update quiz",
     *     description="Update quiz details (Professor only)",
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
     *             @OA\Property(property="titre", type="string"),
     *             @OA\Property(property="description", type="string"),
     *             @OA\Property(property="duree_minutes", type="integer"),
     *             @OA\Property(property="est_publie", type="boolean")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Quiz updated successfully",
     *         @OA\JsonContent(type="object")
     *     ),
     *     @OA\Response(response=403, description="Unauthorized")
     * )
     */
    public function update(Request $request, $id)
    {
        $quiz = Quiz::findOrFail($id);

        // Seul l'auteur du quiz peut le modifier
        if ($request->user()->id !== $quiz->auteur_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'titre' => 'string|max:255',
            'description' => 'nullable|string',
            'duree_minutes' => 'integer|min:1',
            'est_publie' => 'boolean',
        ]);

        $quiz->update($validated);

        return response()->json($quiz->load(['module', 'groupe', 'auteur']));
    }

    /**
     * @OA\Delete(
     *     path="/api/quizzes/{id}",
     *     tags={"Quizzes"},
     *     summary="Delete quiz",
     *     description="Delete a quiz (Professor only)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Quiz deleted successfully"
     *     ),
     *     @OA\Response(response=403, description="Unauthorized")
     * )
     */
    public function destroy(Request $request, $id)
    {
        $quiz = Quiz::findOrFail($id);

        // Seul l'auteur du quiz peut le supprimer
        if ($request->user()->id !== $quiz->auteur_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $quiz->delete();

        return response()->json(['message' => 'Quiz deleted successfully']);
    }

    /**
     * @OA\Get(
     *     path="/api/quizzes/available/student",
     *     tags={"Quizzes"},
     *     summary="Get available quizzes for student",
     *     description="Get quizzes available for the current student",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Available quizzes",
     *         @OA\JsonContent(type="object")
     *     )
     * )
     */
    public function availableForStudent(Request $request)
    {
        $user = $request->user();

        // Seuls les étudiants peuvent voir les quiz disponibles pour eux
        if ($user->role !== 'ETUDIANT') {
            return response()->json(['message' => 'Only students can access this'], 403);
        }

        $quizzes = Quiz::where('est_publie', true)
            ->where('groupe_id', $user->groupe_id)
            ->with(['module', 'groupe', 'auteur'])
            ->get();

        return response()->json($quizzes);
    }

    /**
     * @OA\Get(
     *     path="/api/quizzes/by-professor/{professorId}",
     *     tags={"Quizzes"},
     *     summary="Get quizzes by professor",
     *     description="Get all quizzes created by a specific professor",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="professorId",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Quizzes list",
     *         @OA\JsonContent(type="object")
     *     )
     * )
     */
    public function byProfessor($professorId)
    {
        $quizzes = Quiz::where('auteur_id', $professorId)
            ->with(['module', 'groupe', 'auteur', 'questions'])
            ->get();

        return response()->json($quizzes);
    }
}
