// Alpine comes with Livewire. This file adds the start page's demo, from
// saves.js what to say after a save that got no answer, and from session.js
// what the session page keeps in the browser.

import './saves';
import './session';

document.addEventListener('alpine:init', () => {
    window.Alpine.data('workflowDemo', () => ({
        rows: [
            { name: 'Desk lamp', sku: 'DEMO-01', price: 450 },
            { name: 'Paper clips', sku: '', price: 35 },
            { name: 'Chair mat', sku: 'DEMO-03', price: -20 },
        ],
        row: 0,
        ran: false,
        runs: 0,
        approved: false,

        looks: {
            idle: 'border-[#d5d2f5] bg-white',
            good: 'border-green-400 bg-green-50',
            warn: 'border-amber-500 bg-amber-50',
            skip: 'border-gray-300 bg-gray-100',
        },

        detail(item) {
            return `SKU ${item.sku || '(empty)'} · price ${item.price}`;
        },

        // The same two rules the first module teaches: a SKU, and a price above 0.
        get problem() {
            const { sku, price } = this.rows[this.row];

            if (! sku) return 'the SKU is empty';

            return price <= 0 ? 'the price must be above 0' : '';
        },

        get passed() {
            return this.ran && ! this.problem;
        },

        get stopped() {
            return this.ran && this.problem !== '';
        },

        get waiting() {
            return this.passed && ! this.approved;
        },

        get steps() {
            const item = this.rows[this.row];
            const look = (ok, otherwise) => (! this.ran ? 'idle' : this.problem ? otherwise : ok);

            return [
                {
                    title: 'New row arrives',
                    look: this.ran ? 'good' : 'idle',
                    text: `${item.name} · ${this.detail(item)}`,
                },
                {
                    title: 'Rules check it',
                    look: look('good', 'warn'),
                    text: ! this.ran
                        ? 'Is the SKU filled in? Is the price above 0?'
                        : this.problem ? `Needs a fix: ${this.problem}.` : 'Passed. Both rules are true.',
                },
                {
                    title: 'AI writes a product draft',
                    look: look('good', 'skip'),
                    text: this.stopped
                        ? 'Skipped. Fix the row first.'
                        : this.passed ? `"${item.name}. Ready for your shop." (sample text)` : 'Only for rows that pass.',
                },
                {
                    title: 'You approve',
                    look: look(this.approved ? 'good' : 'warn', 'skip'),
                    text: this.stopped
                        ? 'Nothing to approve.'
                        : this.passed ? (this.approved ? 'Approved by you.' : 'Waiting for you.') : 'A person has the last word.',
                },
            ];
        },

        get result() {
            if (! this.ran) return 'Pick a row, then press Run workflow.';
            if (this.problem) return 'Stopped by a rule. The AI step did not run.';

            return this.approved ? 'Done. A person approved the draft.' : 'The row passed. Now it waits for your approval.';
        },

        pick(index) {
            this.row = index;
            this.reset();
        },

        run() {
            this.ran = true;
            this.approved = false;
            this.runs += 1;
        },

        approve() {
            this.approved = true;
        },

        reset() {
            this.ran = false;
            this.approved = false;
        },
    }));
});
