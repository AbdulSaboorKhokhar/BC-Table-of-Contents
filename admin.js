/* Brooklyn Click Table of Contents v1.0.3 - admin settings + live preview */
(function ($) {
  'use strict';

  var i18n = window.bctocAdmin || {};
  var sample = [
    { text: 'What Is a Table of Contents?', level: 2, minutes: 1, tag: 'Learn' },
    { text: 'Why Readers Skip Long Articles', level: 2, minutes: 4, tag: '' },
    { text: 'How Jump Links Help Google', level: 2, minutes: 2, tag: '' },
    { text: 'Common Mistakes to Avoid', level: 2, minutes: 3, tag: 'Fix' },
    { text: 'Too Many Headings', level: 3, minutes: 1, tag: '' },
    { text: 'Best Settings for Blogs', level: 2, minutes: 5, tag: '' },
    { text: 'Frequently Asked Questions', level: 2, minutes: 2, tag: 'Check' },
    { text: 'Final Verdict', level: 2, minutes: 2, tag: 'Finish' }
  ];
  var doneUpTo = 1; // Sections 1-2 done in the preview, section 3 is Now.
  var currentIndex = 2;

  function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, function (ch) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[ch];
    });
  }

  function settingValue(key) {
    var $field = $('[data-bctoc-setting="' + key + '"]');
    if (!$field.length) {
      return '';
    }
    if ($field.attr('type') === 'radio') {
      return $('[data-bctoc-setting="' + key + '"]:checked').val() || '';
    }
    if ($field.attr('type') === 'checkbox') {
      return $field.is(':checked') ? '1' : '0';
    }
    return $field.val();
  }

  function renderPreview() {
    var style = settingValue('style') || 'journey';
    var accent = settingValue('accent') || '#7c3aed';
    var fontSize = parseInt(settingValue('font_size'), 10) || 16;
    var radius = parseInt(settingValue('radius'), 10);
    if (isNaN(radius)) {
      radius = 16;
    }
    var title = style === 'journey'
      ? (settingValue('journey_title') || 'Your Reading Journey')
      : (settingValue('title') || 'In This Article');
    var showCount = settingValue('show_count') === '1';
    var showTime = settingValue('show_time') === '1';
    var showTags = settingValue('show_tags') === '1';
    var flat = settingValue('sequence') === 'flat';
    var startCollapsed = settingValue('start_collapsed') === '1';
    var totalMinutes = sample.reduce(function (sum, item) { return sum + item.minutes; }, 0);
    var doneCount = doneUpTo + 1;
    var pct = Math.round((doneCount / sample.length) * 100);

    var html = '<nav class="bctoc-container bctoc-style-' + escapeHtml(style) + '"'
      + ' style="--bctoc-accent:' + escapeHtml(accent) + ';--bctoc-font-size:' + fontSize + 'px;--bctoc-radius:' + radius + 'px;"'
      + ' aria-label="' + escapeHtml(title) + '">';
    html += '<div class="bctoc-header"><span class="bctoc-title">' + escapeHtml(title) + '</span>';
    if (showCount) {
      html += ' <span class="bctoc-count">' + (flat ? sample.length : sample.filter(function (i) { return i.level === 2; }).length) + ' ' + escapeHtml(i18n.sections || 'sections') + '</span>';
    }
    html += '<button type="button" class="bctoc-toggle" aria-expanded="' + (startCollapsed ? 'false' : 'true') + '"'
      + ' aria-controls="bctoc-preview-list"><span class="bctoc-chevron" aria-hidden="true"></span></button></div>';

    if (showTime && (style === 'journey' || style === 'lesson')) {
      html += '<p class="bctoc-sub">' + escapeHtml(i18n.about || 'about') + ' ' + totalMinutes + ' '
        + escapeHtml(i18n.totalSuffix || 'min in total, section by section.') + '</p>';
    }
    if (style === 'problem') {
      html += '<p class="bctoc-sub">' + escapeHtml(i18n.problemText || 'What is your problem? Find it below, then jump straight to the fix.') + '</p>';
    }
    if (style === 'progress') {
      var progressText = (i18n.progressText || 'You are %1$s%% through — %2$s of %3$s sections done')
        .replace('%1$s', String(pct)).replace('%2$s', String(doneCount)).replace('%3$s', String(sample.length));
      html += '<div class="bctoc-progress"><div class="bctoc-progress-fill" style="width:' + pct + '%"></div></div>'
        + '<p class="bctoc-progress-text">' + escapeHtml(progressText) + '</p>';
    }

    html += '<ol class="bctoc-list" id="bctoc-preview-list"' + (startCollapsed ? ' hidden' : '') + '>';
    var station = 0;
    var sub = 0;
    sample.forEach(function (item, index) {
      var num;
      if (flat) {
        num = ('0' + (index + 1)).slice(-2);
      } else if (item.level === 2) {
        station++;
        sub = 0;
        num = ('0' + station).slice(-2);
      } else {
        sub++;
        num = station + '.' + sub;
      }
      var classes = 'bctoc-item bctoc-level-' + item.level
        + (!flat && item.level > 2 ? ' bctoc-item-sub' : '')
        + (index <= doneUpTo ? ' is-done' : '')
        + (index === currentIndex ? ' is-current' : '');
      html += '<li class="' + classes + '"' + (!flat && item.level > 2 ? ' style="margin-inline-start:46px"' : '') + '><a href="#" data-preview-index="' + index + '">'
        + '<span class="bctoc-num" aria-hidden="true">' + num + '</span>'
        + '<span class="bctoc-item-text"><span class="bctoc-item-title">' + escapeHtml(item.text) + '</span>'
        + ' <span class="bctoc-now">' + escapeHtml(i18n.now || 'Now') + '</span>';
      if ((showTags && item.tag) || showTime) {
        html += '<span class="bctoc-item-meta">';
        if (showTags && item.tag) {
          html += '<span class="bctoc-tag">' + escapeHtml(item.tag) + '</span>';
        }
        if (showTime) {
          html += '<span class="bctoc-time">' + escapeHtml(i18n.about || 'about') + ' ' + item.minutes + ' '
            + escapeHtml(i18n.min || 'min') + '</span>';
        }
        html += '</span>';
      }
      html += '</span></a></li>';
    });
    html += '</ol></nav>';

    $('#bctoc-live-preview').html(html);
  }

  $(function () {
    // Tabs, with arrow-key support.
    var $tabs = $('.bctoc-tab');
    function activateTab($tab) {
      $tabs.removeClass('is-active').attr('aria-selected', 'false');
      $tab.addClass('is-active').attr('aria-selected', 'true');
      $('.bctoc-panel').removeClass('is-active').attr('hidden', '');
      $('#bctoc-panel-' + $tab.data('tab')).addClass('is-active').removeAttr('hidden');
    }
    $tabs.on('click', function () {
      activateTab($(this));
    });
    $tabs.on('keydown', function (event) {
      if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') {
        return;
      }
      event.preventDefault();
      var index = $tabs.index(this);
      var next = event.key === 'ArrowRight'
        ? (index + 1) % $tabs.length
        : (index - 1 + $tabs.length) % $tabs.length;
      activateTab($tabs.eq(next));
      $tabs.eq(next).focus();
    });

    // Style cards.
    $('.bctoc-style-card input[type="radio"]').on('change', function () {
      var name = $(this).attr('name');
      $('.bctoc-style-card input[name="' + name + '"]').closest('.bctoc-style-card').removeClass('is-selected');
      $(this).closest('.bctoc-style-card').addClass('is-selected');
      renderPreview();
    });

    // Every preview-bound control re-renders the preview.
    $(document).on('input change', '[data-bctoc-output]', function () {
      var out = document.getElementById($(this).data('bctoc-output'));
      if (out) {
        out.textContent = $(this).val() + ($(this).data('bctoc-suffix') || '');
      }
      var design = $(this).closest('[data-bctoc-customize-for]').data('bctoc-customize-for');
      if (design) {
        $('input[name="bctoc_settings[floating_style]"][value="' + design + '"]').prop('checked', true).trigger('change');
      }
    });
    $(document).on('change', 'input[name="bctoc_settings[ribbon_color]"]', function () {
      $('input[name="bctoc_settings[floating_style]"][value="ribbon"]').prop('checked', true).trigger('change');
    });
    $(document).on('change', '[data-bctoc-setting="show_preview"]', function () {
      $('.bctoc-admin-layout').toggleClass('bctoc-no-preview', !$(this).is(':checked'));
    });
    $(document).on('click', '.bctoc-copy-shortcode', function () {
      var text = '[brooklyn_click_table_of_contents]';
      var $btn = $(this);
      function done() {
        var old = $btn.text();
        $btn.text('Copied');
        setTimeout(function () { $btn.text(old); }, 1600);
      }
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(done, done);
      } else {
        var ta = document.createElement('textarea');
        ta.value = text;
        document.body.appendChild(ta);
        ta.select();
        try { document.execCommand('copy'); } catch (e) {}
        document.body.removeChild(ta);
        done();
      }
    });
    $(document).on('input change', '[data-bctoc-setting]', function () {
      var key = $(this).data('bctoc-setting');
      if (key === 'font_size') {
        $('#bctoc-font-size-out').text($(this).val() + 'px');
      }
      if (key === 'radius') {
        $('#bctoc-radius-out').text($(this).val() + 'px');
      }
      renderPreview();
    });

    // Accent colour picker.
    if ($.fn.wpColorPicker) {
      $('.bctoc-color-field').wpColorPicker({
        change: function (event, ui) {
          $(this).val(ui.color.toString());
          renderPreview();
        },
        clear: function () {
          renderPreview();
        }
      });
    }

    // Preview interactions: click a section, collapse, phone width.
    $('#bctoc-live-preview').on('click', 'a[data-preview-index]', function (event) {
      event.preventDefault();
      var index = parseInt($(this).data('preview-index'), 10);
      if (index > doneUpTo) {
        doneUpTo = index;
      }
      currentIndex = index;
      renderPreview();
    });
    $('#bctoc-live-preview').on('click', '.bctoc-toggle', function () {
      var expanded = $(this).attr('aria-expanded') === 'true';
      $(this).attr('aria-expanded', expanded ? 'false' : 'true');
      $('#bctoc-preview-list').prop('hidden', expanded);
    });
    $('.bctoc-preview-toggle button').on('click', function () {
      $('.bctoc-preview-toggle button').removeClass('is-active');
      $(this).addClass('is-active');
      $('#bctoc-preview-stage').toggleClass('is-phone', $(this).data('preview-width') === 'phone');
    });

    $('#bctoc-reset-btn').on('click', function () {
      return window.confirm(i18n.resetConfirm || 'Reset all settings to defaults?');
    });
    $('#bctoc-import-btn').on('click', function () {
      return window.confirm(i18n.importConfirm || 'Replace your current settings with the imported ones?');
    });

    renderPreview();
  });
})(jQuery);
