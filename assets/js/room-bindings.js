(function (blocks, i18n) {
	'use strict';
	if (!blocks.registerBlockBindingsSource) return;
	blocks.registerBlockBindingsSource({
		name: 'stayora/room', label: i18n.__('ACF Room details', 'stayora-theme'), usesContext: ['postId', 'postType'],
		getValues: function ({ select, context, bindings }) {
			if (context.postType !== 'rooms' || !context.postId) return {};
			const core = select('core');
			const saved = core.getEntityRecord('postType', 'rooms', context.postId);
			const record = core.getEditedEntityRecord('postType', 'rooms', context.postId) || saved;
			if (!record) return {};
			const meta = record.meta || {}, values = {};
			Object.entries(bindings).forEach(([attribute, binding]) => {
				const key = binding.args?.key, raw = meta[key];
				if (attribute === 'url' && ['room_area_icon','room_bed_icon','room_guests_icon'].includes(key)) { const id = Number(raw); if (!Number.isSafeInteger(id) || id <= 0) { values.url = ''; return; } const media = core.getMedia(id); if (media) values.url = media.source_url || ''; return; }
				if (attribute === 'url' && key === 'permalink') { values.url = record.link || ''; return; }
				if (attribute !== 'content') return;
				if (key === 'room_price') values.content = raw == null ? '' : String(raw);
				if (key === 'room_area') values.content = Number(raw) > 0 ? Math.floor(Number(raw)) + ' ft²' : '';
				if (key === 'room_guests') values.content = Number(raw) > 0 ? Math.floor(Number(raw)) + (Number(raw) === 1 ? ' Guest' : ' Guests') : '';
				if (key === 'room_bed' || key === 'room_beds_short') {
					const full = String(raw || '');
					const description = key === 'room_beds_short' ? String(meta.room_bed || '') : full;
					const counts = [...description.matchAll(/(?:^|[+,;&\/]|\band\b)\s*(\d+)\s+/gi)];
					const firstNumber = description.match(/\b(\d+)\b/);
					const count = counts.reduce((sum, match) => sum + Number(match[1]), 0) || Number(firstNumber?.[1] || 0) || (/\b(?:king|queen|double|full|twin|single|sofa|bunk)\b/i.test(description) ? 1 : 0);
					values.content = key === 'room_beds_short' || binding.args?.format === 'count' ? (count ? count + (count === 1 ? ' Bed' : ' Beds') : '') : full;
				}

			});
			return values;
		},
		canUserEditValue: function () { return false; }
	});
})(window.wp.blocks, window.wp.i18n);
