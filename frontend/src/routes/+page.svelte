<script lang="ts">
  import { TodoStore } from "$lib/todo.svelte";
  let text = $state('')

  function handleSubmit(e: SubmitEvent) {
    e.preventDefault();
    todoStore.createTodo(text)
    text = ''
  }

  const todoCrud = {
    async create(description: string) {
      if (Math.random() <= 0.1) {
        await new Promise(res => setTimeout(res, 2000))
      }
      if (Math.random() <= 0.1) {
        throw new Error("All is bad")
      }
      return {
        description,
        done: false,
        id: `${Date.now()}-${Math.random()}`
      }
    }
  }

  const todoStore = new TodoStore([], todoCrud, 1000)
</script>

<h1>TODO App</h1>
<form onsubmit={handleSubmit}>
  <input class="border" bind:value={text} />
  <input class="border" type="submit" />
</form>

<ul>
  {#each todoStore.items as item (item.id)}
    <li>{item.description}</li>
  {/each}
  {#each todoStore.optimisticCreate.items as item (item.id)}
    <li
    class:text-black={item.state==='optimistic'}
    class:text-gray-400={item.state==='pending'}
    class:text-red-400={item.state === 'error'}
    >{item.data}
  </li>
  {/each}
</ul>