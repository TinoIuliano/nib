@props(['target'])
<div x-data="emojiPicker('{{ $target }}')" class="emoji-picker">
    <button type="button" x-on:click="open = ! open" x-bind:aria-expanded="open" class="emoji-picker-toggle">😊 {{ __('Emoji') }}</button>
    <div x-show="open" x-cloak class="emoji-picker-list" role="group" aria-label="{{ __('Scegli un\'emoji') }}">
        <template x-for="emoji in emojis" :key="emoji">
            <button type="button" x-on:click="add(emoji)" x-text="emoji" class="emoji-picker-item"></button>
        </template>
    </div>
</div>
