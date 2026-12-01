(function (blocks, element, editor, components, i18n) {
 'use strict';
 const el=element.createElement, t=function(s){return i18n.__(s,'stayora-theme');};
 const attrs={locationName:{type:'string',default:'Stayora'},latitude:{type:'number',default:32.8955},longitude:{type:'number',default:13.1995},mapHeight:{type:'number',default:441},buttonText:{type:'string',default:'Open in Google Maps'}};
 function mapProps(a){return {className:'stayora-leaflet-map',style:{height:a.mapHeight+'px'},'data-latitude':a.latitude,'data-longitude':a.longitude,'data-location-name':a.locationName,'data-button-text':a.buttonText,role:'region','aria-label':a.locationName+' location map'};}
 blocks.registerBlockType('stayora/location-map',{
  apiVersion:3,title:t('Stayora Location Map'),category:'widgets',icon:'location-alt',attributes:attrs,supports:{html:false,align:['wide','full']},
  edit:function(props){
   const a=props.attributes, ref=element.useRef(null);
   element.useEffect(function(){return window.stayoraCreateLocationMap(ref.current,a);},[a.locationName,a.latitude,a.longitude,a.buttonText]);
   function text(label,key){return el(components.TextControl,{label:t(label),value:a[key],onChange:function(v){props.setAttributes({[key]:v});}});}
   function number(label,key,min,max){return el(components.TextControl,{label:t(label),type:'number',step:key==='mapHeight'?1:'any',min:min,max:max,value:a[key],onChange:function(v){if(v.trim()==='')return;const n=Number(v);if(Number.isFinite(n))props.setAttributes({[key]:Math.min(max,Math.max(min,n))});}});}
   return el(element.Fragment,null,
    el(editor.InspectorControls,null,el(components.PanelBody,{title:t('Location map settings')},text('Location name','locationName'),number('Latitude','latitude',-90,90),number('Longitude','longitude',-180,180),number('Map height (px)','mapHeight',160,1600),text('Button text','buttonText'))),
    el('div',editor.useBlockProps(),el('div',Object.assign(mapProps(a),{ref:ref})))
   );
  },
  save:function(props){const a=props.attributes;return el('div',editor.useBlockProps.save(),el('div',mapProps(a)),el('a',{className:'stayora-map-fallback',href:'https://www.google.com/maps/search/?api=1&query='+encodeURIComponent(a.latitude+','+a.longitude),target:'_blank',rel:'noopener noreferrer'},a.locationName+' — '+a.buttonText));}
 });
})(window.wp.blocks,window.wp.element,window.wp.blockEditor,window.wp.components,window.wp.i18n);
