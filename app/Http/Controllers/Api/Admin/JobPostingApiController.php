<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobPosting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JobPostingApiController extends Controller
{
    private const STATUSES = ['open', 'closed'];

    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(self::STATUSES)],
            'company' => ['nullable', 'integer', 'exists:companies,id'],
        ]);

        $search = trim((string) ($validated['search'] ?? ''));
        $status = (string) ($validated['status'] ?? '');
        $companyId = (int) ($validated['company'] ?? 0);

        $jobPostings = JobPosting::query()
            ->select([
                'id',
                'company_id',
                'title',
                'location',
                'employment_type',
                'salary_min',
                'salary_max',
                'description',
                'requirements',
                'status',
                'created_at',
                'updated_at',
            ])
            ->with('company:id,company_name')
            ->withCount('applications')
            ->when($search !== '', function ($query) use ($search): void {
                $keyword = '%'.addcslashes($search, '%_\\').'%';

                $query->where(function ($query) use ($keyword): void {
                    $query->where('title', 'like', $keyword)
                        ->orWhere('location', 'like', $keyword);
                });
            })
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($companyId > 0, fn ($query) => $query->where('company_id', $companyId))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return response()->json(['data' => $jobPostings]);
    }

    public function show(JobPosting $jobPosting): JsonResponse
    {
        $jobPosting->load('company:id,company_name')
            ->loadCount('applications');

        return response()->json([
            'message' => 'Job posting details retrieved successfully.',
            'data' => $jobPosting,
        ]);
    }
}
