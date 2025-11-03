import { type TodoCRUD } from './todo.svelte';

const BACKEND_URL = 'http://127.0.0.1:8000';

export const client: (authodId: string) => TodoCRUD = (authorId) => ({
	create: async (description: string) => {
		const resp = await fetch(`${BACKEND_URL}/todos`, {
			method: 'POST',
			headers: {
				'X-Author-Id': authorId
			},
			body: JSON.stringify({ description })
		});
		if (!resp.ok) throw new Error('failed to create a new todo');
		return resp.json();
	},
	delete: async (id) => {
		const resp = await fetch(`${BACKEND_URL}/todos/${id}`, {
			method: 'DELETE',
			headers: {
				'X-Author-Id': authorId
			}
		});
		if (!resp.ok) throw new Error('failed to delete');
		return id;
	},
	update: async (item) => {
		const resp = await fetch(`${BACKEND_URL}/todos/${item.id}`, {
			method: 'PUT',
			headers: {
				'X-Author-Id': authorId
			},
			body: JSON.stringify(item)
		});
		if (!resp.ok) throw new Error('failed to update item');
		return resp.json();
	}
});
