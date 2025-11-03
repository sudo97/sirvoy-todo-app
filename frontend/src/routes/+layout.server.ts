import { BACKEND_URL } from '$env/static/private';
import type { LayoutServerLoad } from './$types.js';

export const load: LayoutServerLoad = async ({ cookies, fetch }) => {
	let author_id = cookies.get('author_id');

	// If no author_id cookie exists, get a new one
	if (!author_id) {
		try {
			const authResponse = await fetch(`${BACKEND_URL}/author-id/new`);

			if (!authResponse.ok) {
				throw new Error(
					`Failed to get author ID: ${authResponse.status} ${authResponse.statusText}`
				);
			}

			const authData = await authResponse.json();
			author_id = authData.author_id as string;

			cookies.set('author_id', author_id, {
				path: '/',
				httpOnly: true,
				secure: process.env.NODE_ENV === 'production',
				sameSite: 'lax',
				maxAge: 60 * 60 * 24 * 365
			});
			// eslint-disable-next-line @typescript-eslint/no-explicit-any
		} catch (error: any) {
			console.error('ERROR in auth fetch:', error);
			return {
				status: 500,
				error: 'Failed to initialize user session: ' + error.message
			};
		}
	}

	// Now fetch todos with the author_id
	try {
		const todosResponse = await fetch(`${BACKEND_URL}/todos`, {
			headers: {
				'X-Author-Id': author_id
			}
		});

		let todos = [];
		if (todosResponse.ok) {
			todos = await todosResponse.json();
		}
		return {
			author_id,
			todos
		};

		// eslint-disable-next-line @typescript-eslint/no-explicit-any
	} catch (error: any) {
		console.error('ERROR in todos fetch:', error);
		console.error('Error details:', {
			name: error.name,
			message: error.message,
			stack: error.stack
		});
		return {
			author_id,
			todos: [],
			error: 'Failed to fetch todos: ' + error.message
		};
	}
};
