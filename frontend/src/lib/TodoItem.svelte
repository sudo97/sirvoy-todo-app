<script lang="ts">
  let {
    description,
    updateState,
    deleteState,
    done,
    onTextUpdate,
    onDelete,
    onToggleDone
  }: {
    description : string;
    updateState?: 'pending' | 'optimistic' | 'error'
    deleteState?: 'pending' | 'optimistic' | 'error'
    done: boolean;
    onTextUpdate: (text: string) => void;
    onDelete?: () => void
    onToggleDone: (done: boolean) => void;
  } = $props()

  let isEditing = $state(false)
  let text = $state(description)
  let isDone = $state(done)

  function handleEdit() {
    isEditing = true
  }

  function handleUpdateText() {
    onTextUpdate(text)
    isEditing = false
  }

  function handleDelete() {
    onDelete?.()
  }

  function handleDone() {
    onToggleDone(isDone)
  }
</script>

{#if isEditing}
  <input bind:value={text}>
  <button class="border px-1 cursor-pointer" onclick={handleUpdateText}>Save</button>
{:else if !updateState && !deleteState} 
  <li>
    <input type="checkbox" bind:checked={isDone} onchange={handleDone}>
    <span class:line-through={isDone}>{description}</span>
    <button class="border px-1 cursor-pointer" onclick={handleEdit}>Edit</button>
    <button class="border px-1 cursor-pointer" onclick={handleDelete}>Delete</button>
  </li>
{:else}
  <li
  class:opacity-10={!!deleteState}>
    <input type="checkbox" checked={isDone} disabled>
    {description}
  </li>
{/if}