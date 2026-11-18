import jQuery from 'jquery/dist/jquery';

const $ = window.jQuery || jQuery;
try {
  if (!window.jQuery) {
    window.jQuery = window.$ = jQuery;
  } else {
    window.$ = window.jQuery;
  }
} catch (e) {}

export { jQuery, $ };
