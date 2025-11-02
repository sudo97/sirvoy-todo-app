<script lang="ts">
  type TodoItem = {
    id: string;
    text: string;
    done: boolean;
  }

  let text = $state('')

  let items = $state<TodoItem[]>([])

  function handleSubmit(e: SubmitEvent) {
    e.preventDefault();
    items.push({
      id: crypto.randomUUID(),
      text: text,
      done: false
    })
    text = ''
  }
</script>

<h1>TODO App</h1>
<form onsubmit={handleSubmit}>
  <input class="border" bind:value={text} />
  <input class="border" type="submit" />
</form>

<ul>
  {#each items as item (item.id)}
    <li>{item.text}</li>
  {/each}
</ul>