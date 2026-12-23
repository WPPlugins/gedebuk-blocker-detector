/**
 * Gedebuk Blocker Detector | Frontend Modal
 *
 * Mendeteksi pemakaian adblocker lewat elemen umpan (bait) yang
 * umumnya diblokir oleh filter list, lalu menampilkan modal peringatan.
 * Seluruh markup modal dibuat dinamis via JS sehingga tidak ada
 * elemen modal di source HTML yang bisa dihapus manual.
 */
(function () {
	'use strict';

	var cfg = window.gdbkbdCfg;

	// Jangan jalan jika konfigurasi tidak ada.
	if (!cfg || typeof cfg !== 'object') {
		return;
	}

	// ---- Nama class dirakit runtime agar tidak tampil utuh di source ----
	var P = 'gdbkbd-'; // prefix wajib, tetap konsisten dengan CSS

	var CLS_OVERLAY  = P + 'overlay';
	var CLS_BOX      = P + 'box';
	var CLS_TITLE    = P + 'title';
	var CLS_CONTENT  = P + 'content';
	var CLS_BUTTON   = P + 'button';

	var state = {
		shown: false,
		overlay: null
	};

	// ---- Deteksi adblocker ----
	// Beberapa umpan dengan class berbeda: kalau salah satu class
	// tidak ada di filter list, umpan lain tetap menangkap blokir.
	var BAIT_CLASSES = [
		['ad', 'sbox'].join('') + ' ' + ['ad-', 'banner'].join('') + ' ' + ['ads', 'by', 'google'].join('') + ' ' + ['ad-', 'slot'].join(''),
		['ad-', 'banner'].join('') + ' ' + ['ad', 's', 'lot'].join('') + ' ' + ['text', 'ad', 's'].join('') + ' ' + ['banner-', 'ad', 's'].join(''),
		['ad-', 'zone'].join('') + ' ' + ['ads', '-placement'].join('') + ' ' + ['ad-', 'container'].join('') + ' ' + ['ad-', 'vert', 'ical'].join(''),
		['ad', 'box'].join('') + ' ' + ['ad', 'sense'].join('') + ' ' + ['spon', 'sored'].join('') + ' ' + ['ad', '-', 'sky', 'scraper'].join('')
	];

	function createBaits() {
		var baits = [];
		for (var i = 0; i < BAIT_CLASSES.length; i++) {
			var bait = document.createElement('div');
			bait.className = BAIT_CLASSES[i];
			// Id berawalan "ad-" ikut terjangkau rule generik [id^="ad-"]
			// di filter list blocker agresif.
			bait.id = ['ad', '-space-', i].join('');
			bait.setAttribute('aria-hidden', 'true');
			bait.style.cssText = 'position:absolute;left:-9999px;top:-9999px;width:10px;height:10px;overflow:hidden;';
			document.body.appendChild(bait);
			baits.push(bait);
		}
		return baits;
	}

	function baitBlocked(bait) {
		if (!bait || !bait.parentNode) {
			return true; // elemen dihapus -> diblokir
		}
		if (bait.offsetParent === null) {
			return true; // display:none -> offsetParent null
		}
		var style = window.getComputedStyle(bait);
		var hidden = style.display === 'none' ||
		             style.visibility === 'hidden' ||
		             style.opacity === '0' ||
		             bait.offsetHeight === 0 ||
		             bait.offsetWidth === 0;
		return hidden;
	}

	function anyBlocked(baits) {
		for (var i = 0; i < baits.length; i++) {
			if (baitBlocked(baits[i])) {
				return true;
			}
		}
		return false;
	}

	// Umpan level network: beberapa script iklan Google yang di-load
	// bersamaan. Script asli selalu mendefinisikan global `win` setelah
	// dieksekusi, jadi kita bisa membedakan antara:
	// 1. Request diblokir -> onerror -> terdeteksi.
	// 2. Request "sukses" palsu (blocker mengembalikan respons kosong)
	//    -> onload terpicu tapi global tidak pernah ada -> terdeteksi.
	// 3. Request benar-benar lolos -> onload + global ada -> aman.
	// Minimal satu probe yang terblokir sudah cukup untuk menandai.
	var PROBES = [
		{
			src: ['https://pagead2', '.googlesyndication', '.com/pagead/js/adsbygoogle.js'].join(''),
			win: 'adsbygoogle'
		},
		{
			src: ['https://securepubads', '.g', '.doubleclick', '.net/tag/js/gpt.js'].join(''),
			win: 'googletag'
		},
		{
			src: ['https://www', '.googletagservices', '.com/tag/js/gpt.js'].join(''),
			win: 'googletag'
		}
	];

	function probeScript(probe, onResult) {
		var done = false;
		var script = document.createElement('script');
		script.type = 'text/javascript';
		script.async = true;
		script.src = probe.src;
		script.onload = function () {
			// Poll global: script asli selalu mendefinisikannya.
			var waited = 0;
			var timer = setInterval(function () {
				waited += 200;
				if (window[probe.win]) {
					clearInterval(timer);
					done = true;
					onResult(false);
				} else if (waited >= 2500) {
					clearInterval(timer);
					done = true;
					onResult(true);
				}
			}, 200);
		};
		script.onerror = function () { done = true; onResult(true); };
		(document.head || document.documentElement).appendChild(script);
		// Timeout pengaman: kalau tidak ada respons, anggap aman (fail-open).
		setTimeout(function () {
			if (!done) {
				done = true;
				onResult(false);
			}
		}, 8000);
	}

	function detectAdblocker(callback) {
		var baits = createBaits();
		var checks = 0;
		var probesPending = PROBES.length;
		var blocked = false;

		function maybeFinish() {
			if (probesPending === 0 && checks >= 3) {
				for (var i = 0; i < baits.length; i++) {
					if (baits[i].parentNode) {
						baits[i].parentNode.removeChild(baits[i]);
					}
				}
				callback(blocked);
			}
		}

		// Channel 1: umpan kosmetik.
		function probe() {
			checks += 1;
			var baitHit = anyBlocked(baits);
			if (baitHit) {
				blocked = true;
			}
			if (checks >= 3) {
				maybeFinish();
			} else {
				setTimeout(probe, 400);
			}
		}
		probe();

		// Channel 2: umpan network (multi-domain Google Ads).
		for (var i = 0; i < PROBES.length; i++) {
			(function (p) {
				probeScript(p, function (netBlocked) {
					probesPending -= 1;
					if (netBlocked) {
						blocked = true;
					}
					maybeFinish();
				});
			})(PROBES[i]);
		}
	}

	// ---- Bangun modal secara dinamis ----
	function buildModal() {
		var overlay = document.createElement('div');
		overlay.className = CLS_OVERLAY;
		overlay.setAttribute('role', 'dialog');
		overlay.setAttribute('aria-modal', 'true');

		var box = document.createElement('div');
		box.className = CLS_BOX;

		var title = document.createElement('h3');
		title.className = CLS_TITLE;
		title.textContent = cfg.t || '';

		var content = document.createElement('p');
		content.className = CLS_CONTENT;
		content.textContent = cfg.c || '';

		var button = document.createElement('button');
		button.type = 'button';
		button.className = CLS_BUTTON;
		button.textContent = cfg.b || '';

		// Terapkan warna lewat CSS variable agar tidak inline mencolok.
		overlay.style.setProperty('--gdbkbd-overlay', cfg.oc || 'rgba(0,0,0,0.6)');
		box.style.setProperty('--gdbkbd-box-bg', cfg.bx || '#1e1e2e');
		title.style.setProperty('--gdbkbd-title-color', cfg.tc || '#ffffff');
		content.style.setProperty('--gdbkbd-content-color', cfg.cc || '#cccccc');
		button.style.setProperty('--gdbkbd-button-bg', cfg.bb || '#6a1b9a');
		button.style.setProperty('--gdbkbd-button-text-color', cfg.btc || '#ffffff');

		// Lebar box dari pengaturan admin (dalam px).
		if (cfg.bw) {
			box.style.maxWidth = cfg.bw + 'px';
		}

		// Overlay tidak menutup modal; hanya tombol yang menutup.
		// Klik overlay memicu efek goyang (shake) pada box.
		overlay.addEventListener('click', function (e) {
			if (e.target === overlay) {
				shakeBox(box);
			}
		});

		button.addEventListener('click', function () {
			// Sesuai pengaturan admin: tutup modal atau refresh halaman.
			if (cfg.ba === 'refresh') {
				window.location.reload();
			} else {
				dismiss();
			}
		});

		box.appendChild(title);
		box.appendChild(content);
		box.appendChild(button);
		overlay.appendChild(box);

		// Ikon credit di kanan atas overlay, di atas backdrop modal.
		if (cfg.ci) {
			var credit = document.createElement('a');
			credit.className = 'gdbkbd-credit';
			credit.href = 'https://wordpress.org/plugins/gedebuk-blocker-detector/';
			credit.target = '_blank';
			credit.rel = 'noopener noreferrer';
			credit.setAttribute('data-tip', 'Gedebuk Blocker Detector');

			var creditImg = document.createElement('img');
			creditImg.src = cfg.ci;
			creditImg.alt = 'Gedebuk Blocker Detector';
			creditImg.width = 32;
			creditImg.height = 32;

			credit.appendChild(creditImg);
			overlay.appendChild(credit);
		}

		state.overlay = overlay;
	}

	// Efek goyang saat overlay diklik.
	function shakeBox(box) {
		box.classList.remove('gdbkbd-shake');
		// Paksa reflow agar animasi bisa diulang.
		void box.offsetWidth;
		box.classList.add('gdbkbd-shake');
	}

	function show() {
		if (state.shown || !state.overlay) {
			return;
		}
		state.shown = true;
		document.body.appendChild(state.overlay);
		// Kunci scroll halaman di belakang modal.
		document.documentElement.style.overflow = 'hidden';
		document.body.style.overflow = 'hidden';
	}

	function dismiss() {
		if (!state.shown || !state.overlay) {
			return;
		}
		state.shown = false;
		if (state.overlay.parentNode) {
			state.overlay.parentNode.removeChild(state.overlay);
		}
		document.documentElement.style.overflow = '';
		document.body.style.overflow = '';
	}

	// ---- Proteksi dasar: cegah hapus paksa via DevTools ----
	function guard() {
		if (!state.overlay) {
			return;
		}
		// Jika overlay dihapus paksa, tampilkan lagi.
		setInterval(function () {
			if (state.shown && !document.contains(state.overlay)) {
				document.body.appendChild(state.overlay);
			}
		}, 1500);
	}

	// ---- Init ----
	function init() {
		buildModal();
		detectAdblocker(function (blocked) {
			if (blocked) {
				show();
				guard();
			}
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
