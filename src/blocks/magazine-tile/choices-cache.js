export function createChoicesCache( fetchChoices ) {
	const entries = new Map();

	function entryFor( issueId ) {
		if ( ! entries.has( issueId ) ) {
			entries.set( issueId, {
				state: { choices: null, error: null, loading: false },
				listeners: new Set(),
				request: null,
			} );
		}
		return entries.get( issueId );
	}

	function update( entry, state ) {
		entry.state = state;
		entry.listeners.forEach( listener => listener( state ) );
	}

	function load( issueId, refresh = false ) {
		const entry = entryFor( issueId );
		if ( entry.request ) {
			return entry.request;
		}
		if ( ! refresh && entry.state.choices !== null && ! entry.state.error ) {
			return Promise.resolve();
		}

		entry.request = Promise.resolve()
			.then( () => fetchChoices( issueId ) )
			.then(
				choices => {
					entry.request = null;
					update( entry, { choices, error: null, loading: false } );
				},
				error => {
					entry.request = null;
					update( entry, { ...entry.state, error: error || new Error( 'Request failed' ), loading: false } );
				}
			);
		update( entry, { ...entry.state, error: null, loading: true } );
		return entry.request;
	}

	return {
		getState: issueId => entryFor( issueId ).state,
		subscribe( issueId, listener ) {
			const entry = entryFor( issueId );
			entry.listeners.add( listener );
			return () => entry.listeners.delete( listener );
		},
		load,
	};
}
