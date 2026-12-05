const EMOJIS = ['😀', '😂', '😍', '😎', '🤩', '😅', '😢', '😡', '👍', '👏', '🙌', '🙏', '💪', '🔥', '❤️', '🎉', '🚴', '🚲', '🏁', '🌞', '🌊', '🌋', '🍕', '☕'];

window.emojiPicker = (targetId) => ({
    open: false,
    emojis: EMOJIS,
    add(emoji) {
        const field = document.getElementById(targetId);
        if (!field) {
            return;
        }

        const start = field.selectionStart ?? field.value.length;
        const end = field.selectionEnd ?? field.value.length;

        field.value = field.value.slice(0, start) + emoji + field.value.slice(end);
        field.selectionStart = field.selectionEnd = start + emoji.length;
        field.dispatchEvent(new Event('input', { bubbles: true }));
        field.focus();
    },
});
