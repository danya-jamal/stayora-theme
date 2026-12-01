(function (blocks, i18n) {
	'use strict';
	if (!blocks.registerBlockBindingsSource) return;

	blocks.registerBlockBindingsSource({
		name: 'stayora/service-icon',
		label: i18n.__('ACF Service Icon', 'stayora-theme'),
		usesContext: ['postId', 'postType'],
		getValues: function ({ select, context, bindings }) {
			if (!bindings.url || bindings.url.args?.key !== 'service_icon') return {};
			if (context.postType !== 'stayora_service' || !context.postId) return { url: '' };

			const core = select('core');
			// The resolver fetches each Query Loop post; edited values take precedence.
			const saved = core.getEntityRecord('postType', context.postType, context.postId);
			const record = core.getEditedEntityRecord('postType', context.postType, context.postId) || saved;
			if (!record) return {};

			const rawId = record.meta?.service_icon;
			if (typeof rawId !== 'number' && typeof rawId !== 'string') return { url: '' };
			if (!/^\d+$/.test(String(rawId))) return { url: '' };
			const attachmentId = Number(rawId);
			if (!Number.isSafeInteger(attachmentId) || attachmentId <= 0) return { url: '' };

			const media = core.getMedia(attachmentId);
			if (!media) return {};
			return { url: media.source_url || '' };
		},
		// Change the icon in Services → Service Icon, rather than replacing the binding.
		canUserEditValue: function () { return false; }
	});
})(window.wp.blocks, window.wp.i18n);
