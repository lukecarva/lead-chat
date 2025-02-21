/**
 * Lead Chat – editor de perguntas: o que os botões fazem.
 */
(function (E) {
	'use strict';

	if (!E.form) {
		return;
	}
	var q = E.q;
	var field = E.field;

	E.addQuestion = function () {
		var card = E.fromTemplate(E.templates.question);
		E.list.appendChild(card);
		E.changed();
		E.setOpen(card, true);
		card.scrollIntoView({ behavior: 'smooth', block: 'center' });
		field(card, 'question').focus();
	};

	E.addOption = function (card) {
		var row = E.fromTemplate(E.templates.option);
		q(card, '.leadchat-options-list').appendChild(row);
		E.changed();
		field(row, 'opt-label').focus();
	};

	E.removeOption = function (row) {
		row.remove();
		E.changed();
	};

	// dir: -1 = subir, 1 = descer.
	E.move = function (card, dir) {
		var sibling = dir < 0 ? card.previousElementSibling : card.nextElementSibling;
		if (!sibling) {
			return;
		}
		if (dir < 0) {
			E.list.insertBefore(card, sibling);
		} else {
			E.list.insertBefore(sibling, card);
		}
		E.changed();
	};

	E.duplicate = function (card) {
		var copy = card.cloneNode(true);
		// cloneNode mantém atributos, não valores digitados: copia na mão.
		var src = card.querySelectorAll('input, select');
		var dst = copy.querySelectorAll('input, select');
		for (var i = 0; i < src.length; i++) {
			if (src[i].tagName === 'SELECT') {
				dst[i].dataset.want = src[i].value;
			}
			dst[i].value = src[i].value;
		}
		var idInput = field(copy, 'id');
		idInput.value = E.uniqueId(E.cardId(card) + '_copia', copy);
		idInput.dataset.auto = '0';
		field(copy, 'question').value = E.cardText(card) + ' (cópia)';
		card.parentNode.insertBefore(copy, card.nextSibling);
		E.changed();
		E.setOpen(card, false);
		E.setOpen(copy, true);
	};

	E.removeQuestion = function (card) {
		var id = E.cardId(card);
		var deps = id ? E.cards().filter(function (c) {
			return field(c, 'cond-key').value === id;
		}).length : 0;
		var msg = 'Excluir esta pergunta?';
		if (deps) {
			msg += '\n\n' + deps + (deps === 1 ? ' pergunta depende' : ' perguntas dependem') + ' dela e passarão a mostrar um aviso.';
		}
		if (!window.confirm(msg)) {
			return;
		}
		card.remove();
		E.changed();
	};

	// Exclui todas as perguntas menos o form de contato (sem form, sem leads).
	E.clearAll = function () {
		var all = E.cards();
		var keep = all.filter(function (c) {
			return E.cardType(c) === 'contact';
		});
		var count = all.length - keep.length;
		if (!count) {
			window.alert('Não há perguntas para excluir além do formulário de contato.');
			return;
		}
		var msg = 'Excluir ' + count + (count === 1 ? ' pergunta?' : ' perguntas?');
		if (keep.length) {
			msg += '\n\nO formulário de contato é mantido, porque sem ele nenhum lead é capturado.';
		}
		msg += '\n\nA exclusão só vale depois de clicar em “Salvar alterações”.';
		if (!window.confirm(msg)) {
			return;
		}
		all.forEach(function (c) {
			if (keep.indexOf(c) === -1) {
				c.remove();
			}
		});
		// O form de contato que fica não pode depender de uma pergunta excluída.
		keep.forEach(function (c) {
			field(c, 'cond-key').dataset.want = '';
			field(c, 'cond-value').innerHTML = '';
		});
		E.changed();
	};

	E.setAllOpen = function (open) {
		E.cards().forEach(function (c) {
			E.setOpen(c, open);
		});
	};

	// Controle segmentado: input oculto + um botão por valor.
	E.selectSegment = function (button) {
		var seg = button.closest('[data-seg]');
		q(seg, 'input[type="hidden"]').value = button.dataset.val;
		seg.querySelectorAll('button').forEach(function (b) {
			var on = b === button;
			b.classList.toggle('is-active', on);
			b.setAttribute('aria-pressed', on ? 'true' : 'false');
		});
		E.refresh();
		E.markDirty();
	};

	E.copyText = function (button) {
		if (navigator.clipboard) {
			navigator.clipboard.writeText(button.dataset.copy);
		}
		var old = button.textContent;
		button.textContent = 'Copiado!';
		setTimeout(function () {
			button.textContent = old;
		}, 1500);
	};

	// Aponta p/ o novo ID as condições que usavam o ID antigo da pergunta.
	E.remapConditions = function (oldId, newId) {
		if (!oldId || oldId === newId) {
			return;
		}
		E.cards().forEach(function (c) {
			var sel = field(c, 'cond-key');
			if (sel.value === oldId) {
				sel.dataset.want = newId;
			}
		});
	};

	E.renameId = function (card, newId) {
		var input = field(card, 'id');
		var old = input.value.trim();
		if (old === newId) {
			return;
		}
		input.value = newId;
		input.defaultValue = newId;
		E.remapConditions(old, newId);
	};
})(window.LeadChatEditor || {});
