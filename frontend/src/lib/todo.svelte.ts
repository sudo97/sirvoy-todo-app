export type TodoItem = {
	id: string;
	description: string;
	done: boolean;
};

export type TodoCRUD = {
	create: (description: string) => Promise<TodoItem>;
};

export class TodoStore {
	readonly items = $state<TodoItem[]>([]);
	submittingItems = $state<Array<TodoItem & { state: 'optimistic' | 'pending' | 'error' }>>([]);

	constructor(
		items: TodoItem[],
		readonly todoCrud: TodoCRUD,
		readonly timeout = 10
	) {
		this.items = items;
	}

	createTodo(description: string) {
		const id = `${Date.now()}`;
		this.submittingItems.push({ description, done: false, state: 'optimistic', id });

		const timeout = setTimeout(() => {
			this.submittingItems = this.submittingItems.map((item) =>
				item.id === id ? { ...item, state: 'pending' } : item
			);
		}, this.timeout);

		(async () => {
			try {
				const data = await this.todoCrud.create(description);
				this.items.push(data);
				this.submittingItems = this.submittingItems.filter((item) => item.id !== id);
			} catch {
				clearTimeout(timeout);
				this.submittingItems = this.submittingItems.map((item) =>
					item.id === id ? { ...item, state: 'error' } : item
				);
			}
		})();
	}
}
