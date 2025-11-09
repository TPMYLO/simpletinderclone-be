<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Person;
use App\Models\UserInteraction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * @OA\Info(
 *     title="Tinder Clone API",
 *     version="1.0.0",
 *     description="Dating application API similar to Tinder. Provides endpoints for managing user interactions, recommendations, and matches.",
 *     @OA\Contact(
 *         email="admin@tinderclone.com"
 *     )
 * )
 * @OA\Server(
 *     url="http://localhost:8000",
 *     description="Local Development Server"
 * )
 */
class DatingController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/people/recommended",
     *     summary="Get recommended people",
     *     description="Returns a paginated list of recommended people. Excludes people that the user has already liked or disliked.",
     *     tags={"People"},
     *     @OA\Parameter(
     *         name="user_id",
     *         in="query",
     *         description="ID of the currently logged-in user",
     *         required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Page number for pagination",
     *         required=false,
     *         @OA\Schema(type="integer", default=1)
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Number of items per page",
     *         required=false,
     *         @OA\Schema(type="integer", default=10)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successfully retrieved recommended people",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Successfully retrieved recommended people"),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="current_page", type="integer", example=1),
     *                 @OA\Property(property="data", type="array",
     *                     @OA\Items(
     *                         @OA\Property(property="id", type="integer", example=2),
     *                         @OA\Property(property="name", type="string", example="Michael Chen"),
     *                         @OA\Property(property="age", type="integer", example=28),
     *                         @OA\Property(property="pictures", type="array", @OA\Items(type="string")),
     *                         @OA\Property(property="location", type="string", example="Bandung, Indonesia"),
     *                         @OA\Property(property="likes_count", type="integer", example=32)
     *                     )
     *                 ),
     *                 @OA\Property(property="per_page", type="integer", example=10),
     *                 @OA\Property(property="total", type="integer", example=19)
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Validation error - user_id is required"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="User not found"
     *     )
     * )
     */
    public function getRecommendedPeople(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:people,id'
        ]);

        $userId = $request->input('user_id');
        $perPage = $request->input('per_page', 10);

        // Get IDs of people the user has already interacted with
        $interactedIds = UserInteraction::where('user_id', $userId)
            ->pluck('target_person_id')
            ->toArray();

        // Add the user's own ID to exclude from recommendations
        $interactedIds[] = $userId;

        // Get people the user hasn't interacted with, ordered by creation date
        $people = Person::whereNotIn('id', $interactedIds)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Successfully retrieved recommended people',
            'data' => $people
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/people/{id}/like",
     *     summary="Like a person",
     *     description="Send a like to another person. This increments the likes_count on the target person and checks for mutual matches.",
     *     tags={"Interactions"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of the person to like",
     *         required=true,
     *         @OA\Schema(type="integer", example=2)
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"user_id"},
     *             @OA\Property(property="user_id", type="integer", example=1, description="ID of the currently logged-in user")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successfully liked the person",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Successfully liked the person"),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="target_person", type="object",
     *                     @OA\Property(property="id", type="integer", example=2),
     *                     @OA\Property(property="name", type="string", example="Michael Chen"),
     *                     @OA\Property(property="likes_count", type="integer", example=33)
     *                 ),
     *                 @OA\Property(property="is_match", type="boolean", example=false, description="True if both users liked each other")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Validation error or already interacted with this person"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Person not found"
     *     )
     * )
     */
    public function likePerson(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:people,id'
        ]);

        $userId = $request->input('user_id');
        $targetPerson = Person::findOrFail($id);

        // Check if the user has already interacted with this person
        $existingInteraction = UserInteraction::where('user_id', $userId)
            ->where('target_person_id', $id)
            ->first();

        if ($existingInteraction) {
            return response()->json([
                'success' => false,
                'message' => 'You have already interacted with this person'
            ], 400);
        }

        // Create interaction and update likes_count in a single transaction
        DB::transaction(function () use ($userId, $id, $targetPerson) {
            UserInteraction::create([
                'user_id' => $userId,
                'target_person_id' => $id,
                'action' => 'like'
            ]);

            $targetPerson->increment('likes_count');
        });

        return response()->json([
            'success' => true,
            'message' => 'Successfully liked the person',
            'data' => [
                'target_person' => $targetPerson->fresh(),
                'is_match' => $this->checkMatch($userId, $id)
            ]
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/people/{id}/dislike",
     *     summary="Dislike a person",
     *     description="Send a dislike to another person. This person will not appear in recommendations anymore.",
     *     tags={"Interactions"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of the person to dislike",
     *         required=true,
     *         @OA\Schema(type="integer", example=3)
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"user_id"},
     *             @OA\Property(property="user_id", type="integer", example=1, description="ID of the currently logged-in user")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successfully disliked the person",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Successfully disliked the person")
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Validation error or already interacted with this person"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Person not found"
     *     )
     * )
     */
    public function dislikePerson(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:people,id'
        ]);

        $userId = $request->input('user_id');

        // Check if target person exists
        Person::findOrFail($id);

        // Check if the user has already interacted with this person
        $existingInteraction = UserInteraction::where('user_id', $userId)
            ->where('target_person_id', $id)
            ->first();

        if ($existingInteraction) {
            return response()->json([
                'success' => false,
                'message' => 'You have already interacted with this person'
            ], 400);
        }

        // Save dislike
        UserInteraction::create([
            'user_id' => $userId,
            'target_person_id' => $id,
            'action' => 'dislike'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Successfully disliked the person'
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/people/liked",
     *     summary="Get liked people",
     *     description="Returns a list of all people that the user has liked.",
     *     tags={"Interactions"},
     *     @OA\Parameter(
     *         name="user_id",
     *         in="query",
     *         description="ID of the currently logged-in user",
     *         required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successfully retrieved liked people",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Successfully retrieved liked people"),
     *             @OA\Property(property="data", type="array",
     *                 @OA\Items(
     *                     @OA\Property(property="id", type="integer", example=2),
     *                     @OA\Property(property="name", type="string", example="Michael Chen"),
     *                     @OA\Property(property="age", type="integer", example=28),
     *                     @OA\Property(property="pictures", type="array", @OA\Items(type="string")),
     *                     @OA\Property(property="location", type="string", example="Bandung, Indonesia"),
     *                     @OA\Property(property="likes_count", type="integer", example=33)
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Validation error - user_id is required"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="User not found"
     *     )
     * )
     */
    public function getLikedPeople(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:people,id'
        ]);

        $userId = $request->input('user_id');

        // Get all people that the user has liked
        $likedPeople = Person::whereHas('receivedInteractions', function ($query) use ($userId) {
            $query->where('user_id', $userId)
                  ->where('action', 'like');
        })->with(['receivedInteractions' => function ($query) use ($userId) {
            $query->where('user_id', $userId);
        }])->get();

        return response()->json([
            'success' => true,
            'message' => 'Successfully retrieved liked people',
            'data' => $likedPeople
        ]);
    }

    /**
     * Helper function to check if there's a mutual match
     */
    private function checkMatch($userId, $targetPersonId)
    {
        // Check if the target person also liked the user
        $mutualLike = UserInteraction::where('user_id', $targetPersonId)
            ->where('target_person_id', $userId)
            ->where('action', 'like')
            ->exists();

        return $mutualLike;
    }
}
