<?php

namespace App\Http\Controllers\Api;

/**
 * @OA\OpenApi(
 *     @OA\Info(
 *         version="1.0.0",
 *         title="Quiz Manager API",
 *         description="API pour la gestion des quiz et QCM pour les étudiants",
 *         @OA\Contact(
 *             email="support@quizmanager.com"
 *         ),
 *         @OA\License(
 *             name="MIT"
 *         )
 *     ),
 *     @OA\Server(
 *         url="http://localhost:8000",
 *         description="Local server"
 *     ),
 *     @OA\Server(
 *         url="https://api.quizmanager.com",
 *         description="Production server"
 *     )
 * )
 * 
 * @OA\Components(
 *     @OA\SecurityScheme(
 *         type="http",
 *         description="Login with email and password to get the authentication token",
 *         name="Token based authentication",
 *         in="header",
 *         scheme="bearer",
 *         bearerFormat="JWT",
 *         securityScheme="bearerAuth"
 *     )
 * )
 */
class SwaggerController
{
}
