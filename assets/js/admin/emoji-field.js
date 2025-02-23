/* Lead Chat – campos de seletor de emoji (Configurações), via emoji-mart. */
(function () {
	'use strict';

	var C = window.LEADCHAT_EMOJI || {};
	var fields = document.querySelectorAll('[data-emoji-field]');
	if (!fields.length || !window.EmojiMart) {
		return;
	}

	// Os dados de emoji (~430 KB) são buscados uma vez, só ao abrir um seletor.
	var dataPromise = null;
	var i18nPromise = null;
	function loadData() {
		return dataPromise || (dataPromise = fetch(C.data).then(function (r) { return r.json(); }));
	}
	function loadI18n() {
		return i18nPromise || (i18nPromise = fetch(C.i18n).then(function (r) { return r.json(); }));
	}

	var openPop = null;

	function close() {
		if (!openPop) {
			return;
		}
		var btn = openPop.parentNode.querySelector('.leadchat-emoji-btn');
		openPop.remove();
		openPop = null;
		if (btn) {
			btn.setAttribute('aria-expanded', 'false');
		}
	}

	function open(field) {
		var input = field.querySelector('input[type="hidden"]');
		var btn = field.querySelector('.leadchat-emoji-btn');
		var preview = field.querySelector('.leadchat-emoji-preview');

		var pop = document.createElement('div');
		pop.className = 'leadchat-emoji-pop';
		pop.setAttribute('role', 'dialog');
		var loading = document.createElement('div');
		loading.className = 'leadchat-emoji-loading';
		loading.textContent = C.loading || 'Carregando…';
		pop.appendChild(loading);
		field.appendChild(pop);
		openPop = pop;
		btn.setAttribute('aria-expanded', 'true');

		Promise.all([loadData(), loadI18n()])
			.then(function (res) {
				if (openPop !== pop) {
					return; // Fechou enquanto carregava.
				}
				var picker = new window.EmojiMart.Picker({
					data: res[0],
					i18n: res[1],
					locale: 'pt',
					set: 'native',
					theme: 'light',
					previewPosition: 'none',
					skinTonePosition: 'search',
					autoFocus: true,
					onEmojiSelect: function (emoji) {
						input.value = emoji.native;
						preview.textContent = emoji.native;
						close();
						btn.focus();
					}
				});
				loading.remove();
				pop.appendChild(picker);
			})
			.catch(function () {
				loading.textContent = C.failed || 'Erro ao carregar.';
			});
	}

	fields.forEach(function (field) {
		field.querySelector('.leadchat-emoji-btn').addEventListener('click', function (e) {
			e.stopPropagation();
			var wasThis = openPop && openPop.parentNode === field;
			close();
			if (!wasThis) {
				open(field);
			}
		});
	});

	document.addEventListener('click', function (e) {
		if (openPop && !openPop.contains(e.target)) {
			close();
		}
	});
	// Fase de captura: senão o picker trata as teclas no shadow DOM antes.
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && openPop) {
			e.preventDefault();
			var btn = openPop.parentNode.querySelector('.leadchat-emoji-btn');
			close();
			if (btn) {
				btn.focus();
			}
		}
	}, true);
})();
