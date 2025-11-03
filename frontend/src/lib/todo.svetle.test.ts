import { describe, it, expect, vi } from 'vitest';
import { type TodoItem, TodoStore } from './todo.svelte';

const sleep = (ms: number) => new Promise((res) => setTimeout(res, ms));

describe('TodoItem', () => {
	it('is initialized with todo items', () => {
		const data: TodoItem[] = [{ description: '', done: false, id: '' }];
		const store = new TodoStore(data, { create: vi.fn() });
		expect(store.items).toEqual(data);
	});

	describe('create operation', () => {
		it('should allow creating new items', () => {
			const create = vi.fn();
			const store = new TodoStore([], { create });
			store.createTodo('abcd');
			expect(create).toBeCalledWith('abcd');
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
			expect(store.submittingItems).toMatchObject([
				{
					id: expect.any(String),
					state: 'optimistic',
					description: 'abcd',
					done: false
				}
			]);
			await sleep(11);
			expect(store.submittingItems).toEqual([]);
			expect(store.items).toEqual([
				{
					id: '1',
					description: 'abcd',
					done: false
				}
			]);
		});

		it('should change to pending if longer than timeout', async () => {
			const store = new TodoStore([], {
				create: async (text) => {
					await sleep(30);
					return {
						id: '1',
						description: text,
						done: false
					};
				}
			});
			store.createTodo('abcd');
			expect(store.submittingItems).toMatchObject([
				{
					id: expect.any(String),
					state: 'optimistic',
					description: 'abcd',
					done: false
				}
			]);
			await sleep(11);
			expect(store.submittingItems).toEqual([
				{
					id: expect.any(String),
					state: 'pending',
					description: 'abcd',
					done: false
				}
			]);
			expect(store.items).toEqual([]);
		});

		it('should show an error', async () => {
			const create = async () => {
				await sleep(5);
				throw new Error('I am bad');
			};
			const store = new TodoStore([], { create });
			store.createTodo('a todo');
			await sleep(10);
			expect(store.submittingItems).toMatchObject([
				{
					state: 'error'
				}
			]);
		});
	});
});
