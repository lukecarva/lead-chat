/**
 * Lead Chat – editor de perguntas: names dos campos, resumos dos cards e
 * selects de condição, recalculados do DOM após cada mudança.
 */
(function (E) {
	'use strict';

	if (!E.form) {
		return;
	}
	var q = E.q;
	var field = E.field;

	// Os names seguem a ordem dos cards/opções: q[i][...], [options][j].
	E.reindex = function () {
		E.cards().forEach(function (card, ci) {
			card.querySelectorAll('[name^="q["]').forEach(function (inp) {
				inp.name = inp.name.replace(/^q\[[^\]]*\]/, 'q[' + ci + ']');
			});
			card.querySelectorAll('[data-opt]').forEach(function (row, oj) {
				row.querySelectorAll('[name*="[options]["]').forEach(function (inp) {
					inp.name = inp.name.replace(/\[options\]\[[^\]]*\]/, '[options][' + oj + ']');
				});
			});
		});
	};

	// Números, selects de condição, resumos recolhidos, contagem e estado vazio.
	E.refresh = function () {
		var all = E.cards();
		var byId = {};
		all.forEach(function (c) {
			byId[E.cardId(c)] = c;
		});

		all.forEach(function (card, ci) {
			card.setAttribute('data-type', E.cardType(card));
			q(card, '.leadchat-q-num').textContent = ci + 1;
			var cond = renderCondition(card, all.slice(0, ci), byId);
			renderSummary(card, cond);
		});

		E.form.querySelector('.leadchat-count').textContent = all.length + (all.length === 1 ? ' pergunta' : ' perguntas');
		E.form.querySelector('.leadchat-empty').hidden = all.length > 0;
	};

	// O select de pergunta lista só perguntas de escolha anteriores; o de
	// resposta lista as opções da escolhida. Alvos ausentes seguem
	// selecionados com um aviso, p/ nada se perder em silêncio.
	function renderCondition(card, earlier, byId) {
		var keySel = field(card, 'cond-key');
		var valSel = field(card, 'cond-value');
		// dataset.want: alvo definido por uma ação (renomear, duplicar) antes deste refresh.
		var curKey = keySel.dataset.want !== undefined ? keySel.dataset.want : keySel.value;
		var curVal = valSel.value;
		delete keySel.dataset.want;

		keySel.innerHTML = '';
		E.addSelectOption(keySel, '', 'sempre');
		var keyOk = false;
		earlier.forEach(function (other) {
			var oid = E.cardId(other);
			if (E.cardType(other) !== 'choice' || !oid) {
				return;
			}
			E.addSelectOption(keySel, oid, 'somente quando a resposta de “' + E.shorten(E.cardText(other) || oid, 50) + '” for');
			if (oid === curKey) {
				keyOk = true;
			}
		});
		if (curKey && !keyOk) {
			E.addSelectOption(keySel, curKey, '⚠ ' + curKey + ' (indisponível)');
		}
		keySel.value = curKey;

		var ref = curKey ? byId[curKey] || null : null;
		var refOpts = ref ? E.cardOptions(ref) : [];
		valSel.innerHTML = '';
		var valOk = false;
		refOpts.forEach(function (o) {
			E.addSelectOption(valSel, o.value, o.label);
			if (o.value === curVal) {
				valOk = true;
			}
		});
		if (curKey && curVal && !valOk) {
			E.addSelectOption(valSel, curVal, '⚠ ' + curVal + ' (opção não existe mais)');
		}
		if (curVal) {
			valSel.value = curVal;
		}
		valSel.hidden = !curKey;
		q(card, '.leadchat-warn').hidden = !(curKey && !keyOk);
		card.classList.toggle('is-conditional', !!curKey);

		return { key: curKey, value: valSel.value, ref: ref, options: refOpts };
	}

	// Título e selos exibidos com o card recolhido.
	function renderSummary(card, cond) {
		var type = E.cardType(card);
		q(card, '.leadchat-q-title').textContent = E.cardText(card) || 'Nova pergunta';

		var meta = q(card, '.leadchat-q-meta');
		meta.innerHTML = '';

		var typeBadge = document.createElement('span');
		typeBadge.className = 'leadchat-badge';
		var n = type === 'choice' ? E.cardOptions(card).length : 0;
		typeBadge.textContent = E.TYPE_LABEL[type] + (type === 'choice' ? ' · ' + n + (n === 1 ? ' opção' : ' opções') : '');
		meta.appendChild(typeBadge);

		if (cond.key) {
			var condBadge = document.createElement('span');
			condBadge.className = 'leadchat-badge leadchat-badge-cond';
			var refLabel = cond.ref ? E.shorten(E.cardText(cond.ref) || cond.key, 32) : cond.key;
			var valLabel = cond.value;
			cond.options.forEach(function (o) {
				if (o.value === cond.value) {
					valLabel = o.label;
				}
			});
			condBadge.textContent = 'Só se “' + refLabel + '” = ' + (valLabel || '?');
			meta.appendChild(condBadge);
		}
	}

	E.setOpen = function (card, open) {
		q(card, '.leadchat-q-body').hidden = !open;
		q(card, '.leadchat-q-toggle').setAttribute('aria-expanded', open ? 'true' : 'false');
		card.classList.toggle('is-open', open);
	};

	// Após mudança estrutural: renumera, re-renderiza, marca como não salvo.
	E.changed = function () {
		E.reindex();
		E.refresh();
		E.markDirty();
	};
})(window.LeadChatEditor || {});
