<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Tentative;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * @OA\Tag(
 *     name="Statistics",
 *     description="API endpoints for statistics and results"
 * )
 */
class StatisticsController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/quizzes/{quizId}/statistics",
     *     tags={"Statistics"},
     *     summary="Get quiz statistics",
     *     description="Get statistics for a specific quiz (Professor only)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="quizId",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Quiz statistics",
     *         @OA\JsonContent(type="object")
     *     )
     * )
     */
    public function quizStatistics(Request $request, $quizId)
    {
        $quiz = Quiz::findOrFail($quizId);

        // Seul le professeur auteur du quiz peut voir ses statistiques
        if ($request->user()->id !== $quiz->auteur_id || $request->user()->role !== 'PROF') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $tentatives = Tentative::where('quiz_id', $quizId)
            ->where('statut', 'termine')
            ->get();

        $totalAttempts = $tentatives->count();
        $averageScore = $totalAttempts > 0 ? $tentatives->avg('score') : 0;
        $maxScore = $totalAttempts > 0 ? $tentatives->max('score') : 0;
        $minScore = $totalAttempts > 0 ? $tentatives->min('score') : 0;

        $totalPoints = $quiz->questions->sum('points');
        $averagePercentage = $totalPoints > 0 ? ($averageScore / $totalPoints) * 100 : 0;

        return response()->json([
            'quiz_id' => $quizId,
            'quiz_title' => $quiz->titre,
            'total_attempts' => $totalAttempts,
            'average_score' => round($averageScore, 2),
            'max_score' => $maxScore,
            'min_score' => $minScore,
            'total_points' => $totalPoints,
            'average_percentage' => round($averagePercentage, 2),
            'attempts' => $tentatives->map(function ($t) use ($totalPoints) {
                return [
                    'id' => $t->id,
                    'student_name' => $t->etudiant->name,
                    'student_email' => $t->etudiant->email,
                    'score' => $t->score,
                    'percentage' => $totalPoints > 0 ? round(($t->score / $totalPoints) * 100, 2) : 0,
                    'date_debut' => $t->date_debut,
                    'date_fin' => $t->date_fin,
                    'duration_minutes' => $t->date_fin ? $t->date_fin->diffInMinutes($t->date_debut) : null,
                ];
            }),
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/students/{studentId}/statistics",
     *     tags={"Statistics"},
     *     summary="Get student statistics",
     *     description="Get statistics for a specific student",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="studentId",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Student statistics",
     *         @OA\JsonContent(type="object")
     *     )
     * )
     */
    public function studentStatistics(Request $request, $studentId)
    {
        $student = User::findOrFail($studentId);

        $user = $request->user();

        // Un étudiant peut voir ses propres stats, un professeur peut voir les stats de n'importe quel étudiant
        if ($user->id !== (int) $studentId && $user->role !== 'PROF') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $tentatives = Tentative::where('etudiant_id', $studentId)
            ->where('statut', 'termine')
            ->with('quiz')
            ->get();

        $totalAttempts = $tentatives->count();
        $averageScore = $totalAttempts > 0 ? $tentatives->avg('score') : 0;

        return response()->json([
            'student_id' => $studentId,
            'student_name' => $student->name,
            'student_email' => $student->email,
            'total_attempts' => $totalAttempts,
            'average_score' => round($averageScore, 2),
            'attempts' => $tentatives->map(function ($t) {
                $totalPoints = $t->quiz->questions->sum('points');
                return [
                    'id' => $t->id,
                    'quiz_title' => $t->quiz->titre,
                    'quiz_id' => $t->quiz->id,
                    'score' => $t->score,
                    'total_points' => $totalPoints,
                    'percentage' => $totalPoints > 0 ? round(($t->score / $totalPoints) * 100, 2) : 0,
                    'date_debut' => $t->date_debut,
                    'date_fin' => $t->date_fin,
                    'duration_minutes' => $t->date_fin ? $t->date_fin->diffInMinutes($t->date_debut) : null,
                ];
            }),
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/modules/{moduleId}/statistics",
     *     tags={"Statistics"},
     *     summary="Get module statistics",
     *     description="Get statistics for all quizzes in a module",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="moduleId",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Module statistics",
     *         @OA\JsonContent(type="object")
     *     )
     * )
     */
    public function moduleStatistics(Request $request, $moduleId)
    {
        // Un étudiant ne peut pas voir les statistiques globales d'un module
        if ($request->user()->role === 'ETUDIANT') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $quizzes = Quiz::where('module_id', $moduleId)->get();

        $statistics = $quizzes->map(function ($quiz) {
            $tentatives = Tentative::where('quiz_id', $quiz->id)
                ->where('statut', 'termine')
                ->get();

            $totalAttempts = $tentatives->count();
            $averageScore = $totalAttempts > 0 ? $tentatives->avg('score') : 0;
            $totalPoints = $quiz->questions->sum('points');
            $averagePercentage = $totalPoints > 0 ? ($averageScore / $totalPoints) * 100 : 0;

            return [
                'quiz_id' => $quiz->id,
                'quiz_title' => $quiz->titre,
                'total_attempts' => $totalAttempts,
                'average_score' => round($averageScore, 2),
                'average_percentage' => round($averagePercentage, 2),
                'total_points' => $totalPoints,
            ];
        });

        return response()->json([
            'module_id' => $moduleId,
            'quizzes_statistics' => $statistics,
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/dashboard/professor",
     *     tags={"Statistics"},
     *     summary="Get professor dashboard",
     *     description="Get dashboard data for a professor",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Professor dashboard data",
     *         @OA\JsonContent(type="object")
     *     )
     * )
     */
    public function professorDashboard(Request $request)
    {
        // Tableau de bord professeur : uniquement pour les rôles PROF
        if ($request->user()->role !== 'PROF') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $quizzes = $request->user()->quizzesCrees()->get();
        $totalQuizzes = $quizzes->count();

        $totalAttempts = Tentative::whereIn('quiz_id', $quizzes->pluck('id'))
            ->where('statut', 'termine')
            ->count();

        $averageScore = Tentative::whereIn('quiz_id', $quizzes->pluck('id'))
            ->where('statut', 'termine')
            ->avg('score') ?? 0;

        return response()->json([
            'total_quizzes' => $totalQuizzes,
            'total_attempts' => $totalAttempts,
            'average_score' => round($averageScore, 2),
            'quizzes' => $quizzes->map(function ($quiz) {
                $attempts = Tentative::where('quiz_id', $quiz->id)
                    ->where('statut', 'termine')
                    ->count();

                return [
                    'id' => $quiz->id,
                    'title' => $quiz->titre,
                    'attempts' => $attempts,
                    'published' => $quiz->est_publie,
                ];
            }),
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/dashboard/student",
     *     tags={"Statistics"},
     *     summary="Get student dashboard",
     *     description="Get dashboard data for a student",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Student dashboard data",
     *         @OA\JsonContent(type="object")
     *     )
     * )
     */
    public function studentDashboard(Request $request)
    {
        // Tableau de bord étudiant : uniquement pour les rôles ETUDIANT
        if ($request->user()->role !== 'ETUDIANT') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $tentatives = Tentative::where('etudiant_id', $request->user()->id)
            ->where('statut', 'termine')
            ->with('quiz')
            ->get();

        $totalAttempts = $tentatives->count();
        $averageScore = $totalAttempts > 0 ? $tentatives->avg('score') : 0;

        $availableQuizzes = Quiz::where('est_publie', true)
            ->where('groupe_id', $request->user()->groupe_id)
            ->count();

        return response()->json([
            'total_attempts' => $totalAttempts,
            'average_score' => round($averageScore, 2),
            'available_quizzes' => $availableQuizzes,
            'recent_attempts' => $tentatives->take(5)->map(function ($t) {
                $totalPoints = $t->quiz->questions->sum('points');
                return [
                    'id' => $t->id,
                    'quiz_title' => $t->quiz->titre,
                    'score' => $t->score,
                    'percentage' => $totalPoints > 0 ? round(($t->score / $totalPoints) * 100, 2) : 0,
                    'date' => $t->date_fin,
                ];
            }),
        ]);
    }
}
