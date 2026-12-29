<?php

namespace App\Http\Controllers;

use App\Helpers\JalaliHelper;
use App\Models\ExchangeRate;
use App\Models\Project;
use App\Rules\ValidJalaliDate;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::withFinancialTotals()->orderBy('id', 'desc')->get();

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Project::create($data);

        return redirect()->route('projects.index')->with('success', 'پروژه جدید ثبت شد.');
    }

    public function show(Project $project)
    {
        $project = Project::withFinancialTotals()->findOrFail($project->id);
        $transactions = $project->transactions()->with('worker')->orderBy('date', 'desc')->paginate(20);
        $currentRate = ExchangeRate::latestRate() ?? 70;

        return view('projects.show', compact('project', 'transactions', 'currentRate'));
    }

    public function edit(Project $project)
    {
        return view('projects.create', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $this->validated($request);
        $project->update($data);

        return redirect()->route('projects.index')->with('success', 'اطلاعات پروژه به‌روزرسانی شد.');
    }

    public function destroy(Project $project)
    {
        abort_unless(auth()->user()->isAdmin(), 403, 'فقط مدیر می‌تواند پروژه را حذف کند.');
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'پروژه حذف شد (تراکنش‌های آن حذف نشدند، فقط از پروژه جدا شدند).');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'status' => 'required|in:active,completed,paused',
            'budget' => 'nullable|numeric|min:0',
            'jalali_start' => ['nullable', new ValidJalaliDate],
            'jalali_end' => ['nullable', new ValidJalaliDate],
        ]);

        $data['start_date'] = $data['jalali_start'] ? JalaliHelper::toGregorian($data['jalali_start'])->format('Y-m-d') : null;
        $data['end_date'] = $data['jalali_end'] ? JalaliHelper::toGregorian($data['jalali_end'])->format('Y-m-d') : null;
        unset($data['jalali_start'], $data['jalali_end']);

        return $data;
    }
}
