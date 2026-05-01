import { writable } from 'svelte/store';

interface User {
  id: number;
  name: string;
  email: string;
}

interface AuthState {
  user: User | null;
  token: string | null;
  isAuthenticated: boolean;
}

const initialToken = localStorage.getItem('auth_token');
const initialUser = localStorage.getItem('auth_user') ? JSON.parse(localStorage.getItem('auth_user')!) : null;

export const auth = writable<AuthState>({
  user: initialUser,
  token: initialToken,
  isAuthenticated: !!initialToken,
});

export const setAuth = (user: User, token: string) => {
  localStorage.setItem('auth_token', token);
  localStorage.setItem('auth_user', JSON.stringify(user));
  auth.set({ user, token, isAuthenticated: true });
};

export const clearAuth = () => {
  localStorage.removeItem('auth_token');
  localStorage.removeItem('auth_user');
  auth.set({ user: null, token: null, isAuthenticated: false });
};
