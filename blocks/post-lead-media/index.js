(function (blocks, element, blockEditor, serverSideRender) {
  blocks.registerBlockType('stayora/post-lead-media', {
    edit: function () {
      return element.createElement('div', blockEditor.useBlockProps(),
        element.createElement(serverSideRender.default || serverSideRender, { block: 'stayora/post-lead-media' }));
    },
    save: function () { return null; }
  });
})(wp.blocks, wp.element, wp.blockEditor, wp.serverSideRender);
