(function (blocks, element, editor, serverSideRender) {
	'use strict';
	const el = element.createElement, Preview = serverSideRender.default || serverSideRender;
	blocks.registerBlockType('stayora/room-card', {
		edit: function (props) {
			const postId = props.context.postId;
			return el('div', editor.useBlockProps(), postId
				? el(Preview, { block: 'stayora/room-card', attributes: props.attributes, urlQueryArgs: { post_id: postId } })
				: el('p', null, 'Each room card will appear here.'));
		},
		save: function () { return null; }
	});
})(window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.serverSideRender);
