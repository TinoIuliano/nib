<?php

namespace App\Livewire\Rides;

use App\Models\Ride;
use App\Rules\NoUrl;
use App\Models\RideComment;
use Livewire\Component;

class RideComments extends Component
{
    public Ride $ride;

    public string $body = '';

    public ?int $replyingTo = null;

    public string $replyBody = '';

    public ?int $editing = null;

    public string $editBody = '';

    private function ensureCanPost(): void
    {
        $user = auth()->user();

        abort_unless($user && $user->isApproved() && $user->hasVerifiedEmail(), 403);
    }

    private function comment(int $id): RideComment
    {
        return $this->ride->comments()->findOrFail($id);
    }

    public function addComment(): void
    {
        $this->ensureCanPost();

        $data = $this->validate(['body' => ['required', 'string', 'max:2000', new NoUrl]]);

        $this->ride->comments()->create(['user_id' => auth()->id(), 'body' => $data['body']]);

        $this->reset('body');
    }

    public function startReply(int $id): void
    {
        $this->comment($id);
        $this->replyingTo = $id;
        $this->replyBody = '';
        $this->editing = null;
        $this->resetErrorBag();
    }

    public function addReply(): void
    {
        $this->ensureCanPost();

        $parent = $this->comment((int) $this->replyingTo);
        $data = $this->validate(['replyBody' => ['required', 'string', 'max:2000', new NoUrl]]);

        $this->ride->comments()->create(['user_id' => auth()->id(), 'parent_id' => $parent->id, 'body' => $data['replyBody']]);

        $this->reset('replyingTo', 'replyBody');
    }

    public function startEdit(int $id): void
    {
        $comment = $this->comment($id);
        abort_unless(auth()->user()->canManageComment($comment), 403);

        $this->editing = $id;
        $this->editBody = $comment->body;
        $this->replyingTo = null;
        $this->resetErrorBag();
    }

    public function saveEdit(): void
    {
        $comment = $this->comment((int) $this->editing);
        abort_unless(auth()->user()->canManageComment($comment), 403);

        $data = $this->validate(['editBody' => ['required', 'string', 'max:2000', new NoUrl]]);

        $comment->update(['body' => $data['editBody']]);

        $this->reset('editing', 'editBody');
    }

    public function cancel(): void
    {
        $this->reset('editing', 'editBody', 'replyingTo', 'replyBody');
        $this->resetErrorBag();
    }

    public function deleteComment(int $id): void
    {
        $comment = $this->comment($id);
        abort_unless(auth()->user()->canManageComment($comment), 403);

        $comment->delete();
    }

    public function render()
    {
        $all = $this->ride->comments()->with('author:id,name,nickname')->oldest()->get();
        $byParent = $all->groupBy('parent_id');

        return view('livewire.rides.ride-comments', [
            'roots' => $byParent->get(null, collect()),
            'byParent' => $byParent,
            'total' => $all->count(),
        ]);
    }
}
