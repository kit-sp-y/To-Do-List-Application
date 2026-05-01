<script lang="ts">
  import { createEventDispatcher } from 'svelte';
  import { fly, slide } from 'svelte/transition';

  export let task: any;
  export let categories: any[];
  export let formatDate: (d: string) => string;

  const dispatch = createEventDispatcher();

  function changeStatus(event: any) {
    const newStatus = event.target.value;
    dispatch('toggle', { ...task, status: newStatus });
  }

  function remove() {
    dispatch('delete', task.id);
  }
</script>

<div 
  class="task-card" 
  class:is-done={task.status === 'complete'}
  in:fly={{ y: 20, duration: 300 }}
  out:slide
>
  <div class="task-body">
    <div class="status-selection">
      <select 
        class="status-dropdown status-{task.status}" 
        value={task.status} 
        on:change={changeStatus}
      >
        <option value="todo">To Do</option>
        <option value="in_progress">In Progress</option>
        <option value="complete">Complete</option>
      </select>
    </div>
    
    <div class="task-content">
      <h4 class="task-title">{task.title}</h4>
      <div class="task-meta">
        {#if task.deadline}
          <span class="due-date">
            <span class="icon">📅</span> {formatDate(task.deadline)}
          </span>
        {/if}
        {#if task.category_id}
          {@const cat = categories.find(c => c.id === task.category_id)}
          {#if cat}
            <span class="cat-tag" style="--cat-color: {cat.color}">
              {cat.name}
            </span>
          {/if}
        {/if}
        {#if task.tagged_users && task.tagged_users.length > 0}
          <div class="collaborators">
            {#each task.tagged_users as user (user.id)}
              <span class="mini-avatar" title={user.name}>{user.name.charAt(0)}</span>
            {/each}
          </div>
        {/if}
      </div>
    </div>

    <button class="delete-action" on:click={remove} title="Remove task">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
    </button>
  </div>
</div>

<style>
  .task-card {
    background: white;
    padding: 20px;
    border-radius: 18px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    border: 1px solid #f1f5f9;
    transition: all 0.2s;
  }

  .task-card.is-done {
    background: #f8fafc;
    border-color: #e2e8f0;
  }

  .task-card:hover {
    box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.05);
    transform: scale(1.01);
  }

  .task-body {
    display: flex;
    align-items: center;
    gap: 20px;
  }

  .status-dropdown {
    appearance: none;
    padding: 6px 14px;
    border-radius: 10px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.02em;
    border: none;
    cursor: pointer;
    outline: none;
    transition: all 0.2s;
    min-width: 105px;
    text-align: center;
  }

  .status-todo { background: #f1f5f9; color: #64748b; }
  .status-in_progress { background: #eff6ff; color: #3b82f6; }
  .status-complete { background: #f0fdf4; color: #16a34a; }

  .status-dropdown:hover {
    filter: brightness(0.95);
    transform: translateY(-1px);
  }

  .task-content {
    flex: 1;
  }

  .task-title {
    margin: 0 0 6px 0;
    font-size: 16px;
    font-weight: 600;
    color: #1e293b;
  }

  .task-card.is-done .task-title {
    text-decoration: line-through;
    color: #94a3b8;
  }

  .task-meta {
    display: flex;
    gap: 16px;
    align-items: center;
  }

  .due-date {
    font-size: 12px;
    color: #64748b;
    background: #f8fafc;
    padding: 4px 10px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .cat-tag {
    font-size: 10px;
    font-weight: 700;
    color: var(--cat-color);
    background: color-mix(in srgb, var(--cat-color) 15%, transparent);
    padding: 4px 10px;
    border-radius: 6px;
    letter-spacing: 0.02em;
  }

  .collaborators {
    display: flex;
    margin-left: auto;
  }

  .mini-avatar {
    width: 24px;
    height: 24px;
    background: #f1f5f9;
    border: 2px solid white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
    font-weight: 700;
    color: #64748b;
    margin-left: -8px;
  }

  .mini-avatar:first-child {
    margin-left: 0;
  }

  .delete-action {
    background: transparent;
    border: none;
    padding: 8px;
    border-radius: 8px;
    color: #cbd5e1;
    cursor: pointer;
    transition: all 0.2s;
  }

  .delete-action:hover {
    background: #fee2e2;
    color: #ef4444;
  }
</style>
