<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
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

    public function export()
    {
        $offers = JobOffer::latest()->get();

        return response()->streamDownload(function () use ($offers) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($out, ['Titre', 'Entreprise', 'Lieu', 'Type', 'Contrat', 'Email contact', 'Date limite', 'Statut', 'Vues', 'Créée le'], ';');
            foreach ($offers as $offer) {
                fputcsv($out, [
                    $offer->title,
                    $offer->company,
                    $offer->location,
                    $offer->typeLabel(),
                    $offer->contract_type,
                    $offer->contact_email,
                    $offer->deadline?->format('Y-m-d'),
                    $offer->status,
                    $offer->views_count,
                    $offer->created_at->format('Y-m-d H:i'),
                ], ';');
            }
            fclose($out);
        }, 'offres-emploi-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function create()
    {
        return view('admin.jobs.form', [
            'offer' => new JobOffer,
            'types' => JobOffer::TYPES,
            'statuses' => JobOffer::STATUSES,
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
            'statuses' => JobOffer::STATUSES,
        ]);
    }

    public function update(Request $request, JobOffer $job)
    {
        $job->update($this->validated($request));

        return redirect()->route('admin.jobs.index')->with('success', 'Offre mise à jour.');
    }

    public function publish(JobOffer $job)
    {
        $job->update(['status' => 'published', 'is_active' => true]);
        ActivityLog::record('job.publish', 'Offre publiée : '.$job->title);

        return back()->with('success', 'Offre publiée.');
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
            'contract_type' => ['nullable', 'string', 'max:60'],
            'description' => ['required', 'string', 'max:20000'],
            'contact_email' => ['nullable', 'email', 'max:160'],
            'contact_url' => ['nullable', 'url', 'max:2048'],
            'deadline' => ['nullable', 'date', 'after_or_equal:today'],
            'is_active' => ['nullable', 'boolean'],
            'status' => ['nullable', Rule::in(array_keys(JobOffer::STATUSES))],
        ]) + [
            'is_active' => $request->boolean('is_active'),
            'status' => $request->input('status', 'published'),
        ];
    }
}
