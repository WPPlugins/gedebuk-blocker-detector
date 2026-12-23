/**
 * Gedebuk Blocker Detector | Admin Live Preview
 *
 * Menangani live preview pada halaman pengaturan admin.
 * Preview memakai class & CSS yang sama dengan modal frontend,
 * jadi tampilannya identik. Preview selalu tampil meskipun
 * adblocker aktif maupun tidak.
 */
(function () {
	'use strict';

	var stage = document.getElementById('gdbkbd-preview-stage');
	var overlay = document.getElementById('gdbkbd-preview-modal');

	if (!stage || !overlay) {
		return;
	}

	var box = overlay.querySelector('.gdbkbd-box');
	var titleEl = overlay.querySelector('[data-preview-target="title"]');
	var contentEl = overlay.querySelector('[data-preview-target="content"]');
	var buttonEl = overlay.querySelector('[data-preview-target="button-text"]');

	function setText(el, value) {
		if (el && value !== '') {
			el.textContent = value;
		}
	}

	// Set CSS variable, sama persis seperti yang dilakukan frontend.
	function setVar(el, name, value) {
		if (el && value !== '') {
			el.style.setProperty(name, value);
		}
	}

	// Peta field -> target preview
	var fields = document.querySelectorAll('[data-preview]');

	fields.forEach(function (field) {
		field.addEventListener('input', function () {
			var key = field.getAttribute('data-preview');
			var value = field.value;

			switch (key) {
				case 'title':
					setText(titleEl, value);
					break;
				case 'content':
					setText(contentEl, value);
					break;
				case 'button-text':
					setText(buttonEl, value);
					break;
				case 'title-color':
					setVar(titleEl, '--gdbkbd-title-color', value);
					break;
				case 'content-color':
					setVar(contentEl, '--gdbkbd-content-color', value);
					break;
				case 'button-bg':
					setVar(buttonEl, '--gdbkbd-button-bg', value);
					break;
				case 'button-text-color':
					setVar(buttonEl, '--gdbkbd-button-text-color', value);
					break;
				case 'overlay-color':
					setVar(overlay, '--gdbkbd-overlay', value);
					break;
				case 'box-bg':
					setVar(box, '--gdbkbd-box-bg', value);
					break;
				case 'box-width':
					if (box) {
						box.style.maxWidth = value !== '' ? value + 'px' : '';
					}
					break;
			}
		});
	});

	// Terapkan nilai awal dari field yang sudah tersimpan,
	// agar preview langsung sesuai tanpa harus mengubah input.
	fields.forEach(function (field) {
		field.dispatchEvent(new Event('input'));
	});

	initColorPickers();

	// Tombol donate: buka PayPal di tab baru.
	var donateBtn = document.getElementById('gdbkbd-donate-btn');
	if (donateBtn) {
		donateBtn.addEventListener('click', function () {
			window.open('https://paypal.me/DannieHerdyawan', '_blank', 'noopener,noreferrer');
		});
	}

	// Simpan pengaturan via AJAX tanpa reload halaman.
	var form = document.querySelector('form.gdbkbd-form');
	if (form && window.gdbkbdAdmin && gdbkbdAdmin.ajaxurl) {
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			showSpin();

			var submitBtn = form.querySelector('input[type="submit"], button[type="submit"]');
			if (submitBtn) {
				submitBtn.disabled = true;
			}

			var data = new URLSearchParams();
			data.append('action', 'gdbkbd_save_settings');
			data.append('nonce', gdbkbdAdmin.nonce);

			// Ubah nama field gdbkbd_settings[x] menjadi settings[x] untuk PHP.
			new FormData(form).forEach(function (value, key) {
				if (key.indexOf('gdbkbd_settings[') === 0) {
					data.append('settings[' + key.slice(16, -1) + ']', value);
				}
			});

			fetch(gdbkbdAdmin.ajaxurl, {
				method: 'POST',
				credentials: 'same-origin',
				body: data
			})
				.then(function (res) { return res.json(); })
				.then(function (res) {
					showNotice(
						res && res.success,
						res && res.data && res.data.message ? res.data.message : ''
					);
				})
				.catch(function () {
					showNotice(false, '');
				})
				.finally(function () {
					hideSpin();
					if (submitBtn) {
						submitBtn.disabled = false;
					}
				});
		});
	}

	// Modal loading spinner saat request AJAX berjalan.
	var spinOverlay = null;
	function getSpinOverlay() {
		if (spinOverlay) {
			return spinOverlay;
		}
		var o = document.createElement('div');
		o.className = 'gdbkbd-spin-overlay';
		o.innerHTML = '<div class="gdbkbd-spin-box"><div class="gdbkbd-spin"></div><div class="gdbkbd-spin-txt">Saving...</div></div>';
		document.body.appendChild(o);
		spinOverlay = o;
		return o;
	}
	function showSpin() {
		getSpinOverlay().classList.add('gdbkbd-spin-show');
	}
	function hideSpin() {
		if (spinOverlay) {
			spinOverlay.classList.remove('gdbkbd-spin-show');
		}
	}

	// ---------------- Notice hasil simpan ----------------

	// Tampilkan notice dengan tombol X (sama seperti Gedebuk Shortlink Manager).
	function showNotice(ok, message) {
		var note = document.getElementById('gdbkbd-notice');
		if (!note) {
			return;
		}

		note.hidden = false;
		note.classList.remove('is-error', 'is-hiding');
		note.classList.toggle('is-error', !ok);
		note.innerHTML = '';

		var text = document.createElement('span');
		text.className = 'gdbkbd-notice-text';
		text.textContent = message || (ok ? 'Settings saved.' : 'Failed to save settings.');
		note.appendChild(text);

		var close = document.createElement('button');
		close.type = 'button';
		close.className = 'gdbkbd-notice-close';
		close.setAttribute('aria-label', 'Close');
		close.innerHTML = '<span class="screen-reader-text">Close</span>';
		close.addEventListener('click', hideNotice);
		note.appendChild(close);
	}

	// Fade out lalu sembunyikan notice.
	function hideNotice() {
		var note = document.getElementById('gdbkbd-notice');
		if (!note || note.hidden) {
			return;
		}

		note.classList.add('is-hiding');
		window.setTimeout(function () {
			note.hidden = true;
			note.classList.remove('is-hiding');
		}, 320);
	}

})();

