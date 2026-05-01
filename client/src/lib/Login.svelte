<script lang="ts">
  import { setAuth } from '../lib/auth';
  import { createEventDispatcher } from 'svelte';
  import { fade, fly } from 'svelte/transition';
  import { toasts } from '../lib/toastStore';

  const dispatch = createEventDispatcher();
  let email = '';
  let password = '';
  let error = '';
  let loading = false;

  const handleLogin = async () => {
    loading = true;
    error = '';
    try {
      const response = await fetch('http://127.0.0.1:8000/api/login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email, password })
      });

      const data = await response.json();

      if (response.ok) {
        setAuth(data.user, data.access_token);
        toasts.add(`Welcome back, ${data.user.name}!`, 'success');
        dispatch('success');
      } else {
        error = data.message || 'Login failed';
        toasts.add(error, 'error');
      }
    } catch (e) {
      error = 'Could not connect to server';
      toasts.add(error, 'error');
    } finally {
      loading = false;
    }
  };
</script>

<div class="auth-card" in:fly={{ y: 50, duration: 800 }}>
  <div class="icon-header">
    <div class="icon-circle">
      <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path>
      </svg>
    </div>
  </div>

  <h2>Welcome Back</h2>
  <p>Sign in to manage your tasks</p>

  {#if error}
    <div class="error" in:fade>{error}</div>
  {/if}

  <form on:submit|preventDefault={handleLogin}>
    <div class="form-group">
      <label for="email">Email Address</label>
      <div class="input-wrapper">
        <div class="icon">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
            <polyline points="22,6 12,13 2,6"></polyline>
          </svg>
        </div>
        <input type="email" id="email" bind:value={email} required placeholder="you@example.com" />
      </div>
    </div>

    <div class="form-group">
      <label for="password">Password</label>
      <div class="input-wrapper">
        <div class="icon">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
          </svg>
        </div>
        <input type="password" id="password" bind:value={password} required placeholder="••••••••" />
      </div>
    </div>

    <button type="submit" disabled={loading} class="btn-primary">
      <span>{loading ? 'Signing in...' : 'Sign In'}</span>
      {#if !loading}
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="margin-left: 8px;">
          <line x1="5" y1="12" x2="19" y2="12"></line>
          <polyline points="12 5 19 12 12 19"></polyline>
        </svg>
      {/if}
    </button>
  </form>

  <div class="footer">
    Don't have an account? <button class="link" on:click={() => dispatch('toggle')}>Sign up</button>
  </div>
</div>

<style>
  .auth-card {
    background: white;
    padding: 48px;
    border-radius: 32px;
    box-shadow: 0 40px 100px rgba(0, 0, 0, 0.15);
    width: 100%;
    max-width: 440px;
    text-align: center;
    position: relative;
  }

  .icon-header {
    display: flex;
    justify-content: center;
    margin-bottom: 24px;
  }

  .icon-circle {
    width: 64px;
    height: 64px;
    background: #3b82f6;
    border-radius: 20px;
    display: flex;
    justify-content: center;
    align-items: center;
    box-shadow: 0 10px 25px rgba(59, 130, 246, 0.2);
  }

  h2 { margin: 0 0 12px 0; color: #0f172a; font-size: 32px; font-weight: 800; letter-spacing: -0.03em; }
  p { margin: 0 0 40px 0; color: #64748b; font-size: 16px; font-weight: 500; }

  .form-group { text-align: left; margin-bottom: 24px; }
  label { display: block; font-size: 13px; font-weight: 700; margin-bottom: 10px; color: #475569; }
  
  .input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
  }

  .input-wrapper .icon {
    position: absolute;
    left: 16px;
    color: #94a3b8;
    pointer-events: none;
    display: flex;
  }

  input {
    width: 100%;
    padding: 14px 16px 14px 48px;
    border-radius: 14px;
    border: 1px solid #e2e8f0;
    box-sizing: border-box;
    font-size: 15px;
    transition: all 0.2s;
    background: #f8fafc;
    color: #0f172a;
    font-family: inherit;
  }
  
  input::placeholder {
    color: #94a3b8;
  }
  
  input:focus {
    outline: none;
    border-color: #3b82f6;
    background: white;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
  }

  .btn-primary {
    width: 100%;
    background: #3b82f6;
    color: white;
    border: none;
    padding: 16px;
    border-radius: 16px;
    font-size: 16px;
    font-weight: 800;
    cursor: pointer;
    margin-top: 16px;
    transition: all 0.2s;
    display: flex;
    justify-content: center;
    align-items: center;
    box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.3);
  }
  
  .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 25px -3px rgba(59, 130, 246, 0.4);
  }

  .btn-primary:active {
    transform: translateY(0);
  }

  .btn-primary:disabled {
    background: #cbd5e1;
    box-shadow: none;
    cursor: not-allowed;
  }

  .error {
    background: #fef2f2;
    color: #dc2626;
    padding: 14px;
    border-radius: 14px;
    margin-bottom: 24px;
    font-size: 14px;
    font-weight: 600;
    border: 1px solid #fee2e2;
  }

  .footer { margin-top: 32px; font-size: 15px; color: #64748b; font-weight: 500; }
  .link { background: none; border: none; color: #3b82f6; font-weight: 800; cursor: pointer; padding: 0; margin-left: 4px; }
  .link:hover { text-decoration: underline; }
</style>
