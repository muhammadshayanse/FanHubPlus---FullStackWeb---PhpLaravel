const buttons = document.querySelectorAll('[data-firebase-google-login]');
if (buttons.length) {
    const firebaseConfig = {
        apiKey: import.meta.env.VITE_FIREBASE_API_KEY,
        authDomain: import.meta.env.VITE_FIREBASE_AUTH_DOMAIN,
        projectId: import.meta.env.VITE_FIREBASE_PROJECT_ID,
        storageBucket: import.meta.env.VITE_FIREBASE_STORAGE_BUCKET,
        messagingSenderId: import.meta.env.VITE_FIREBASE_MESSAGING_SENDER_ID,
        appId: import.meta.env.VITE_FIREBASE_APP_ID,
    };
    const status = document.querySelector('[data-firebase-auth-status]');

    if (!firebaseConfig.apiKey || !firebaseConfig.projectId || !firebaseConfig.appId) {
        buttons.forEach((button) => { button.disabled = true; });
        if (status) {
            status.textContent = 'Google sign-in is not configured yet.';
            status.hidden = false;
        }
    } else {
        const appName = 'FanHubPlusGoogleAuth';
        let auth;
        let provider;
        let firebaseAuthSdk;

        buttons.forEach((button) => {
            button.addEventListener('click', async () => {
                const label = button.querySelector('[data-google-auth-label]');
                const originalLabel = label?.textContent ?? '';
                if (label) label.textContent = 'Connecting...';
                button.disabled = true;
                button.setAttribute('aria-busy', 'true');
                if (status) {
                    status.hidden = true;
                    status.textContent = '';
                }

                try {
                    if (!auth) {
                        const [firebaseAppSdk, loadedAuthSdk] = await Promise.all([
                            import('@firebase/app'),
                            import('@firebase/auth'),
                        ]);
                        firebaseAuthSdk = loadedAuthSdk;
                        const app = firebaseAppSdk.getApps().find((item) => item.name === appName)
                            ?? firebaseAppSdk.initializeApp(firebaseConfig, appName);
                        auth = firebaseAuthSdk.getAuth(app);
                        provider = new firebaseAuthSdk.GoogleAuthProvider();
                        provider.setCustomParameters({ prompt: 'select_account' });
                    }

                    let popupWasBlurred = false;
                    let popupCancelTimer;
                    let cancelPopup;
                    const popupCancelled = new Promise((_, reject) => { cancelPopup = reject; });
                    const onPopupBlur = () => { popupWasBlurred = true; };
                    const onPopupFocus = () => {
                        if (!popupWasBlurred) return;
                        popupCancelTimer = window.setTimeout(() => {
                            const error = new Error('Google sign-in was closed before finishing.');
                            error.code = 'auth/popup-closed-by-user';
                            cancelPopup(error);
                        }, 500);
                    };

                    window.addEventListener('blur', onPopupBlur, { once: true });
                    window.addEventListener('focus', onPopupFocus);
                    let credential;
                    try {
                        credential = await Promise.race([
                            firebaseAuthSdk.signInWithPopup(auth, provider),
                            popupCancelled,
                        ]);
                    } finally {
                        window.removeEventListener('blur', onPopupBlur);
                        window.removeEventListener('focus', onPopupFocus);
                        window.clearTimeout(popupCancelTimer);
                    }
                    const idToken = await credential.user.getIdToken();
                    const response = await fetch(button.dataset.firebaseGoogleLogin, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: JSON.stringify({ id_token: idToken }),
                    });

                    if (response.redirected) {
                        window.location.assign(response.url);
                        return;
                    }

                    if (!response.ok) {
                        const result = await response.json().catch(() => ({}));
                        throw new Error(result.message || result.errors?.id_token?.[0] || 'Google sign-in failed. Please try again.');
                    }

                    window.location.assign(response.url);
                } catch (error) {
                    const message = error.code === 'auth/unauthorized-domain'
                        ? 'This website domain is not authorized in Firebase Authentication.'
                        : error.code === 'auth/popup-closed-by-user'
                            ? 'The Google sign-in window was closed before finishing.'
                            : error.message || 'Google sign-in failed. Please try again.';

                    if (status) {
                        status.textContent = message;
                        status.hidden = false;
                    }
                    button.disabled = false;
                } finally {
                    if (label) label.textContent = originalLabel;
                    button.removeAttribute('aria-busy');
                    if (auth && firebaseAuthSdk) await firebaseAuthSdk.signOut(auth).catch(() => {});
                }
            });
        });
    }
}
