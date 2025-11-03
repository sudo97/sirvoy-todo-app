import { describe, it, expect, vi } from 'vitest';
import { type TodoItem, TodoStore } from './todo.svelte';

const sleep = (ms: number) => new Promise((res) => setTimeout(res, ms));

describe('TodoItem', () => {
	it('is initialized with todo items', () => {
		const data: TodoItem[] = [{ description: '', done: false, id: '' }];
		const store = new TodoStore(data, { create: vi.fn(), update: vi.fn() });
		expect(store.items).toEqual(data);
	});

	it('should create new items', async () => {
		const store = new TodoStore([], {
			create: async (text) => {
				await sleep(10);
				return {
					id: '1',
					description: text,
					done: false
				};
			},
			update: vi.fn()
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

	it('should update existing items', async () => {
		const store = new TodoStore([{ id: '1', description: 'Get Hired', done: false }], {
			create: vi.fn(),
			update: async (data) => {
				return data;
			}
		});

		store.updateTodo({ id: '1', description: 'Get Hired', done: true });
		await sleep(1);
		expect(store.items).toEqual([{ id: '1', description: 'Get Hired', done: true }]);
	});
});
