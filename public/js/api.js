const SINAR_STORAGE_KEYS = {
    token: 'sinar_token',
    user: 'sinar_user',
};

const SinarAuth = {
    getToken() {
        return localStorage.getItem(SINAR_STORAGE_KEYS.token);
    },

    getUser() {
        const raw = localStorage.getItem(SINAR_STORAGE_KEYS.user);
        if (!raw) return null;
        try {
            return JSON.parse(raw);
        } catch {
            return null;
        }
    },

    getRole() {
        const user = this.getUser();
        return user && user.role ? String(user.role).toLowerCase() : null;
    },

    isAdmin() {
        return this.getRole() === 'admin';
    },

    setSession(token, user = null) {
        if (token) {
            localStorage.setItem(SINAR_STORAGE_KEYS.token, token);
        }
        if (user) {
            localStorage.setItem(SINAR_STORAGE_KEYS.user, JSON.stringify(user));
        }
    },

    clearSession() {
        localStorage.removeItem(SINAR_STORAGE_KEYS.token);
        localStorage.removeItem(SINAR_STORAGE_KEYS.user);
    },

    async logout(redirectToLogin = true) {
        const token = this.getToken();
        try {
            if (token) {
                await fetch('/api/logout', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`,
                    },
                });
            }
        } catch {
            // Tetap bersihkan sesi lokal walau request logout jaringan gagal
        } finally {
            this.clearSession();
            if (redirectToLogin) {
                window.location.href = '/login';
            }
        }
    },
};

function sinarNotify(message, type = 'success', title = null) {
    if (typeof window.showSinarToast === 'function') {
        window.showSinarToast(message, type, title);
    } else {
        console[type === 'error' || type === 'warning' ? 'warn' : 'log']('[SINAR]', message);
    }
}

/**
 * Helper request ke endpoint /api/...
 * Mengembalikan objek { ok: boolean, status: number, data: any, errors: object|null, message: string }
 */
async function sinarRequest(endpoint, options = {}) {
    const {
        method = 'GET',
        body = null,
        params = null,
        requireAuth = true,
        redirectOn401 = true,
    } = options;

    let url = endpoint.startsWith('/api') ? endpoint : `/api/${endpoint.replace(/^\/+/, '')}`;

    if (params && typeof params === 'object') {
        const searchParams = new URLSearchParams();
        Object.entries(params).forEach(([key, val]) => {
            if (val !== undefined && val !== null && String(val).trim() !== '') {
                searchParams.append(key, val);
            }
        });
        const qs = searchParams.toString();
        if (qs) {
            url += (url.includes('?') ? '&' : '?') + qs;
        }
    }

    const headers = {
        'Accept': 'application/json',
    };

    const token = SinarAuth.getToken();
    if (requireAuth && token) {
        headers['Authorization'] = `Bearer ${token}`;
    }

    const fetchOptions = {
        method: method.toUpperCase(),
        headers,
    };

    if (body !== null && method.toUpperCase() !== 'GET') {
        if (body instanceof FormData) {
            fetchOptions.body = body;
        } else {
            headers['Content-Type'] = 'application/json';
            fetchOptions.body = JSON.stringify(body);
        }
    }

    try {
        const response = await fetch(url, fetchOptions);
        let payload = null;

        const contentType = response.headers.get('content-type') || '';
        if (contentType.includes('application/json')) {
            payload = await response.json();
        } else {
            const text = await response.text();
            payload = text ? { message: text } : {};
        }

        if (response.status === 401) {
            SinarAuth.clearSession();
            const msg = payload?.message || 'Sesi telah berakhir. Silakan login kembali.';
            sinarNotify(msg, 'warning', 'Autentikasi');
            if (redirectOn401 && window.location.pathname !== '/login') {
                window.location.href = '/login';
            }
            return {
                ok: false,
                status: 401,
                data: payload?.data ?? null,
                errors: null,
                message: msg,
            };
        }

        if (response.status === 403) {
            const msg = payload?.message || 'Akses ditolak untuk peran akun Anda.';
            sinarNotify(msg, 'error', 'Akses Terbatas (403)');
            return {
                ok: false,
                status: 403,
                data: payload?.data ?? null,
                errors: null,
                message: msg,
            };
        }

        if (response.status === 404) {
            const msg = payload?.message || 'Data yang diminta tidak ditemukan.';
            return {
                ok: false,
                status: 404,
                data: payload?.data ?? null,
                errors: null,
                message: msg,
            };
        }

        if (response.status === 422) {
            const msg = payload?.message || 'Periksa kembali isian formulir Anda.';
            return {
                ok: false,
                status: 422,
                data: payload?.data ?? null,
                errors: payload?.errors ?? null,
                message: msg,
            };
        }

        if (!response.ok) {
            const msg = payload?.message || `Terjadi kesalahan server (${response.status}).`;
            sinarNotify(msg, 'error', `Error ${response.status}`);
            return {
                ok: false,
                status: response.status,
                data: payload?.data ?? null,
                errors: payload?.errors ?? null,
                message: msg,
            };
        }

        return {
            ok: true,
            status: response.status,
            data: payload?.data ?? payload,
            errors: null,
            message: payload?.message || 'Berhasil',
        };
    } catch {
        const msg = 'Gagal terhubung ke server. Periksa koneksi Anda.';
        sinarNotify(msg, 'error', 'Kesalahan Jaringan');
        return {
            ok: false,
            status: 0,
            data: null,
            errors: null,
            message: msg,
        };
    }
}

window.SinarAuth = SinarAuth;
window.sinarRequest = sinarRequest;
window.sinarNotify = sinarNotify;