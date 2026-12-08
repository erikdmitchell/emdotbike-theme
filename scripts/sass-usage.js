/* eslint-disable no-console */
// scripts/sass-usage.js: print each src/sass file's @use/@forward/@import graph.
const fs = require( 'fs' );
const path = require( 'path' );

const root = path.resolve( 'src/sass' );
const files = fs
	.globSync( '**/*.scss', { cwd: root } )
	.map( ( file ) => path.join( root, file ) )
	.sort();

// Resolve a Sass load path the way Sass does: optional leading underscore,
// optional .scss extension, or an _index.scss inside a directory.
const resolve = ( from, url ) => {
	const base = path.resolve( path.dirname( from ), url );
	const dir = path.dirname( base );
	const name = path.basename( base, '.scss' );
	const candidates = [
		path.join( dir, `${ name }.scss` ),
		path.join( dir, `_${ name }.scss` ),
		path.join( base, '_index.scss' ),
		path.join( base, 'index.scss' ),
	];
	return candidates.find( ( file ) => fs.existsSync( file ) );
};

for ( const file of files ) {
	const source = fs.readFileSync( file, 'utf8' );
	const imports = [];
	for ( const [ , urls ] of source.matchAll(
		/^\s*@(?:use|forward|import)\s+([^;]+);/gm
	) ) {
		for ( const [ , url ] of urls.matchAll( /['"]([^'"]+)['"]/g ) ) {
			if ( url.startsWith( 'sass:' ) ) {
				continue;
			}
			const resolved = resolve( file, url );
			if ( resolved && ! imports.includes( resolved ) ) {
				imports.push( resolved );
			}
		}
	}

	console.log( `\n${ file }` );
	if ( imports.length === 0 ) {
		console.log( '  No imports.' );
	} else {
		console.log( '  Imports:' );
		imports.forEach( ( imp ) => console.log( `    - ${ imp }` ) );
	}
}
