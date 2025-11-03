import type { PageLoad } from './$types';
import { type TodoItem } from '$lib/todo.svelte';

export const load: PageLoad = () => {
	const mockTodoItems: TodoItem[] = [
		{
			id: '1',
			description: 'get a job',
			done: false
		},
		{
			id: '2',
			description: 'feed family',
			done: false
		}
	];

	return {
		todoItems: mockTodoItems
	};
};
