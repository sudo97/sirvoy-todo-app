<script lang="ts">
  let {
    description,
    updateState,
    deleteState,
    onTextUpdate,
    onDelete
  }: {
    description : string;
    onTextUpdate: (text: string) => void;
    updateState?: 'pending' | 'optimistic' | 'error'
    deleteState?: 'pending' | 'optimistic' | 'error'
    onDelete?: () => void
  } = $props()

  let isEditing = $state(false)
  let text = $state(description)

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
</script>

{#if isEditing}
  <input bind:value={text}>
  <button class="border px-1 cursor-pointer" onclick={handleUpdateText}>Save</button>
{:else if !updateState && !deleteState} 
  <li>
    {description}
    <button class="border px-1 cursor-pointer" onclick={handleEdit}>Edit</button>
    <button class="border px-1 cursor-pointer" onclick={handleDelete}>Delete</button>
  </li>
{:else}
  <li
  class:opacity-10={!!deleteState}>
    {description}
  </li>
{/if}