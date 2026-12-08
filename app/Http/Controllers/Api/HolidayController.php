<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\HolidayResource;
use App\Models\Holiday;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class HolidayController extends Controller
{
    // قائمة العطلات الرسمية — للعرض في فورم الإجازة وفي لوحة الإدارة
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Holiday::query()
            ->when($request->filled('year'), fn ($q) => $q->whereYear('date', $request->integer('year')))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('date', '>=', $request->from))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('date', '<=', $request->to));

        return HolidayResource::collection(
            $query->orderBy('date')->paginate($request->integer('per_page', 50))
        );
    }
}
