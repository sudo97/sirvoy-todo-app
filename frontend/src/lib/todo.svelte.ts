import { OptimisticHelper } from './optimistic-helper.svelte';

export type TodoItem = {
	id: string;
	description: string;
	done: boolean;
};

export type TodoCRUD = {
	create: (description: string) => Promise<TodoItem>;
	update: (item: TodoItem) => Promise<TodoItem>;
};

export class TodoStore {
	items = $state<TodoItem[]>([]);
	optimisticCreate: OptimisticHelper<string, TodoItem>;
	optimisticUpdate: OptimisticHelper<TodoItem, TodoItem>;

	constructor(
		items: TodoItem[],
		readonly todoCrud: TodoCRUD,
		readonly timeout = 10
	) {
		this.items = items;
		this.optimisticCreate = new OptimisticHelper({
			op: todoCrud.create,
			timeoutMs: timeout,
			onSuccess: (item) => {
				this.items.push(item);
			}
		});

		this.optimisticUpdate = new OptimisticHelper({
			op: todoCrud.update,
			timeoutMs: timeout,
			onSuccess: (newItem) => {
				this.items = this.items.map((item) => (item.id === newItem.id ? newItem : item));
			}
		});
	}

	createTodo(description: string) {
		this.optimisticCreate.run(description);
	}

	updateTodo(item: TodoItem) {
		this.optimisticUpdate.run(item);
	}
}
