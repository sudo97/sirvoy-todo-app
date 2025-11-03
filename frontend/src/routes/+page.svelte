<script lang="ts">
  import { TodoStore, type TodoCRUD } from "$lib/todo.svelte";
  import type { PageProps } from './$types';
  import TodoItem from "$lib/TodoItem.svelte";

  let { data }: PageProps = $props()

  let text = $state('')

  function handleSubmit(e: SubmitEvent) {
    e.preventDefault();
    todoStore.createTodo(text)
    text = ''
  }

  const todoCrud: TodoCRUD = {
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
    },
    async update(data) {
      if (Math.random() <= 0.1) {
        await new Promise(res => setTimeout(res, 2000))
      }
      return data
    },
    async delete(id) {
      if (Math.random() <= 0.1) {
        await new Promise(res => setTimeout(res, 2000))
      }
      return id
    }
  }

  const todoStore = new TodoStore(data.todoItems, todoCrud, 1000)
</script>

<div class="items-center flex flex-col justify-center p-4">
  <h1 class="block">TODO App</h1>
  <form onsubmit={handleSubmit} class="block m-2">
    <input class="border" bind:value={text} />
    <input class="border cursor-pointer px-1" type="submit" />
  </form>

  <ul>
    {#each todoStore.items as item (item.id)}
      {@const pendingItem = todoStore.optimisticUpdate.items.find(i => i.data.id === item.id)}
      {@const deleteStatus = todoStore.optimisticDelete.items.find(i => i.data === item.id)?.state}
      <TodoItem
        updateState={pendingItem?.state}
        description={pendingItem?.data.description ?? item.description}
        done={item.done}
        onTextUpdate={text => {
          todoStore.updateTodo({id: item.id, done: item.done, description: text})
        }}
        deleteState={deleteStatus}
        onDelete={() => {
          todoStore.deleteTodo(item.id)
        }}
        onToggleDone={(done) => {
          todoStore.updateTodo({ ...item, done })
        }}
      />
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
</div>