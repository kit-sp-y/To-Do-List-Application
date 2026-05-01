<script lang="ts">
  import "./app.css";
  import { onMount } from "svelte";
  import { fade, slide, fly } from "svelte/transition";
  import { auth, clearAuth } from "./lib/auth";
  import { api } from "./lib/api";
  import Login from "./lib/Login.svelte";
  import Register from "./lib/Register.svelte";

  interface Category {
    id: number;
    name: string;
    color: string;
  }

  interface Task {
    id: number;
    title: string;
    description?: string;
    completed: boolean;
    status: "todo" | "doing" | "done";
    deadline?: string;
    category_id?: number;
  }

  // Components
  import Header from "./lib/components/Header.svelte";
  import Sidebar from "./lib/components/Sidebar.svelte";
  import TaskForm from "./lib/components/TaskForm.svelte";
  import TaskItem from "./lib/components/TaskItem.svelte";
  import Dashboard from "./lib/components/Dashboard.svelte";
  import Toast from "./lib/components/Toast.svelte";
  import { toasts } from "./lib/toastStore";

  let authMode: "login" | "register" = "login";
  let tasks: any[] = [];
  let categories: Category[] = [];
  let allUsers: any[] = [];
  let dashboardData: any = null;
  let loading = true;
  let activeTab: "all" | "todo" | "in_progress" | "complete" = "all";
  let filterCategoryId: number | null = null;
  let searchQuery = "";
  let showDashboard = false;

  // Form states
  let newTaskTitle = "";
  let newTaskDeadline = "";
  let selectedCategoryId: number | undefined;
  let isAddingCategory = false;
  let newCategoryName = "";

  $: counts = {
    all: tasks.length,
    todo: tasks.filter((t) => t.status === "todo").length,
    in_progress: tasks.filter((t) => t.status === "in_progress").length,
    complete: tasks.filter((t) => t.status === "complete").length,
  };

  $: filteredTasks = tasks.filter((task) => {
    const tabMatch =
      activeTab === "all" ||
      (activeTab === "todo" && task.status === "todo") ||
      (activeTab === "in_progress" && task.status === "in_progress") ||
      (activeTab === "complete" && task.status === "complete");

    const categoryMatch =
      filterCategoryId === null || task.category_id === filterCategoryId;

    const searchMatch =
      !searchQuery ||
      task.title.toLowerCase().includes(searchQuery.toLowerCase());

    return tabMatch && categoryMatch && searchMatch;
  });

  onMount(async () => {
    if ($auth.isAuthenticated) {
      await loadData();
    } else {
      loading = false;
    }
  });

  async function loadData() {
    loading = true;
    try {
      const [tasksRes, catsRes, usersRes, dashRes] = await Promise.all([
        api.get("/tasks"),
        api.get("/categories"),
        api.get("/users"),
        api.get("/dashboard"),
      ]);

      // Map old statuses to new ones for backward compatibility
      tasks = tasksRes.map((t: any) => {
        let status = t.status;
        if (status === "active") status = "todo";
        if (status === "doing") status = "in_progress";
        if (status === "done") status = "complete";
        return { ...t, status };
      });

      categories = catsRes;
      allUsers = usersRes;
      dashboardData = dashRes;
    } catch (e) {
      console.error(e);
    } finally {
      loading = false;
    }
  }

  async function addTask(event: any) {
    if (!newTaskTitle.trim()) return;
    const { tagged_user_ids } = event.detail || {};
    try {
      const res = await api.post("/tasks", {
        title: newTaskTitle,
        deadline: newTaskDeadline || null,
        category_id: selectedCategoryId || null,
        status: "todo",
        tagged_user_ids: tagged_user_ids || [],
      });
      tasks = [res, ...tasks];
      newTaskTitle = "";
      newTaskDeadline = "";
      selectedCategoryId = undefined;
      toasts.add("New task created!", "success");
      await loadData(); // Refresh dashboard
    } catch (e) {
      toasts.add("Failed to create task", "error");
      console.error(e);
    }
  }

  async function toggleTask(task: any) {
    try {
      await api.put(`/tasks/${task.id}`, {
        ...task,
        status: task.status,
      });
      tasks = tasks.map((t) =>
        t.id === task.id ? { ...t, status: task.status } : t,
      );
      toasts.add(`Task updated to ${task.status.replace("_", " ")}`, "success");
      await loadData(); // Refresh dashboard
    } catch (e) {
      toasts.add("Failed to update task", "error");
      console.error(e);
    }
  }

  async function deleteTask(id: number) {
    try {
      await api.delete(`/tasks/${id}`);
      tasks = tasks.filter((t) => t.id !== id);
      toasts.add("Task deleted successfully", "info");
      await loadData(); // Refresh dashboard
    } catch (e) {
      toasts.add("Failed to delete task", "error");
      console.error(e);
    }
  }

  async function addCategory() {
    if (!newCategoryName.trim()) {
      isAddingCategory = false;
      return;
    }
    try {
      const res = await api.post("/categories", {
        name: newCategoryName,
        color: `#${Math.floor(Math.random() * 16777215).toString(16)}`,
      });
      categories = [...categories, res];
      newCategoryName = "";
      isAddingCategory = false;
      toasts.add(`Category "${res.name}" added!`, "success");
    } catch (e) {
      toasts.add("Failed to add category", "error");
      console.error(e);
    }
  }

  async function logout() {
    clearAuth();
    tasks = [];
    categories = [];
    toasts.add("Logged out safely", "info");
  }

  const formatDate = (dateStr: string) => {
    if (!dateStr) return "";
    return new Date(dateStr).toLocaleDateString("th-TH", {
      day: "numeric",
      month: "short",
      hour: "2-digit",
      minute: "2-digit",
    });
  };
