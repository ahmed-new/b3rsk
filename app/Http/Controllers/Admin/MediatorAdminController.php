<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ProfileCompletionService;

class MediatorAdminController extends Controller
{
    public function index()
    {
        $service = app(ProfileCompletionService::class);

        $mediators = User::with(['femaleProfiles.profile', 'femaleProfiles.questionnaireAnswers'])
            ->where('role', 'mediator')
            ->get();

        foreach ($mediators as $mediator) {
            $totalCompletion = 0;
            $count = 0;

            foreach ($mediator->femaleProfiles as $profileUser) {
                $completionPercent = $service->percentageForUser($profileUser);
                $profileUser->completion = $completionPercent;
                $totalCompletion += $completionPercent;
                $count++;
            }

            $mediator->average_completion = $count > 0 ? round($totalCompletion / $count, 2) : 0;
        }

        return view('admin.mediators.index', compact('mediators'));
    }

    public function show($id)
    {
        $service = app(ProfileCompletionService::class);

        $mediator = User::with(['femaleProfiles.profile', 'femaleProfiles.questionnaireAnswers'])
            ->where('role', 'mediator')
            ->findOrFail($id);

        foreach ($mediator->femaleProfiles as $profileUser) {
            $profileUser->profile_name = $profileUser->profile->full_name ?? 'بدون اسم';
            $profileUser->completion = $service->percentageForUser($profileUser);
        }

        $mediator->average_completion = $mediator->femaleProfiles->count() > 0
            ? round($mediator->femaleProfiles->avg('completion'), 2)
            : 0;

        return view('admin.mediators.show', compact('mediator'));
    }
}
