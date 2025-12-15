<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Groupe;
use Illuminate\Http\Request;

/**
 * @OA\Tag(
 *     name="Groups",
 *     description="API endpoints for group management"
 * )
 */
class GroupeController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/groupes",
     *     tags={"Groups"},
     *     summary="List all groups",
     *     description="Get all groups",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="List of groups",
     *         @OA\JsonContent(type="object")
     *     )
     * )
     */
    public function index()
    {
        $groupes = Groupe::with('users', 'quizzes')->get();

        return response()->json($groupes);
    }

    /**
     * @OA\Post(
     *     path="/api/groupes",
     *     tags={"Groups"},
     *     summary="Create a new group",
     *     description="Create a new group (Admin only)",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"nom"},
     *             @OA\Property(property="nom", type="string", example="Groupe A")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Group created successfully",
     *         @OA\JsonContent(type="object")
     *     ),
     *     @OA\Response(response=403, description="Unauthorized")
     * )
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'annee_scolaire' => 'required|string|max:255',
        ]);

        $groupe = Groupe::create($validated);

        return response()->json($groupe, 201);
    }

    /**
     * @OA\Get(
     *     path="/api/groupes/{id}",
     *     tags={"Groups"},
     *     summary="Get group details",
     *     description="Get a specific group with its students",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Group details",
     *         @OA\JsonContent(type="object")
     *     )
     * )
     */
    public function show($id)
    {
        $groupe = Groupe::with('users', 'quizzes')->findOrFail($id);

        return response()->json($groupe);
    }

    /**
     * @OA\Put(
     *     path="/api/groupes/{id}",
     *     tags={"Groups"},
     *     summary="Update group",
     *     description="Update group details (Admin only)",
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
     *             @OA\Property(property="nom", type="string")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Group updated successfully",
     *         @OA\JsonContent(type="object")
     *     )
     * )
     */
    public function update(Request $request, $id)
    {
        $groupe = Groupe::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'string|max:255',
            'annee_scolaire' => 'string|max:255',
        ]);

        $groupe->update($validated);

        return response()->json($groupe);
    }

    /**
     * @OA\Delete(
     *     path="/api/groupes/{id}",
     *     tags={"Groups"},
     *     summary="Delete group",
     *     description="Delete a group (Admin only)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Group deleted successfully"
     *     )
     * )
     */
    public function destroy(Request $request, $id)
    {
        Groupe::findOrFail($id)->delete();

        return response()->json(['message' => 'Group deleted successfully']);
    }
}
