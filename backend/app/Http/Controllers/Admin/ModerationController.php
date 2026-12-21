<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\TransactionalMail;
use App\Models\ActivityLog;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\JobOffer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ModerationController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->string('type')->toString();
        $type = in_array($type, ['comments', 'offers', 'messages'], true) ? $type : 'all';
        
        $messageFilter = $request->string('message_filter')->toString();
        $messageFilter = in_array($messageFilter, ['unread', 'all'], true) ? $messageFilter : 'unread';

        return view('admin.moderation.index', [
            'type' => $type,
            'messageFilter' => $messageFilter,
            'pendingComments' => in_array($type, ['all', 'comments'], true)
                ? Comment::with('article')->where('status', 'pending')->latest()->take(50)->get()
                : collect(),
            'pendingOffers' => in_array($type, ['all', 'offers'], true)
                ? JobOffer::where('status', 'pending')->latest()->take(50)->get()
                : collect(),
            'unreadMessages' => in_array($type, ['all', 'messages'], true)
                ? ContactMessage::when($messageFilter === 'unread', fn($q) => $q->where('is_read', false))
                    ->latest()
                    ->take(50)
                    ->get()
                : collect(),
        ]);
    }

    public function approveComment(Comment $comment)
    {
        $comment->update(['status' => 'approved']);
        ActivityLog::record('moderation.comment.approve', 'Commentaire approuvé : '.$comment->author_name);

        return back()->with('success', 'Commentaire approuvé.');
    }

    public function bulkComments(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:200'],
            'ids.*' => ['integer', 'exists:comments,id'],
            'action' => ['required', 'in:approve,reject'],
        ]);

        $status = $data['action'] === 'approve' ? 'approved' : 'rejected';
        $count = Comment::whereIn('id', $data['ids'])->where('status', 'pending')->update(['status' => $status]);

        ActivityLog::record('moderation.comment.bulk', ucfirst($status).' en masse : '.$count.' commentaire(s)');

        return back()->with('success', $count.' commentaire(s) traités.');
    }

    public function bulkOffers(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:200'],
            'ids.*' => ['integer', 'exists:job_offers,id'],
            'action' => ['required', 'in:publish'],
        ]);

        $offers = JobOffer::whereIn('id', $data['ids'])->where('status', 'pending')->get();
        $offers->each->update(['status' => 'published', 'is_active' => true]);

        ActivityLog::record('moderation.offer.bulk', 'Publication en masse : '.$offers->count().' offre(s)');

        return back()->with('success', $offers->count().' offre(s) publiée(s).');
    }

    public function replyComment(Request $request, Comment $comment)
    {
        $data = $request->validate([
            'content' => ['required', 'string', 'min:2', 'max:2000'],
        ]);

        if (! $comment->article) {
            return back()->with('error', 'Article associé introuvable.');
        }

        if ($comment->status !== 'approved') {
            $comment->update(['status' => 'approved']);
        }

        $comment->article->comments()->create([
            'parent_id' => $comment->id,
            'user_id' => $request->user()->id,
            'author_name' => $request->user()->name,
            'author_email' => $request->user()->email,
            'content' => $data['content'],
            'status' => 'approved',
        ]);

        return back()->with('success', 'Réponse de la rédaction publiée.');
    }

    public function rejectComment(Comment $comment)
    {
        $comment->update(['status' => 'rejected']);
        ActivityLog::record('moderation.comment.reject', 'Commentaire refusé : '.$comment->author_name);

        return back()->with('success', 'Commentaire refusé.');
    }

    public function markMessageRead(ContactMessage $message)
    {
        $message->update(['is_read' => true]);

        return back()->with('success', 'Message marqué comme lu.');
    }

    public function markMessageUnread(ContactMessage $message)
    {
        $message->update(['is_read' => false]);

        return back()->with('success', 'Message marqué comme non lu.');
    }

    public function destroyMessage(ContactMessage $message)
    {
        $message->delete();

        return back()->with('success', 'Message supprimé.');
    }

    public function messageOffer(Request $request, JobOffer $job)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:5000'],
        ]);

        Mail::to($job->contact_email)->send(new TransactionalMail(
            heading: 'Message de la rédaction — '.$job->title,
            lines: [
                'Bonjour,',
                'Concernant votre offre « '.$job->title.' » ('.$job->company.') publiée sur '.config('site.name').', voici un message de la rédaction :',
                '',
                $data['message'],
                '',
                '— La rédaction de '.config('site.name'),
            ],
            actionUrl: route('jobs.show', $job->slug),
            actionText: 'Voir l’offre',
        ));

        return back()->with('success', 'Message envoyé au recruteur ('.$job->contact_email.').');
    }
}
