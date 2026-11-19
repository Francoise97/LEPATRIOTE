<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobOffer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JobOfferController extends Controller
{
    public function index()
    {
        return view('admin.jobs.index', [
            'offers' => JobOffer::latest()->paginate(15),
        ]);
    }

    public function create()
    {
        return view('admin.jobs.form', [
            'offer' => new JobOffer,
            'types' => JobOffer::TYPES,
        ]);
    }

    public function store(Request $request)
    {
        JobOffer::create($this->validated($request));

        return redirect()->route('admin.jobs.index')->with('success', 'Offre publiée.');
    }

    public function edit(JobOffer $job)
    {
        return view('admin.jobs.form', [
            'offer' => $job,
            'types' => JobOffer::TYPES,
        ]);
    }

    public function update(Request $request, JobOffer $job)
    {
        $job->update($this->validated($request));

        return redirect()->route('admin.jobs.index')->with('success', 'Offre mise à jour.');
    }

    public function destroy(JobOffer $job)
    {
        $job->delete();

        return redirect()->route('admin.jobs.index')->with('success', 'Offre supprimée.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'company' => ['required', 'string', 'max:160'],
            'location' => ['nullable', 'string', 'max:120'],
            'job_type' => ['required', Rule::in(array_keys(JobOffer::TYPES))],
            'description' => ['required', 'string', 'max:20000'],
            'contact_email' => ['nullable', 'email', 'max:160'],
            'contact_url' => ['nullable', 'url', 'max:2048'],
            'deadline' => ['nullable', 'date', 'after_or_equal:today'],
            'is_active' => ['nullable', 'boolean'],
        ]) + ['is_active' => $request->boolean('is_active')];
    }
}
