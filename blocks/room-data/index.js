(function (blocks, element, editor, components, serverSideRender) {
	'use strict';
	const el = element.createElement, Preview = serverSideRender.default || serverSideRender;
	blocks.registerBlockType('stayora/room-data', {
		edit: function (props) {
			return el(element.Fragment, null,
				el(editor.InspectorControls, null, el(components.PanelBody, { title: 'Room data' }, el(components.SelectControl, { label: 'Display', value: props.attributes.view, options: [{ label: 'Gallery', value: 'gallery' }, { label: 'Hero triptych (first three photos)', value: 'hero-gallery' }, { label: 'Hero excerpt', value: 'hero-excerpt' }, { label: 'Amenities', value: 'amenities' }, { label: 'FAQs', value: 'faqs' }, { label: 'Location', value: 'location' }], onChange: view => props.setAttributes({ view }) }), el('p', null, 'Edit photos, amenities and FAQs in this Room’s ACF fields.'))),
				el('div', editor.useBlockProps(), props.context.postId ? el(Preview, { block: 'stayora/room-data', attributes: props.attributes, urlQueryArgs: { post_id: props.context.postId } }) : el('p', null, 'The current room’s ' + props.attributes.view + ' will appear here.'))
			);
		}, save: function () { return null; }
	});
})(window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.serverSideRender);
