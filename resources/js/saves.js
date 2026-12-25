// What to say when a save gets no answer: the sign-in ended, the internet
// dropped, or the server failed (AC-F3). The finish box of a session and the
// forms for the study plan and the name use it.

// Watches one Livewire component. "tell" gets '' when a request starts, then
// 'offline', 'signed-out' or 'failed' if it goes wrong. Returns a stop function.
export const watchSaves = (wire, signInPath, tell) =>
    wire.$interceptRequest(({ request, onSend, onFailure, onError, onRedirect }) => {
        onSend(() => tell(''));

        // The request did not arrive, or no answer came back.
        onFailure(() => tell('offline'));

        // Left alone, Livewire offers to reload the page, which would lose the text.
        onError(({ response, preventDefault }) => {
            preventDefault();
            tell([401, 403, 419].includes(response.status) ? 'signed-out' : 'failed');
        });

        // An ended sign-in is answered with the sign-in page, and Livewire would go there.
        onRedirect(({ url, preventDefault }) => {
            if (new URL(url, window.location.href).pathname !== signInPath) return;

            preventDefault();
            request.cancel();
            tell('signed-out');
        });
    });

document.addEventListener('alpine:init', () => {
    // The message under a form (resources/views/components/save-trouble.blade.php).
    window.Alpine.data('saveTrouble', (signInPath) => ({
        trouble: '',

        init() {
            this.stopWatching = watchSaves(this.$wire, signInPath, (trouble) => {
                this.trouble = trouble;
            });
        },

        destroy() {
            this.stopWatching?.();
        },
    }));
});
