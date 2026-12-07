<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAnnouncementRequest;
use App\Http\Resources\AnnouncementResource;
use App\Models\Announcement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Announcement::with(['department', 'creator'])
            ->published()
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at');

        if ($request->filled('audience')) {
            $query->where('audience', $request->audience);
        }

        return AnnouncementResource::collection(
            $query->paginate($request->integer('per_page', 15))
        );
    }

    public function store(StoreAnnouncementRequest $request): JsonResponse
    {
        $announcement = Announcement::create(array_merge($request->validated(), [
            'created_by' => $request->user()->id,
            'published_at' => $request->published_at ?? now(),
        ]));

        return response()->json([
            'message' => 'تم نشر الإعلان بنجاح.',
            'announcement' => new AnnouncementResource($announcement->load(['department', 'creator'])),
        ], 201);
    }

    public function show(Announcement $announcement): JsonResponse
    {
        return response()->json([
            'announcement' => new AnnouncementResource($announcement->load(['department', 'creator'])),
        ]);
    }

    public function update(Request $request, Announcement $announcement): JsonResponse
    {
        $data = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'body' => ['sometimes', 'string'],
            'audience' => ['sometimes', 'in:all,departments,employees'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'published_at' => ['nullable', 'date'],
            'is_pinned' => ['sometimes', 'boolean'],
        ]);

        $announcement->update($data);

        return response()->json([
            'message' => 'تم تحديث الإعلان بنجاح.',
            'announcement' => new AnnouncementResource($announcement->fresh()->load(['department', 'creator'])),
        ]);
    }

    public function destroy(Announcement $announcement): JsonResponse
    {
        $announcement->delete();

        return response()->json(['message' => 'تم حذف الإعلان بنجاح.']);
    }
}
