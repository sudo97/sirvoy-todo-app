import { describe, expect, it, vi } from 'vitest';
import { OptimisticHelper } from './optimistic-helper.svelte';

type TestType = {
	id: number;
};

const sleep = (ms: number) => new Promise((res) => setTimeout(res, ms));

describe('OptimisticHelper', () => {
	it('calls OP', () => {
		const op: (item: TestType) => Promise<TestType> = vi.fn();
		const optimisticHelper = new OptimisticHelper({ op, timeoutMs: 5 });
		const data: TestType = { id: 1 };
		optimisticHelper.run(data);

		expect(op).toHaveBeenCalledWith(data);
	});

	it('keeps track of submitted items', () => {
		const op = (item: TestType) => Promise.resolve(item);
		const optimisticHelper = new OptimisticHelper({ op, timeoutMs: 5 });
		const data: TestType = { id: 1 };
		optimisticHelper.run(data);
		expect(optimisticHelper.items).toMatchObject([{ data, state: 'optimistic' }]);
	});

	it('shows item as pending if timeout exceeds', async () => {
		const op = async (item: TestType) => {
			await sleep(20);
			return item;
		};
		const onSuccess = vi.fn();
		const optimisticHelper = new OptimisticHelper({ op, onSuccess, timeoutMs: 5 });
		const data: TestType = { id: 1 };
		optimisticHelper.run(data);
		await sleep(10);
		expect(optimisticHelper.items).toMatchObject([{ data, state: 'pending' }]);
		await sleep(15);
		expect(optimisticHelper.items).toMatchObject([]);
		expect(onSuccess).toBeCalledWith(data);
	});

	it('shows error', async () => {
		// eslint-disable-next-line @typescript-eslint/no-unused-vars
		const op = async (_item: TestType): Promise<TestType> => {
			throw new Error('I am bad');
		};
		const optimisticHelper = new OptimisticHelper({ op, timeoutMs: 5 });
		const data = { id: 1 };
		optimisticHelper.run(data);
		await sleep(6);
		expect(optimisticHelper.items).toMatchObject([{ data, state: 'error' }]);
	});
});
