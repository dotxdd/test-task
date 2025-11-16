<?php

namespace Modules\Patient\App\Http\Controllers\Api;

use Illuminate\Routing\Controller;
use Modules\Patient\App\Transformers\PatientResource;

/**
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     description="Enter token in format (Bearer <token>)"
 * )
 */
class ResultsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }

    /**
     * @OA\Get(
     *     path="/api/results",
     *     summary="Get authenticated patient's results",
     *     tags={"Patient Data"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(
     *                 property="patient",
     *                 type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="name", type="string", example="Piotr"),
     *                 @OA\Property(property="surname", type="string", example="Kowalski"),
     *                 @OA\Property(property="sex", type="string", example="male"),
     *                 @OA\Property(property="birthDate", type="string", format="date", example="1983-04-12"),
     *             ),
     *             @OA\Property(
     *                 property="orders",
     *                 type="array",
     *                 @OA\Items(
     *                     type="object",
     *                     @OA\Property(property="orderId", type="string", example="1"),
     *                     @OA\Property(
     *                         property="results",
     *                         type="array",
     *                         @OA\Items(
     *                             type="object",
     *                             @OA\Property(property="name", type="string", example="Protoporfiryna cynkowa"),
     *                             @OA\Property(property="value", type="string", example="4.0"),
     *                             @OA\Property(property="reference", type="string", example="< 40,0"),
     *                         )
     *                     )
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated. Token is missing or invalid.",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Unauthenticated.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Patient not found.",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string", example="Patient not found")
     *         )
     *     )
     * )
     */
    public function index()
    {
        $patient = auth('api')->user();

        if (!$patient) {
            return response()->json(['error' => 'Patient not found'], 404);
        }

        $patient->load('orders.results');

        return new PatientResource($patient);
    }
}