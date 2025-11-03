import { describe, it, expect, vi } from 'vitest';
import { type TodoItem, TodoStore } from './todo.svelte';

const sleep = (ms: number) => new Promise((res) => setTimeout(res, ms));

describe('TodoItem', () => {
	it('is initialized with todo items', () => {
		const data: TodoItem[] = [{ description: '', done: false, id: '' }];
		const store = new TodoStore(data, { create: vi.fn(), update: vi.fn(), delete: vi.fn() });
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
			update: vi.fn(),
			delete: vi.fn()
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
		let id = 1;
		const store = new TodoStore([], {
			create: async (description) => {
				return {
					id: `${id++}`,
					description,
					done: false
				};
			},
			update: async (data) => {
				return data;
			},
			delete: vi.fn()
		});

		store.createTodo('Get Hired');
		store.createTodo('Make lunch');
		await sleep(1);

		store.updateTodo({ id: '1', description: 'Get Hired', done: true });
		await sleep(1);
		expect(store.items).toEqual([
			{ id: '1', description: 'Get Hired', done: true },
			{ id: '2', description: 'Make lunch', done: false }
		]);
	});

	it('should delete items', async () => {
		const store = new TodoStore([{ id: '1', description: 'dec', done: false }], {
			create: vi.fn(),
			update: vi.fn(),
			delete: async (id) => id
		});

		store.deleteTodo('1');
		await sleep(1);
		expect(store.items).toEqual([]);
	});
});
