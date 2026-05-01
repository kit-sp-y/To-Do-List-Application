<script lang="ts">
  import { createEventDispatcher } from 'svelte';

  export let newTaskTitle: string;
  export let newTaskDeadline: string;
  export let categories: any[];
  export let allUsers: any[];
  export let selectedCategoryId: number | undefined;
  export let selectedUserIds: number[] = [];

  const dispatch = createEventDispatcher();

  function addTask() {
    dispatch('addTask', {
      tagged_user_ids: selectedUserIds
    });
    selectedUserIds = [];
  }

  function toggleCategory(id: number) {
    selectedCategoryId = selectedCategoryId === id ? undefined : id;
  }

  function toggleUser(id: number) {
    if (selectedUserIds.includes(id)) {
      selectedUserIds = selectedUserIds.filter(uid => uid !== id);
    } else {
      selectedUserIds = [...selectedUserIds, id];
    }
  }
</script>

<div class="add-task-card">
  <div class="card-header">
    <h3>✨ Add New Task</h3>
  </div>
  <div class="task-form">
    <div class="form-row">
      <div class="form-group flex-2">
        <label>What needs to be done?</label>
        <input 
          type="text" 
          placeholder="e.g. Finish project report" 
          bind:value={newTaskTitle}
          on:keydown={(e) => e.key === 'Enter' && addTask()}
        />
      </div>
      <div class="form-group flex-1">
        <label>Due Date</label>
        <input 
          type="datetime-local" 
          bind:value={newTaskDeadline}
        />
      </div>
    </div>
    
    <div class="form-footer">
      <div class="form-selections">
        <div class="category-pick">
          <label>Pick a category:</label>
          <div class="chip-group">
            {#each categories as category (category.id)}
              <button 
                class="chip {selectedCategoryId === category.id ? 'selected' : ''}"
                style="--cat-color: {category.color}"
                on:click={() => toggleCategory(category.id)}
              >
                {category.name}
              </button>
            {/each}
          </div>
        </div>

        <div class="user-pick">
          <label>Collaborators:</label>
          <div class="chip-group">
            {#each allUsers as user (user.id)}
              <button 
                class="chip user-chip {selectedUserIds.includes(user.id) ? 'selected' : ''}"
                on:click={() => toggleUser(user.id)}
              >
                <span class="user-avatar">{user.name.charAt(0)}</span>
                {user.name}
              </button>
            {/each}
          </div>
        </div>
      </div>

      <button class="btn-primary" on:click={addTask}>
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" style="margin-right: 6px;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
        Create Task
      </button>
    </div>
  </div>
</div>

<style>
  .add-task-card {
    background: white;
    border-radius: 24px;
    padding: 32px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
  }

  .card-header h3 {
    margin: 0 0 24px 0;
    font-size: 18px;
    font-weight: 700;
  }

  .task-form {
    display: flex;
    flex-direction: column;
    gap: 24px;
  }

  .form-row {
    display: flex;
    gap: 20px;
  }

  .flex-2 { flex: 2; }
  .flex-1 { flex: 1; }

  .form-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
  }

  .form-group label {
    font-size: 13px;
    font-weight: 600;
    color: #64748b;
  }

  .form-group input {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    padding: 12px 16px;
    border-radius: 12px;
    font-size: 15px;
    color: #0f172a; /* Darker text color */
    outline: none;
    transition: all 0.2s;
    width: 100%;
    box-sizing: border-box;
  }

  .form-group input::placeholder {
    color: #94a3b8;
  }

  .form-group input:focus {
    border-color: #3b82f6;
    background: white;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
  }

  .form-footer {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    padding-top: 24px;
    border-top: 1px solid #f1f5f9;
  }

  .form-selections {
    display: flex;
    flex-direction: column;
    gap: 20px;
  }

  .category-pick label, .user-pick label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #64748b;
    margin-bottom: 12px;
  }

  .chip-group {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
  }

  .chip {
    padding: 6px 14px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    background: #f1f5f9;
    color: #64748b;
    border: 1px solid transparent;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .chip.selected {
    background: #3b82f6;
    color: white;
  }

  .chip.selected[style*="--cat-color"] {
    background: var(--cat-color);
  }

  .user-avatar {
    width: 20px;
    height: 20px;
    background: #e2e8f0;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
    color: #475569;
  }

  .chip.selected .user-avatar {
    background: rgba(255, 255, 255, 0.2);
    color: white;
  }

  .btn-primary {
    background: #3b82f6;
    color: white;
    border: none;
    padding: 14px 28px;
    border-radius: 14px;
    font-weight: 700;
    font-size: 15px;
    cursor: pointer;
    display: flex;
    align-items: center;
    box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.3);
    transition: all 0.2s;
  }

  .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 20px -3px rgba(59, 130, 246, 0.4);
  }
</style>
