import { OptimisticHelper } from './optimistic-helper.svelte';

export type TodoItem = {
	id: string;
	description: string;
	done: boolean;
};

export type TodoCRUD = {
	create: (description: string) => Promise<TodoItem>;
};

export class TodoStore {
	items = $state<TodoItem[]>([]);
	optimisticCreate: OptimisticHelper<string, TodoItem>;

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
	}

	createTodo(description: string) {
		this.optimisticCreate.run(description);
	}

	get submittingItems() {
		return this.optimisticCreate.items.map((item) => ({
			id: `${item.id}`,
			description: item.data,
			done: false,
			state: item.state
		}));
	}
}
