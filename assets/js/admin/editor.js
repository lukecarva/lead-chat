/**
 * Lead Chat – editor de perguntas: ligação de eventos e inicialização.
 */
(function (E) {
	'use strict';

	if (!E.form) {
		return;
	}
	var form = E.form;
	var field = E.field;

	form.addEventListener('click', function (e) {
		// Clicar em qualquer parte do cabeçalho (seta, número, espaço vazio)
		// abre/fecha o card, menos na alça de arrastar.
		var head = e.target.closest('.leadchat-q-head');
		if (head && !e.target.closest('.leadchat-q-handle') && !e.target.closest('.leadchat-q-toggle')) {
			var hc = head.closest('[data-card]');
			E.setOpen(hc, !hc.classList.contains('is-open'));
			return;
		}

		var t = e.target.closest('button');
		if (!t || !form.contains(t)) {
			return;
		}
		var card = t.closest('[data-card]');
		var has = function (cls) {
			return t.classList.contains(cls);
		};

		if (t.id === 'leadchat-add-question') {
			E.addQuestion();
		} else if (has('leadchat-q-toggle')) {
			E.setOpen(card, !card.classList.contains('is-open'));
		} else if (t.dataset.clearAll !== undefined) {
			E.clearAll();
		} else if (t.dataset.expand !== undefined) {
			E.setAllOpen(t.dataset.expand === '1');
		} else if (t.dataset.copy !== undefined) {
			E.copyText(t);
		} else if (t.dataset.val !== undefined && t.closest('[data-seg]')) {
			E.selectSegment(t);
		} else if (has('leadchat-add-opt')) {
			E.addOption(card);
		} else if (has('leadchat-remove-opt')) {
			E.removeOption(t.closest('[data-opt]'));
		} else if (has('leadchat-move-up')) {
			E.move(card, -1);
		} else if (has('leadchat-move-down')) {
			E.move(card, 1);
		} else if (has('leadchat-dup')) {
			E.duplicate(card);
		} else if (has('leadchat-del-q')) {
			E.removeQuestion(card);
		}
	});

	form.addEventListener('input', function (e) {
		var t = e.target;
		var card = t.closest('[data-card]');
		if (!card) {
			return;
		}
		if (t.dataset.field === 'question') {
			// Enquanto o ID não é editado à mão, ele segue o texto da pergunta.
			if (field(card, 'id').dataset.auto === '1') {
				E.renameId(card, E.uniqueId(E.slugify(t.value), card));
			}
		} else if (t.dataset.field === 'id') {
			t.dataset.auto = '0';
		}
		if (t.tagName !== 'SELECT' && t.dataset.field !== 'id') {
			E.refresh();
		}
		E.markDirty();
	});

	form.addEventListener('change', function (e) {
		var t = e.target;
		if (t.dataset.field === 'cond-key') {
			// Nova pergunta escolhida: começa pela primeira opção dela.
			field(t.closest('[data-card]'), 'cond-value').innerHTML = '';
		}
		if (t.dataset.field === 'id') {
			// ID digitado à mão: normaliza ao sair do campo.
			var clean = E.uniqueId(E.slugify(t.value), t.closest('[data-card]'));
			var old = t.defaultValue;
			t.value = clean;
			t.defaultValue = clean;
			E.remapConditions(old, clean);
		}
		E.refresh();
		E.markDirty();
	});

	form.addEventListener('submit', function () {
		E.reindex();
		E.dirty = false;
	});

	window.addEventListener('beforeunload', function (e) {
		if (E.dirty) {
			e.preventDefault();
			e.returnValue = '';
		}
	});

	E.reindex();
	E.refresh();
})(window.LeadChatEditor || {});