/**
 * Inisialisasi Spectrum pada setiap field warna (sama seperti Gedebuk Shortlink Manager).
 * Field overlay memakai alpha.
 */
function initColorPickers() {
	if (!window.jQuery || !jQuery.fn.spectrum) {
		return;
	}

	var palette = [
		['#000', '#444', '#666', '#999', '#ccc', '#eee', '#f3f3f3', '#fff'],
		['#f00', '#f90', '#ff0', '#0f0', '#0ff', '#00f', '#90f', '#f0f'],
		['#f4cccc', '#fce5cd', '#fff2cc', '#d9ead3', '#d0e0e3', '#cfe2f3', '#d9d2e9', '#ead1dc'],
		['#ea9999', '#f9cb9c', '#ffe599', '#b6d7a8', '#a2c4c9', '#9fc5e8', '#b4a7d6', '#d5a6bd'],
		['#e06666', '#f6b26b', '#ffd966', '#93c47d', '#76a5af', '#6fa8dc', '#8e7cc3', '#c27ba0'],
		['#c00', '#e69138', '#f1c232', '#6aa84f', '#45818e', '#3d85c6', '#674ea7', '#a64d79'],
		['#900', '#b45f06', '#bf9000', '#38761d', '#134f5c', '#0b5394', '#351c75', '#741b47'],
		['#600', '#783f04', '#7f6000', '#274e13', '#0c343d', '#073763', '#20124d', '#4c1130']
	];

	function spectrumOptions(opts) {
		var format = (opts && opts.format) || function (color) { return color.toHexString(); };

		return jQuery.extend({
			showInput: true,
			showButtons: false,
			allowEmpty: true,
			showInitial: true,
			showPalette: true,
			palette: palette,
			change: function (color) {
				var el = this;
				el.value = color ? format(color) : '';
				el.dispatchEvent(new Event('input', { bubbles: true }));
				el.dispatchEvent(new Event('change', { bubbles: true }));
			},
			move: function (color) {
				var el = this;
				el.value = color ? format(color) : '';
				el.dispatchEvent(new Event('input', { bubbles: true }));
				el.dispatchEvent(new Event('change', { bubbles: true }));
			}
		}, opts || {});
	}

	jQuery('.gdbkbd-color-input').each(function () {
		var $input = jQuery(this);
		var isAlpha = $input.attr('id') === 'gdbkbd-overlay-color';

		$input.spectrum(spectrumOptions(isAlpha ? {
			preferredFormat: 'rgba',
			showAlpha: true,
			format: function (color) { return color.toRgbString(); }
		} : { preferredFormat: 'hex' }));
	});
}
