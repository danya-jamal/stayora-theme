<?php
/** Matching browser/server rules for the Stayora Contact Form 7 form. */
defined( 'ABSPATH' ) || exit;
function stayora_is_contact_form() {
 $form = WPCF7_ContactForm::get_current();
 return $form && 157 === (int) $form->id();
}
function stayora_contact_error( $name, $value ) {
 if ( ! is_string( $value ) ) return __( 'Please enter a valid value.', 'stayora-theme' );
 $value = preg_replace('/^\s+|\s+$/u', '', $value);
 $length = function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : preg_match_all('/./us', $value);
 if ( in_array($name, array('first-name','last-name','your-name'), true) && ! preg_match('/^[\p{L}\s]{2,50}$/u', $value) ) return __( 'Use letters and spaces only, between 2 and 50 characters.', 'stayora-theme' );
 if ( 'your-phone' === $name && ! preg_match('/^09[1-5][0-9]{7}$/', $value) ) return __( 'Enter 10 digits starting with 091, 092, 093, 094 or 095.', 'stayora-theme' );
 if ( 'your-email' === $name && ! preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/u', $value) ) return __( 'Enter a valid email address.', 'stayora-theme' );
 if ( in_array($name, array('your-subject','subject'), true) && ($length < 3 || $length > 100) ) return __( 'Enter a subject between 3 and 100 characters.', 'stayora-theme' );
 if ( 'your-message' === $name && ($length < 10 || $length > 1000) ) return __( 'Enter a message between 10 and 1000 characters.', 'stayora-theme' );
 return '';
}
add_filter('wpcf7_posted_data', function($data){
 if(stayora_is_contact_form()) foreach(array('first-name','last-name','your-name','your-email','your-phone','your-subject','subject','your-message') as $name) {
  if(isset($data[$name]) && is_string($data[$name])) $data[$name]=preg_replace('/^\s+|\s+$/u','',$data[$name]);
 }
 return $data;
});
foreach(array('text','text*','email','email*','tel','tel*','textarea','textarea*') as $type) {
 add_filter('wpcf7_validate_'.$type,function($result,$tag){
  if(!stayora_is_contact_form())return $result;
  $submission=WPCF7_Submission::get_instance();
  $value=$submission ? $submission->get_posted_data($tag->name) : '';
  $error=stayora_contact_error($tag->name,$value??'');
  if($error)$result->invalidate($tag,$error);
  return $result;
 },9,2);
}
add_filter('wpcf7_form_elements',function($html){
 if(!stayora_is_contact_form())return $html;
 $p=new WP_HTML_Tag_Processor($html);
 while($p->next_tag()){
  $name=$p->get_attribute('name');
  if('your-phone'===$name){$p->set_attribute('inputmode','numeric');$p->set_attribute('maxlength','10');$p->set_attribute('minlength','10');$p->set_attribute('pattern','09[1-5][0-9]{7}');$p->set_attribute('aria-required','true');}
  if(in_array($name,array('first-name','last-name','your-name'),true)){$p->set_attribute('maxlength','50');$p->set_attribute('minlength','2');}
  if(in_array($name,array('your-subject','subject'),true)){$p->set_attribute('maxlength','100');$p->set_attribute('minlength','3');}
  if('your-message'===$name){$p->set_attribute('maxlength','1000');$p->set_attribute('minlength','10');}
 }
 return $p->get_updated_html();
});
add_action('wp_enqueue_scripts',function(){
 if(is_page('contact'))wp_enqueue_script('stayora-contact-validation',get_theme_file_uri('assets/js/contact-validation.js'),array(),(string)filemtime(get_theme_file_path('assets/js/contact-validation.js')),true);
});
