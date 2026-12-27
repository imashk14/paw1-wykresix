import { Controller } from '@hotwired/stimulus';

export default class Cookie extends Controller {
    static values = {
        url: String,
        cookieName: { type: String, default: 'wx_cookie_consent' },
    };

    accept() {
        this.#saveConsent('accepted');
    }

    reject() {
        this.#saveConsent('rejected');
    }

    async #saveConsent(value) {
        this.element.hidden = true;

        await fetch(this.urlValue, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ consent: value }),
        });

    }
}
