import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static values = {
        url: String,
    };

    static targets = ['icon'];

    #mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');

    connect() {
        this.#updateIcon();
        this.#mediaQuery.addEventListener('change', this.#handleSystemChange);
    }

    disconnect() {
        this.#mediaQuery.removeEventListener('change', this.#handleSystemChange);
    }

    async toggle() {
        const previous = document.documentElement.dataset.theme ?? null;
        const next = this.#effectiveTheme() === 'dark' ? 'light' : 'dark';

        this.#applyTheme(next);

        try {
            const response = await fetch(this.urlValue, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ theme: next }),
            });

            if (!response.ok) {
                this.#applyTheme(previous);
            }
        } catch {
            this.#applyTheme(previous);
        }
    }

    #handleSystemChange = () => {
        if (!document.documentElement.dataset.theme) {
            this.#updateIcon();
        }
    };

    #effectiveTheme() {
        const explicit = document.documentElement.dataset.theme;
        if (explicit === 'light' || explicit === 'dark') {
            return explicit;
        }

        return this.#mediaQuery.matches ? 'dark' : 'light';
    }

    #applyTheme(theme) {
        if (theme === 'light' || theme === 'dark') {
            document.documentElement.dataset.theme = theme;
        } else {
            delete document.documentElement.dataset.theme;
        }

        this.#updateIcon();
    }

    #updateIcon() {
        if (!this.hasIconTarget) {
            return;
        }

        this.iconTarget.textContent = this.#effectiveTheme() === 'dark' ? 'light_mode' : 'dark_mode';
    }
}
