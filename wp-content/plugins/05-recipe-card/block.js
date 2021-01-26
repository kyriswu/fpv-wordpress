( function( blocks, element, blockEditor, data ) {
    var el = element.createElement;
    var useBlockProps = blockEditor.useBlockProps;
console.log(data)
    var blockStyle = {
        backgroundColor: '#900',
        color: '#fff',
        padding: '20px',
    };

    blocks.registerBlockType( 'gutenberg-block/fpv', {
        apiVersion: 2,
        title: 'Example: Basic',
        icon: 'universal-access-alt',
        category: 'design',
        example: {},
        edit: function() {
            var blockProps = useBlockProps( { style: blockStyle } );
            return el(
                'p',
                blockProps,
                'Hello World, step 1 (from the editor).'
            );
        },
        save: function() {
            var blockProps = useBlockProps.save( { style: blockStyle } );
            return el(
                'p',
                blockProps,
                'Hello World, step 1 (from the frontend).'
            );
        },
    } );
}(
    window.wp.blocks,
    window.wp.element,
    window.wp.blockEditor,
	window.wp.data
) );