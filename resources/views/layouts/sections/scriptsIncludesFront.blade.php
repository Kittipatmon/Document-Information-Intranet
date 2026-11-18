@php
  use Illuminate\Support\Facades\Vite;

  // Get primary color - first from cookie, then from config
  $primaryColor = isset($_COOKIE['front-primaryColor']) ? $_COOKIE['front-primaryColor'] : $configData['color'] ?? null;
@endphp
<!-- laravel style -->
@vite(['resources/assets/vendor/js/helpers.js'])
<!-- beautify ignore:start -->
@if ($configData['hasCustomizer'])
<!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
  <!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
  @vite(['resources/assets/vendor/js/template-customizer.js'])
@endif

  <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
@vite(['resources/assets/js/front-config.js'])

@if ($configData['hasCustomizer'])
<script type="module">
  function initCustomizer(retries = 20) {
    if (window.TemplateCustomizer) {
      if (window.TemplateCustomizer.LANGUAGES && !window.TemplateCustomizer.LANGUAGES['th']) {
        window.TemplateCustomizer.LANGUAGES['th'] = {
          panel_header: 'Template Customizer',
          panel_sub_header: 'Customize and preview in real time',
          theming_header: 'Theming',
          color_label: 'Primary Color',
          theme_label: 'Theme',
          skin_label: 'Skins',
          semiDark_label: 'Semi Dark',
          layout_header: 'Layout',
          layout_label: 'Menu (Navigation)',
          layout_header_label: 'Header Types',
          content_label: 'Content',
          layout_navbar_label: 'Navbar Type',
          direction_label: 'Direction'
        };
      }

      try {
        const currentLocale = '{{ app()->getLocale() }}';
        const customizerLang = (window.TemplateCustomizer.LANGUAGES && window.TemplateCustomizer.LANGUAGES[currentLocale])
          ? currentLocale
          : 'en';

        window.templateCustomizer = new TemplateCustomizer({
          defaultTextDir: "{{ $configData['textDirection'] }}",
          @if ($primaryColor)
            defaultPrimaryColor: "{{ $primaryColor }}",
          @endif
          defaultTheme: "{{ $configData['themeOpt'] }}",
          defaultContentLayout: "{{ $configData['contentLayout'] ?? 'compact' }}",
          defaultShowDropdownOnHover: {{ $configData['showDropdownOnHover'] ? 'true' : 'false' }},
          displayCustomizer: {{ $configData['displayCustomizer'] ? 'true' : 'false' }},
          lang: customizerLang,
          'controls': <?php echo json_encode(['color', 'theme', 'rtl']); ?>,
        });

        // Ensure color is applied on page load
        @if ($primaryColor)
          if (window.Helpers && typeof window.Helpers.setColor === 'function') {
            window.Helpers.setColor("{{ $primaryColor }}", true);
          }
        @endif
      } catch (error) {
        console.warn('Template customizer initialization error:', error);
      }
    } else if (retries > 0) {
      setTimeout(() => initCustomizer(retries - 1), 50);
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => initCustomizer());
  } else {
    initCustomizer();
  }
</script>
@endif
