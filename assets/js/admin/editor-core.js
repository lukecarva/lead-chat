/**
 * Lead Chat – editor de perguntas: estado compartilhado e helpers de DOM.
 *
 * O editor é dividido em scripts simples que compartilham o namespace
 * window.LeadChatEditor, carregados nesta ordem pelo WordPress:
 * editor-core → editor-render → editor-actions / editor-drag → editor.
 */
(function (E) {
	'use strict';

	var form = document.getElementById('leadchat-questions-form');
	if (!form) {
		return;
	}

	E.form = form;
	E.list = document.getElementById('leadchat-questions-list');
	E.templates = {
		question: document.getElementById('leadchat-question-tpl'),
		option: document.getElementById('leadchat-option-tpl')
	};
	E.TYPE_LABEL = {
		choice: 'Botões de escolha',
		text: 'Texto livre',
		contact: 'Formulário de contato'
	};

	// ---- Alterações não salvas ----------------------------------------------------
	var dirtyEl = form.querySelector('.leadchat-dirty');
	E.dirty = false;
	E.markDirty = function () {
		E.dirty = true;
		dirtyEl.hidden = false;
	};

	// ---- DOM ----------------------------------------------------------------
	E.cards = function () {
		return Array.prototype.slice.call(E.list.querySelectorAll('[data-card]'));
	};
	E.q = function (root, sel) {
		return root.querySelector(sel);
	};
	E.field = function (root, name) {
		return root.querySelector('[data-field="' + name + '"]');
	};
	E.addSelectOption = function (select, value, label) {
		var o = document.createElement('option');
		o.value = value;
		o.textContent = label;
		select.appendChild(o);
	};
	// Novo elemento a partir de um <script type="text/template">, com placeholders preenchidos.
	E.fromTemplate = function (tpl) {
		var tmp = document.createElement('div');
		tmp.innerHTML = tpl.innerHTML.replace(/__I__/g, 'new').replace(/__J__/g, 'new').trim();
		return tmp.firstElementChild;
	};

	// ---- Leitura de um card -----------------------------------------------------
	E.cardType = function (card) {
		return E.field(card, 'type').value;
	};
	E.cardId = function (card) {
		return E.field(card, 'id').value.trim();
	};
	E.cardText = function (card) {
		return E.field(card, 'question').value.trim();
	};
	// Opções preenchidas como {label, value}; value vazio cai no label.
	E.cardOptions = function (card) {
		var out = [];
		card.querySelectorAll('[data-opt]').forEach(function (row) {
			var label = E.field(row, 'opt-label').value.trim();
			var value = E.field(row, 'opt-value').value.trim() || label;
			if (label || value) {
				out.push({ label: label || value, value: value });
			}
		});
		return out;
	};

	// ---- Texto ---------------------------------------------------------------
	E.shorten = function (s, n) {
		return s.length > n ? s.slice(0, n - 1).trim() + '…' : s;
	};
	E.slugify = function (s) {
		return s
			.normalize('NFD')
			.replace(/[̀-ͯ]/g, '')
			.toLowerCase()
			.replace(/[^a-z0-9]+/g, '_')
			.replace(/^_+|_+$/g, '')
			.slice(0, 40);
	};
	// Campos do lead preenchidos pelo form de contato; perguntas não podem usar esses IDs.
	E.RESERVED_IDS = ['nome', 'whatsapp', 'email', 'contato'];

	// base, ou base_2, base_3… se outro card (ou campo reservado) já usa.
	E.uniqueId = function (base, self) {
		base = base || 'pergunta';
		var taken = {};
		if (!self || E.cardType(self) !== 'contact') {
			E.RESERVED_IDS.forEach(function (id) {
				taken[id] = true;
			});
		}
		E.cards().forEach(function (c) {
			if (c !== self) {
				taken[E.cardId(c)] = true;
			}
		});
		var id = base;
		var n = 2;
		while (taken[id]) {
			id = base + '_' + n++;
		}
		return id;
	};
})(window.LeadChatEditor = window.LeadChatEditor || {});
