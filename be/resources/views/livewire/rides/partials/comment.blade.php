@php
    $me = auth()->user();
    $childReplies = $byParent->get($comment->id, collect());
    $frozen = $comment->created_at->lt(now()->subMinutes(\App\Models\RideComment::EDIT_WINDOW_MINUTES)) || $childReplies->isNotEmpty();
    $canManage = $me->isAdmin() || $me->isModerator() || ($comment->user_id === $me->id && ! $frozen);
@endphp
<li class="ride-comment" id="commento-{{ $comment->id }}">
    <div class="ride-comment-head">
        <strong class="ride-organizer">{{ $comment->author->publicName() }}</strong>
        <span class="text-xs text-stone-600">{{ $comment->created_at->diffForHumans() }}</span>
    </div>

    @if ($editing === $comment->id)
        <form wire:submit="saveEdit" class="space-y-2">
            <label for="edit-{{ $comment->id }}" class="sr-only">{{ __('Modifica il commento') }}</label>
            <textarea id="edit-{{ $comment->id }}" wire:model="editBody" rows="3" class="w-full rounded border border-stone-300 px-3 py-2"></textarea>
            <x-emoji-picker target="edit-{{ $comment->id }}" />
            @error('editBody') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            <div class="flex gap-2">
                <button type="submit" class="button-primary button-success"><x-icona nome="salva" />{{ __('Salva') }}</button>
                <button type="button" wire:click="cancel" class="button-primary"><x-icona nome="annulla" />{{ __('Annulla') }}</button>
            </div>
        </form>
    @else
        <p class="whitespace-pre-line">{{ $comment->body }}</p>
        <div class="ride-comment-actions">
            <button type="button" wire:click="startReply({{ $comment->id }})" class="underline">{{ __('Rispondi') }}</button>
            @if ($canManage)
                <button type="button" wire:click="startEdit({{ $comment->id }})" class="underline">{{ __('Modifica') }}</button>
                <button type="button" wire:click="deleteComment({{ $comment->id }})" wire:confirm="{{ __('Eliminare il commento?') }}" class="underline">{{ __('Elimina') }}</button>
            @endif
        </div>
    @endif

    @if ($replyingTo === $comment->id)
        <form wire:submit="addReply" class="mt-2 space-y-2">
            <label for="reply-{{ $comment->id }}" class="sr-only">{{ __('Scrivi una risposta') }}</label>
            <textarea id="reply-{{ $comment->id }}" wire:model="replyBody" rows="2" class="w-full rounded border border-stone-300 px-3 py-2" placeholder="{{ __('Scrivi una risposta…') }}"></textarea>
            <x-emoji-picker target="reply-{{ $comment->id }}" />
            @error('replyBody') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            <div class="flex gap-2">
                <button type="submit" class="button-primary button-success"><x-icona nome="messaggio" />{{ __('Rispondi') }}</button>
                <button type="button" wire:click="cancel" class="button-primary"><x-icona nome="annulla" />{{ __('Annulla') }}</button>
            </div>
        </form>
    @endif

    @if ($childReplies->isNotEmpty())
        <ul class="ride-comment-replies">
            @foreach ($childReplies as $reply)
                @include('livewire.rides.partials.comment', ['comment' => $reply])
            @endforeach
        </ul>
    @endif
</li>
