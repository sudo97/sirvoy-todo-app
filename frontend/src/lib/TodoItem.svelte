<script lang="ts">
  let { description, onTextUpdate, updateState }: {description : string; onTextUpdate: (text: string) => void; updateState?: 'pending' | 'optimistic' | 'error'} = $props()

  let isEditing = $state(false)
  let text = $state(description)

  function handleEdit() {
    isEditing = true
  }

  function handleUpdateText() {
    onTextUpdate(text)
    isEditing = false
  }
</script>

{#if isEditing}
  <input bind:value={text}>
  <button class="border px-1 cursor-pointer" onclick={handleUpdateText}>Save</button>
{:else if !updateState} 
  <li>
    {description} <button class="border px-1 cursor-pointer" onclick={handleEdit}>Edit</button>
  </li>
{:else}
  <li>
    {description}
  </li>
{/if}