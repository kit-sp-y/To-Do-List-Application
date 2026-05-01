<script lang="ts">
  import { fade } from 'svelte/transition';

  export let data: {
    total_tasks: number,
    completed_tasks: number,
    pending_tasks: number,
    upcoming_deadlines: any[],
    tasks_by_category: any[]
  };

  $: completionRate = data.total_tasks > 0 
    ? Math.round((data.completed_tasks / data.total_tasks) * 100) 
    : 0;

  const formatDate = (dateStr: string) => {
    return new Date(dateStr).toLocaleDateString('th-TH', { 
      day: 'numeric', month: 'short' 
    });
  };
</script>

<div class="dashboard" in:fade>
  <div class="stats-grid">
    <div class="stat-card">
      <span class="stat-label">Total Tasks</span>
      <span class="stat-value">{data.total_tasks}</span>
      <div class="stat-icon">📁</div>
    </div>
    <div class="stat-card primary">
      <span class="stat-label">Completion Rate</span>
      <span class="stat-value">{completionRate}%</span>
      <div class="progress-bar">
        <div class="progress-fill" style="width: {completionRate}%"></div>
      </div>
    </div>
    <div class="stat-card">
      <span class="stat-label">Pending</span>
      <span class="stat-value">{data.pending_tasks}</span>
      <div class="stat-icon">⚡</div>
    </div>
  </div>

  <div class="dashboard-details">
    <div class="detail-section">
      <h3>📅 Upcoming Deadlines</h3>
      {#if data.upcoming_deadlines.length === 0}
        <p class="empty-msg">No urgent deadlines. Relax! ☕</p>
      {:else}
        <div class="deadline-list">
          {#each data.upcoming_deadlines as task}
            <div class="deadline-item">
              <span class="deadline-date">{formatDate(task.deadline)}</span>
              <span class="deadline-title">{task.title}</span>
            </div>
          {/each}
        </div>
      {/if}
    </div>

    <div class="detail-section">
      <h3>🏷️ Tasks by Category</h3>
      <div class="category-stats">
        {#each data.tasks_by_category as cat}
          <div class="cat-stat-item">
            <div class="cat-info">
              <span class="cat-dot" style="background: {cat.color}"></span>
              <span class="cat-name">{cat.name}</span>
            </div>
            <span class="cat-count">{cat.tasks_count} tasks</span>
          </div>
        {/each}
      </div>
    </div>
  </div>
</div>

<style>
  .dashboard {
    display: flex;
    flex-direction: column;
    gap: 32px;
  }

  .stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
  }

  .stat-card {
    background: white;
    padding: 24px;
    border-radius: 24px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    display: flex;
    flex-direction: column;
    position: relative;
    overflow: hidden;
  }

  .stat-card.primary {
    background: #3b82f6;
    color: white;
  }

  .stat-label {
    font-size: 13px;
    font-weight: 600;
    color: #64748b;
    margin-bottom: 8px;
  }

  .primary .stat-label {
    color: rgba(255, 255, 255, 0.8);
  }

  .stat-value {
    font-size: 32px;
    font-weight: 800;
    color: #0f172a;
  }

  .primary .stat-value {
    color: white;
  }

  .stat-icon {
    position: absolute;
    right: 20px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 40px;
    opacity: 0.1;
  }

  .progress-bar {
    height: 8px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 4px;
    margin-top: 16px;
  }

  .progress-fill {
    height: 100%;
    background: white;
    border-radius: 4px;
    transition: width 0.5s ease-out;
  }

  .dashboard-details {
    display: grid;
    grid-template-columns: 1.5fr 1fr;
    gap: 24px;
  }

  .detail-section {
    background: white;
    padding: 32px;
    border-radius: 24px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
  }

  .detail-section h3 {
    margin: 0 0 24px 0;
    font-size: 18px;
  }

  .deadline-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
  }

  .deadline-item {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 12px;
    background: #f8fafc;
    border-radius: 12px;
  }

  .deadline-date {
    font-size: 12px;
    font-weight: 700;
    color: #ef4444;
    background: #fee2e2;
    padding: 4px 8px;
    border-radius: 6px;
    min-width: 60px;
    text-align: center;
  }

  .deadline-title {
    font-size: 14px;
    font-weight: 500;
    color: #1e293b;
  }

  .category-stats {
    display: flex;
    flex-direction: column;
    gap: 16px;
  }

  .cat-stat-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .cat-info {
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .cat-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
  }

  .cat-name {
    font-size: 14px;
    font-weight: 500;
    color: #475569;
  }

  .cat-count {
    font-size: 13px;
    font-weight: 600;
    color: #94a3b8;
  }

  .empty-msg {
    color: #94a3b8;
    text-align: center;
    padding: 20px;
  }
</style>
