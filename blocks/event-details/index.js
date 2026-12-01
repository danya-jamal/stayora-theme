(function (blocks, element, blockEditor, serverSideRender, i18n) {
	'use strict';
	var el = element.createElement;
	var Preview = serverSideRender.default || serverSideRender;
	blocks.registerBlockType('stayora/event-details', {
		apiVersion: 3,
		title: i18n.__('Event details', 'stayora-theme'),
		category: 'theme',
		icon: 'calendar-alt',
		usesContext: ['postId', 'postType'],
		supports: { html: false, multiple: false, inserter: false },
		edit: function (props) {
			return el('div', blockEditor.useBlockProps(), props.context.postId
				? el(Preview, { block: 'stayora/event-details', attributes: props.attributes, urlQueryArgs: { post_id: props.context.postId } })
				: el('p', null, i18n.__('Event details come from each published Event: its content, small image gallery, schedule and contact link.', 'stayora-theme')));
		},
		save: function () { return null; }
	});
})(window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.serverSideRender, window.wp.i18n);
