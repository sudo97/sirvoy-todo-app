import { describe, it, expect, vi } from 'vitest';
import { type TodoItem, TodoStore } from './todo.svelte';

const sleep = (ms: number) => new Promise((res) => setTimeout(res, ms));

describe('TodoItem', () => {
	it('is initialized with todo items', () => {
		const data: TodoItem[] = [{ description: '', done: false, id: '' }];
		const store = new TodoStore(data, { create: vi.fn() });
		expect(store.items).toEqual(data);
	});

	it('should list items being created', async () => {
		const store = new TodoStore([], {
			create: async (text) => {
				await sleep(10);
				return {
					id: '1',
					description: text,
					done: false
				};
			}
		});
		store.createTodo('abcd');
		await sleep(11);
		expect(store.items).toEqual([
			{
				id: '1',
				description: 'abcd',
				done: false
			}
		]);
	});
});
