<script lang="ts">
  import { auth } from '../auth';
  import { createEventDispatcher } from 'svelte';

  const dispatch = createEventDispatcher();

  function logout() {
    dispatch('logout');
  }
</script>

<header class="main-header">
  <div class="brand">
    <div class="logo-icon">✅</div>
    <div class="brand-text">
      <h1>FocusFlow</h1>
      <p>Stay organized, stay productivity</p>
    </div>
  </div>
  <div class="user-profile">
    <div class="user-meta">
      <span class="welcome">Welcome back,</span>
      <span class="username">{$auth.user?.name}</span>
    </div>
    <button class="logout-pill" on:click={logout} title="Logout">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
    </button>
  </div>
</header>

<style>
  .main-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 40px;
    background: white;
    padding: 16px 32px;
    border-radius: 24px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
  }

  .brand {
    display: flex;
    align-items: center;
    gap: 16px;
  }

  .logo-icon {
    font-size: 32px;
    background: #eff6ff;
    width: 48px;
    height: 48px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 12px;
  }

  .brand h1 {
    margin: 0;
    font-size: 20px;
    font-weight: 800;
    color: #0f172a;
  }

  .brand p {
    margin: 0;
    font-size: 13px;
    color: #64748b;
  }

  .user-profile {
    display: flex;
    align-items: center;
    gap: 20px;
  }

  .user-meta {
    display: flex;
    flex-direction: column;
    text-align: right;
  }

  .welcome {
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #94a3b8;
  }

  .username {
    font-weight: 700;
    font-size: 15px;
    color: #1e293b;
  }

  .logout-pill {
    background: #f1f5f9;
    border: none;
    padding: 10px;
    border-radius: 12px;
    color: #64748b;
    cursor: pointer;
    transition: all 0.2s;
  }

  .logout-pill:hover {
    background: #fee2e2;
    color: #ef4444;
  }
</style>
