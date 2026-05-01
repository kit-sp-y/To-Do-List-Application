<script lang="ts">
  import { fade, slide } from 'svelte/transition';
  import { createEventDispatcher } from 'svelte';

  export let activeTab: string;
  export let counts: { all: number, active: number, completed: number };
  export let categories: any[];
  export let filterCategoryId: number | null;
  export let isAddingCategory: boolean;
  export let newCategoryName: string;

  export let showDashboard: boolean;

  const dispatch = createEventDispatcher();

  function toggleDashboard() {
    dispatch('toggleDashboard');
  }

  function selectTab(tab: string) {
    dispatch('selectTab', tab);
  }
</script>

<aside class="sidebar">
  <div class="sidebar-header">
    <div class="logo-circle">✅</div>
    <div class="brand-info">
      <span class="brand-name">FocusFlow</span>
      <span class="brand-tagline">Achieve more.</span>
    </div>
  </div>

  <div class="sidebar-nav">
    <section class="nav-group">
      <h3 class="nav-title">General</h3>
      <div class="nav-items">
        <button class="nav-link {!showDashboard ? 'active' : ''}" on:click={() => dispatch('setShowDashboard', false)}>
          <span class="icon">📋</span> My Tasks
        </button>
        <button class="nav-link {showDashboard ? 'active' : ''}" on:click={() => dispatch('setShowDashboard', true)}>
          <span class="icon">📊</span> Dashboard
        </button>
      </div>
    </section>

    <section class="nav-group">
      <h3 class="nav-title">Smart Filters</h3>
      <div class="nav-items">
        <button class="nav-link {activeTab === 'all' && !showDashboard ? 'active' : ''}" on:click={() => { dispatch('setShowDashboard', false); selectTab('all'); }}>
          <span class="icon">📁</span> All Tasks <span class="count">{counts.all}</span>
        </button>
        <button class="nav-link {activeTab === 'todo' && !showDashboard ? 'active' : ''}" on:click={() => { dispatch('setShowDashboard', false); selectTab('todo'); }}>
          <span class="icon">📝</span> To Do <span class="count">{counts.todo}</span>
        </button>
        <button class="nav-link {activeTab === 'in_progress' && !showDashboard ? 'active' : ''}" on:click={() => { dispatch('setShowDashboard', false); selectTab('in_progress'); }}>
          <span class="icon">⚡</span> In Progress <span class="count">{counts.in_progress}</span>
        </button>
        <button class="nav-link {activeTab === 'complete' && !showDashboard ? 'active' : ''}" on:click={() => { dispatch('setShowDashboard', false); selectTab('complete'); }}>
          <span class="icon">✅</span> Complete <span class="count">{counts.complete}</span>
        </button>
      </div>
    </section>

    <section class="nav-group">
      <div class="group-header">
        <h3 class="nav-title">Categories</h3>
        <button class="add-cat-btn" on:click={() => dispatch('startAddingCategory')}>+</button>
      </div>
      
      <div class="cat-list">
        <button 
          class="cat-link {filterCategoryId === null ? 'active' : ''}" 
          on:click={() => dispatch('selectCategory', null)}
        >
          <span class="cat-dot" style="background: #cbd5e1"></span> All
        </button>
        {#each categories as category (category.id)}
          <button 
            class="cat-link {filterCategoryId === category.id ? 'active' : ''}" 
            on:click={() => dispatch('selectCategory', category.id)}
            in:fade
          >
            <span class="cat-dot" style="background: {category.color}"></span>
            {category.name}
          </button>
        {/each}

        {#if isAddingCategory}
          <div class="cat-input-box" in:slide>
            <input 
              type="text" 
              placeholder="Name..." 
              bind:value={newCategoryName}
              on:keydown={(e) => e.key === 'Enter' && dispatch('addCategory')}
              on:blur={() => dispatch('addCategory')}
              autoFocus
            />
          </div>
        {/if}
      </div>
    </section>
  </div>
</aside>

<style>
  .sidebar {
    width: 280px;
    height: 100vh;
    background: white;
    border-right: 1px solid #e2e8f0;
    display: flex;
    flex-direction: column;
    z-index: 20;
  }

  .sidebar-header {
    padding: 32px;
    display: flex;
    align-items: center;
    gap: 16px;
  }

  .logo-circle {
    width: 44px;
    height: 44px;
    background: #eff6ff;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.1);
  }

  .brand-info {
    display: flex;
    flex-direction: column;
  }

  .brand-name {
    font-size: 18px;
    font-weight: 900;
    color: #0f172a;
    letter-spacing: -0.02em;
  }

  .brand-tagline {
    font-size: 11px;
    font-weight: 600;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 0.05em;
  }

  .sidebar-nav {
    flex: 1;
    overflow-y: auto;
    padding: 0 20px 32px;
    display: flex;
    flex-direction: column;
    gap: 32px;
  }

  .nav-title {
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    color: #94a3b8;
    letter-spacing: 0.1em;
    margin: 0 0 16px 12px;
  }

  .group-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-right: 12px;
  }

  .add-cat-btn {
    background: #f1f5f9;
    border: none;
    width: 20px;
    height: 20px;
    border-radius: 4px;
    color: #64748b;
    font-size: 14px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 16px;
  }

  .nav-items {
    display: flex;
    flex-direction: column;
    gap: 4px;
  }

  .nav-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    background: transparent;
    border: none;
    border-radius: 12px;
    color: #64748b;
    font-weight: 700;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.2s;
    text-align: left;
    width: 100%;
  }

  .nav-link .icon {
    font-size: 18px;
  }

  .nav-link .count {
    margin-left: auto;
    font-size: 11px;
    background: #f1f5f9;
    padding: 2px 8px;
    border-radius: 6px;
    color: #64748b;
  }

  .nav-link:hover {
    background: #f8fafc;
    color: #0f172a;
  }

  .nav-link.active {
    background: #3b82f6;
    color: white;
    box-shadow: 0 8px 16px -4px rgba(59, 130, 246, 0.25);
  }

  .nav-link.active .count {
    background: rgba(255, 255, 255, 0.2);
    color: white;
  }

  .cat-list {
    display: flex;
    flex-direction: column;
    gap: 2px;
  }

  .cat-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 16px;
    background: transparent;
    border: none;
    border-radius: 10px;
    color: #64748b;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    text-align: left;
  }

  .cat-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
  }

  .cat-link:hover {
    background: #f8fafc;
  }

  .cat-link.active {
    background: #eff6ff;
    color: #3b82f6;
  }

  .cat-input-box {
    padding: 4px 16px;
    margin-top: 4px;
  }

  .cat-input-box input {
    width: 100%;
    background: #f8fafc;
    border: 1px dashed #cbd5e1;
    padding: 8px 12px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 500;
    outline: none;
    color: #1e293b;
    transition: all 0.2s;
  }

  .cat-input-box input:focus {
    background: white;
    border-style: solid;
    border-color: #3b82f6;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.05);
  }
</style>
