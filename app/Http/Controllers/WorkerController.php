<?php

namespace App\Http\Controllers;

use App\Models\Worker;
use Illuminate\Http\Request;

class WorkerController extends Controller
{
    public function index()
    {
        $workers = Worker::orderBy('id', 'desc')->paginate(15);
        return view('workers.index', compact('workers'));
    }

    public function create()
    {
        return view('workers.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Worker::create($data);

        return redirect()->route('workers.index')->with('success', 'کارگر جدید با موفقیت ثبت شد.');
    }

    public function edit(Worker $worker)
    {
        return view('workers.create', compact('worker'));
    }

    public function update(Request $request, Worker $worker)
    {
        $data = $this->validated($request);
        $data['is_active'] = $request->has('is_active');

        $worker->update($data);

        return redirect()->route('workers.index')->with('success', 'اطلاعات کارگر به‌روزرسانی شد (قابل تغییر در هر زمان).');
    }

    public function destroy(Worker $worker)
    {
        abort_unless(auth()->user()->isAdmin(), 403, 'فقط مدیر می‌تواند کارگر را حذف کند.');
        $worker->delete();
        return redirect()->route('workers.index')->with('success', 'کارگر حذف شد.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'full_name'      => 'required|string|max:255',
            'father_name'    => 'nullable|string|max:255',
            'nickname'       => 'nullable|string|max:255',
            'salary_type'    => 'required|in:fixed,daily',
            'monthly_salary' => 'nullable|numeric|min:0',
            'daily_wage'     => 'nullable|numeric|min:0',
            'phone'          => 'nullable|string|max:50',
        ]);
    }
}
