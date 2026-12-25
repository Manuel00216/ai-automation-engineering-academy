// The session page: the draft of the finish box, what to say when a save gets
// no answer, and the part of the lesson the learner stopped at. What is kept
// here stays in this browser, under the account's own name (ADR-035).

const read = (key) => {
    try {
        return JSON.parse(localStorage.getItem(key));
    } catch {
        return null;
    }
};

// Removes the key when there is no value. Says false if the browser refuses.
const write = (key, value) => {
    try {
        if (value === null) localStorage.removeItem(key);
        else localStorage.setItem(key, JSON.stringify(value));

        return true;
    } catch {
        return false;
    }
};

// Signing out removes this learner's drafts, and empties their other open pages.
document.addEventListener('submit', (event) => {
    const learner = event.target.dataset?.signOut;

    if (! learner) return;

    try {
        Object.keys(localStorage)
            .filter((key) => key.startsWith(`academy:draft:${learner}:`))
            .forEach((key) => localStorage.removeItem(key));
        localStorage.setItem(`academy:signed-out:${learner}`, String(Date.now()));
    } catch {
        // A browser without storage kept no draft.
    }
});

document.addEventListener('alpine:init', () => {
    window.Alpine.data('finishBox', ({ draftKey, signedOutKey, signInPath }) => ({
        draft: '', // '', 'kept' or 'failed'
        trouble: '', // '', 'offline', 'signed-out' or 'failed'

        init() {
            this.stopWatching = this.$wire.$interceptRequest(({ request, onSend, onFailure, onError, onRedirect }) => {
                onSend(() => {
                    this.trouble = '';
                });

                // The request did not arrive, or no answer came back.
                onFailure(() => {
                    this.trouble = 'offline';
                });

                // Left alone, Livewire offers to reload the page, which would lose the text.
                onError(({ response, preventDefault }) => {
                    preventDefault();
                    this.trouble = [401, 403, 419].includes(response.status) ? 'signed-out' : 'failed';
                });

                // An ended sign-in is answered with the sign-in page, and Livewire would go there.
                onRedirect(({ url, preventDefault }) => {
                    if (new URL(url, window.location.href).pathname !== signInPath) return;

                    preventDefault();
                    request.cancel();
                    this.trouble = 'signed-out';
                });
            });

            this.onStorage = (event) => {
                if (event.key === signedOutKey) window.location.replace('/');
            };
            window.addEventListener('storage', this.onStorage);
        },

        destroy() {
            this.stopWatching?.();
            window.removeEventListener('storage', this.onStorage);
        },

        // Puts a kept draft back in the fields. The server checks every value again on save.
        restore() {
            const kept = read(draftKey);

            if (! kept) return;

            this.$wire.ticked = Array.isArray(kept.ticked) ? kept.ticked : [];
            this.$wire.answer = String(kept.answer ?? '');
            this.$wire.runChoice = String(kept.runChoice ?? '');
            this.$wire.runNote = String(kept.runNote ?? '');
            this.draft = 'kept';
        },

        keep() {
            const { ticked, answer, runChoice, runNote } = this.$wire;
            const empty = ! answer && ! runChoice && ! runNote && ! ticked.length;
            const written = write(draftKey, empty ? null : { ticked: [...ticked], answer, runChoice, runNote });

            this.draft = written ? (empty ? '' : 'kept') : 'failed';
        },

        // The session is completed, so the draft is not needed any more.
        saved(justNow) {
            write(draftKey, null);
            this.trouble = '';

            if (justNow) this.$nextTick(() => this.$refs.savedHeading.focus());
        },

        signIn() {
            this.keep();
            // The server sends a signed-out visitor to sign in, and then back here.
            window.location.reload();
        },
    }));

    window.Alpine.data('stoppingPlace', (placeKey) => ({
        offer: '',

        init() {
            const parts = [...this.$el.querySelectorAll('[data-part]')];
            const kept = read(placeKey);
            let waiting = false;

            // The page opens at the first part, so that is never a place to go back to.
            this.offer = parts.slice(1).some((part) => part.dataset.part === kept) ? kept : '';

            this.onScroll = () => {
                if (waiting) return;

                waiting = true;
                requestAnimationFrame(() => {
                    waiting = false;

                    // At the very end the last part counts, even if it sits low on the screen.
                    const atEnd = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 2;
                    const current = atEnd
                        ? parts.at(-1)
                        : parts.filter((part) => part.getBoundingClientRect().top < window.innerHeight * 0.4).at(-1);

                    if (current && current !== parts[0]) write(placeKey, current.dataset.part);
                });
            };
            window.addEventListener('scroll', this.onScroll, { passive: true });
        },

        destroy() {
            window.removeEventListener('scroll', this.onScroll);
        },

        goBack() {
            const part = this.$root.querySelector(`[data-part="${CSS.escape(this.offer)}"]`);

            this.offer = '';
            part?.scrollIntoView();
            part?.querySelector('h2')?.focus({ preventScroll: true });
        },
    }));
});
