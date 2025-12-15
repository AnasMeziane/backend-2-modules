<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Module;
use Illuminate\Http\Request;

/**
 * @OA\Tag(
 *     name="Modules",
 *     description="API endpoints for module management"
 * )
 */
class ModuleController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/modules",
     *     tags={"Modules"},
     *     summary="List all modules",
     *     description="Get all modules",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="List of modules",
     *         @OA\JsonContent(type="object")
     *     )
     * )
     */
    public function index()
    {
        $modules = Module::with('quizzes')->get();

        return response()->json($modules);
    }

    /**
     * @OA\Post(
     *     path="/api/modules",
     *     tags={"Modules"},
     *     summary="Create a new module",
     *     description="Create a new module (Admin only)",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"nom","code"},
     *             @OA\Property(property="nom", type="string", example="Mathématiques"),
     *             @OA\Property(property="code", type="string", example="MATH101")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Module created successfully",
     *         @OA\JsonContent(type="object")
     *     ),
     *     @OA\Response(response=403, description="Unauthorized")
     * )
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'code' => 'required|string|unique:modules',
        ]);

        $module = Module::create($validated);

        return response()->json($module, 201);
    }

    /**
     * @OA\Get(
     *     path="/api/modules/{id}",
     *     tags={"Modules"},
     *     summary="Get module details",
     *     description="Get a specific module with its quizzes",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Module details",
     *         @OA\JsonContent(type="object")
     *     )
     * )
     */
    public function show($id)
    {
        $module = Module::with('quizzes')->findOrFail($id);

        return response()->json($module);
    }

    /**
     * @OA\Put(
     *     path="/api/modules/{id}",
     *     tags={"Modules"},
     *     summary="Update module",
     *     description="Update module details (Admin only)",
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
     *             @OA\Property(property="nom", type="string"),
     *             @OA\Property(property="code", type="string")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Module updated successfully",
     *         @OA\JsonContent(type="object")
     *     )
     * )
     */
    public function update(Request $request, $id)
    {
        $module = Module::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'string|max:255',
            'code' => 'string|unique:modules,code,' . $id,
        ]);

        $module->update($validated);

        return response()->json($module);
    }

    /**
     * @OA\Delete(
     *     path="/api/modules/{id}",
     *     tags={"Modules"},
     *     summary="Delete module",
     *     description="Delete a module (Admin only)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Module deleted successfully"
     *     )
     * )
     */
    public function destroy(Request $request, $id)
    {
        Module::findOrFail($id)->delete();

        return response()->json(['message' => 'Module deleted successfully']);
    }
}
