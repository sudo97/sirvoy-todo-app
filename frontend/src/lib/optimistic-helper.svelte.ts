export class OptimisticHelper<T, Res> {
	items = $state<
		Array<{
			id: number;
			data: T;
			state: 'optimistic' | 'pending' | 'error';
		}>
	>([]);

	readonly op: (item: T) => Promise<Res>;
	readonly timeoutMs: number;
	readonly onSuccess?: (item: Res) => void;

	constructor({
		op,
		timeoutMs,
		onSuccess
	}: {
		op: (item: T) => Promise<Res>;
		timeoutMs: number;
		onSuccess?: (item: Res) => void;
	}) {
		this.op = op;
		this.timeoutMs = timeoutMs;
		this.onSuccess = onSuccess;
	}

	run(data: T) {
		const id = Date.now();
		this.items.push({ id, data, state: 'optimistic' });
		const timeout = setTimeout(() => {
			this.items = this.items.map((item) =>
				item.id === id ? { ...item, state: 'pending' } : item
			);
		}, this.timeoutMs);

		(async () => {
			try {
				const newData = await this.op(data);
				this.items = this.items.filter((item) => item.id !== id);
				this.onSuccess?.(newData);
			} catch {
				clearTimeout(timeout);
				this.items = this.items.map((item) =>
					item.id === id ? { ...item, state: 'error' } : item
				);
			}
		})();
	}
}