</script>

<main>
  {#if !$auth.isAuthenticated}
    <div class="auth-container">
      {#if authMode === "login"}
        <Login
          on:success={loadData}
          on:toggle={() => (authMode = "register")}
        />
      {:else}
        <Register
          on:success={loadData}
          on:toggle={() => (authMode = "login")}
        />
      {/if}
    </div>
  {:else}
    <div class="app-shell" in:fade>
      <Sidebar
        {activeTab}
        {counts}
        {categories}
        {filterCategoryId}
        {isAddingCategory}
        bind:newCategoryName
        {showDashboard}
        on:setShowDashboard={(e) => (showDashboard = e.detail)}
        on:selectTab={(e) => (activeTab = e.detail)}
        on:selectCategory={(e) => (filterCategoryId = e.detail)}
        on:startAddingCategory={() => (isAddingCategory = true)}
        on:addCategory={addCategory}
      />

      <main class="content-area">
        <header class="top-bar">
          <div class="top-bar-left">
            <div class="page-title">
              {#if showDashboard}
                <h1>Productivity Dashboard</h1>
                <p>Welcome back, {$auth.user?.name}</p>
              {:else}
                <h1>
                  {activeTab.charAt(0).toUpperCase() + activeTab.slice(1)} Tasks
                </h1>
                <p>You have {filteredTasks.length} tasks to focus on</p>
              {/if}
            </div>
          </div>

          <div class="user-actions">
            <div class="user-pill">
              <span class="user-name">{$auth.user?.name}</span>
              <button class="logout-btn" on:click={logout} title="Logout">
                <svg
                  width="18"
                  height="18"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  ><path
                    d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"
                  /></svg
                >
              </button>
            </div>
          </div>
        </header>

        <div class="scroll-content">
          <div class="inner-layout">
            {#if showDashboard && dashboardData}
              <Dashboard data={dashboardData} />
            {:else}
              <div class="tasks-view">
                <section class="task-form-section">
                  <TaskForm
                    bind:newTaskTitle
                    bind:newTaskDeadline
                    {categories}
                    {allUsers}
                    bind:selectedCategoryId
                    on:addTask={addTask}
                  />
                </section>

                <section class="task-list-section">
                  <div class="section-header">
                    <h2>
                      Task List <span class="badge">{filteredTasks.length}</span
                      >
                    </h2>
                    <div class="list-search">
                      <span class="search-icon">🔍</span>
                      <input 
                        type="text" 
                        placeholder="Search tasks..." 
                        bind:value={searchQuery}
                      />
                    </div>
                  </div>

                  {#if loading}
                    <div class="state-view">
                      <div class="loading-spinner"></div>
                      <p>Syncing...</p>
                    </div>
                  {:else if filteredTasks.length === 0}
                    <div class="state-view empty" in:fade>
                      <div class="empty-art">🍃</div>
                      <h3>No tasks here</h3>
                      <p>Try adjusting your filters or search.</p>
                    </div>
                  {:else}
                    <div class="task-grid">
                      {#each filteredTasks as task (task.id)}
                        <TaskItem
                          {task}
                          {categories}
                          {formatDate}
                          on:toggle={(e) => toggleTask(e.detail)}
                          on:delete={(e) => deleteTask(e.detail)}
                        />
                      {/each}
                    </div>
                  {/if}
                </section>
              </div>
            {/if}
          </div>
        </div>
      </main>
    </div>
  {/if}
  <Toast />
</main>

<style>
  :global(body) {
    background-color: #f1f5f9;
    color: #1e293b;
    font-family: "Outfit", "Inter", sans-serif;
    margin: 0;
    overflow: hidden;
  }

  .auth-container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
  }

  .app-shell {
    display: flex;
    height: 100vh;
    width: 100vw;
  }

  .content-area {
    flex: 1;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    background: #f8fafc;
    position: relative;
  }

  .top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 40px;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(20px);
    border-bottom: 1px solid #e2e8f0;
    z-index: 10;
  }

  .top-bar-left {
    display: flex;
    align-items: center;
    gap: 48px;
    flex: 1;
  }

  .page-title h1 {
    margin: 0;
    font-size: 22px;
    font-weight: 800;
    color: #0f172a;
    letter-spacing: -0.03em;
  }

  .page-title p {
    margin: 4px 0 0 0;
    font-size: 13px;
    color: #64748b;
    font-weight: 500;
  }

  .user-pill {
    display: flex;
    align-items: center;
    gap: 12px;
    background: white;
    padding: 6px 6px 6px 16px;
    border-radius: 99px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
  }

  .user-name {
    font-weight: 700;
    font-size: 14px;
    color: #334155;
  }

  .logout-btn {
    background: #f1f5f9;
    border: none;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #64748b;
    cursor: pointer;
    transition: all 0.2s;
  }

  .logout-btn:hover {
    background: #fee2e2;
    color: #ef4444;
  }

  .scroll-content {
    flex: 1;
    overflow-y: auto;
    padding: 20px 40px;
  }

  .inner-layout {
    max-width: 1100px;
    margin: 0 auto;
  }

  .tasks-view {
    display: flex;
    flex-direction: column;
    gap: 40px;
  }

  .section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    padding: 0 4px; /* Tiny nudge for alignment */
  }

  .section-header h2 {
    font-size: 20px;
    font-weight: 800;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 12px;
    line-height: 1; /* Match height better */
  }

  .list-search {
    position: relative;
    max-width: 300px;
    width: 100%;
  }

  .list-search input {
    width: 100%;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    padding: 12px 16px 12px 42px; /* Matching height with TaskForm */
    border-radius: 12px;
    font-size: 15px; /* Matching font size */
    color: #0f172a;
    outline: none;
    transition: all 0.2s;
    box-sizing: border-box;
  }

  .list-search input:focus {
    background: white;
    border-color: #3b82f6;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1); /* Matching focus glow */
  }

  .list-search .search-icon {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 15px;
    color: #94a3b8;
    pointer-events: none;
  }

  .badge {
    background: #3b82f6;
    color: white;
    font-size: 11px;
    padding: 2px 10px;
    border-radius: 99px;
    font-weight: 800;
  }

  .task-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 16px;
  }

  .state-view {
    text-align: center;
    padding: 60px 0;
    color: #94a3b8;
  }

  .loading-spinner {
    width: 32px;
    height: 32px;
    border: 3px solid #e2e8f0;
    border-top-color: #3b82f6;
    border-radius: 50%;
    margin: 0 auto 16px;
    animation: spin 1s linear infinite;
  }

  @keyframes spin {
    to {
      transform: rotate(360deg);
    }
  }

  @media (max-width: 1024px) {
    .scroll-content {
      padding: 20px;
    }
  }
</style>
