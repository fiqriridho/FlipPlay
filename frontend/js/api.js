// Konfigurasi terpusat base URL API backend Laravel.
// Untuk production, ganti nilainya ke domain backend (mis. Railway).
const API_BASE_URL = `${window.location.protocol}//${window.location.hostname}:8000/api`;

function getToken() {
  return localStorage.getItem('token');
}

function getUserRole() {
  return localStorage.getItem('userRole');
}

function getUserName() {
  return localStorage.getItem('userName');
}

function getUserId() {
  return localStorage.getItem('userId');
}

async function ensureUserId() {
  let id = getUserId();
  if (id) return id;
  const me = await apiFetch('/auth/me');
  if (me?.user?.id) {
    id = String(me.user.id);
    localStorage.setItem('userId', id);
    return id;
  }
  return null;
}

function clearAuth() {
  localStorage.removeItem('token');
  localStorage.removeItem('userRole');
  localStorage.removeItem('userName');
  localStorage.removeItem('userId');
}

function handleExpiredSession(message = 'Sesi kamu telah berakhir, silakan login kembali.') {
  clearAuth();
  sessionStorage.setItem('authNotice', message);
  window.location.href = 'login.html';
}

async function apiFetch(endpoint, options = {}) {
  const token = getToken();
  const headers = {
    Accept: 'application/json',
    ...options.headers,
  };

  if (!(options.body instanceof FormData) && options.body) {
    headers['Content-Type'] = 'application/json';
  }

  if (token) {
    headers['Authorization'] = `Bearer ${token}`;
  }

  const response = await fetch(`${API_BASE_URL}${endpoint}`, {
    ...options,
    headers,
  });

  if (response.status === 401) {
    handleExpiredSession();
    const err = new Error('Sesi berakhir, silakan login ulang.');
    err.status = 401;
    throw err;
  }

  if (!response.ok) {
    const errorBody = await response.json().catch(() => null);
    const error = new Error(errorBody?.message || 'Terjadi kesalahan pada server.');
    error.status = response.status;
    error.body = errorBody;
    throw error;
  }

  if (response.status === 204) {
    return null;
  }

  return response.json();
}

function clearFieldErrors(form) {
  form.querySelectorAll('[id^="error-"]').forEach((el) => {
    el.textContent = '';
  });
}

function showFieldErrors(form, errors = {}) {
  Object.entries(errors).forEach(([field, messages]) => {
    const errorEl = form.querySelector(`#error-${field}`);
    if (errorEl) {
      errorEl.textContent = Array.isArray(messages) ? messages[0] : String(messages);
    }
  });
}

function escapeHtml(value) {
  return String(value ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}

async function logout() {
  try {
    await apiFetch('/auth/logout', { method: 'POST' });
  } catch (err) {
    // Tetap bersihkan sesi client meskipun request logout gagal
  } finally {
    clearAuth();
    window.location.href = 'login.html';
  }
}

function renderNavbar() {
  const token = getToken();
  const role = getUserRole();
  const name = getUserName();

  const creatorMenu = document.querySelector('#creator-studio-menu');
  const collectionMenu = document.querySelector('#collection-menu');
  const guestNav = document.querySelector('#nav-guest');
  const userNav = document.querySelector('#nav-user');
  const userLabel = document.querySelector('#nav-user-label');
  const roleBadge = document.querySelector('#nav-role-badge');
  const logoutBtn = document.querySelector('#logout-btn');

  if (collectionMenu) {
    if (token) {
      collectionMenu.classList.remove('hidden');
    } else {
      collectionMenu.classList.add('hidden');
    }
  }

  if (creatorMenu) {
    if (token && role === 'creator') {
      creatorMenu.classList.remove('hidden');
    } else {
      creatorMenu.classList.add('hidden');
    }
  }

  if (guestNav && userNav) {
    if (token) {
      guestNav.classList.add('hidden');
      userNav.classList.remove('hidden');
      if (userLabel) userLabel.textContent = name || 'User';
      if (roleBadge) roleBadge.textContent = role || 'user';
    } else {
      guestNav.classList.remove('hidden');
      userNav.classList.add('hidden');
    }
  }

  if (logoutBtn && !logoutBtn.dataset.bound) {
    logoutBtn.dataset.bound = 'true';
    logoutBtn.addEventListener('click', logout);
  }
}
