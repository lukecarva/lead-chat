/**
 * Lead Chat – editor de perguntas: reordena os cards arrastando pela alça.
 */
(function (E) {
	'use strict';

	if (!E.form) {
		return;
	}
	var list = E.list;
	var dragCard = null;

	// Cards só arrastam enquanto a alça está pressionada, p/ o texto dos
	// inputs ainda poder ser selecionado com o mouse.
	list.addEventListener('mousedown', function (e) {
		var h = e.target.closest('.leadchat-q-handle');
		if (h) {
			h.closest('[data-card]').setAttribute('draggable', 'true');
		}
	});
	document.addEventListener('mouseup', function () {
		if (!dragCard) {
			E.cards().forEach(function (c) {
				c.removeAttribute('draggable');
			});
		}
	});

	list.addEventListener('dragstart', function (e) {
		dragCard = e.target.closest('[data-card]');
		if (!dragCard) {
			return;
		}
		dragCard.classList.add('is-dragging');
		e.dataTransfer.effectAllowed = 'move';
		try {
			e.dataTransfer.setData('text/plain', ''); // O Firefox precisa de dados p/ iniciar o arraste.
		} catch (err) {}
	});

	list.addEventListener('dragover', function (e) {
		if (!dragCard) {
			return;
		}
		e.preventDefault();
		// Insere antes do primeiro card cujo meio está abaixo do ponteiro.
		var before = null;
		var others = E.cards().filter(function (c) {
			return c !== dragCard;
		});
		for (var i = 0; i < others.length; i++) {
			var box = others[i].getBoundingClientRect();
			if (e.clientY < box.top + box.height / 2) {
				before = others[i];
				break;
			}
		}
		if (before) {
			if (before !== dragCard.nextElementSibling) {
				list.insertBefore(dragCard, before);
			}
		} else if (list.lastElementChild !== dragCard) {
			list.appendChild(dragCard);
		}
	});

	list.addEventListener('drop', function (e) {
		e.preventDefault();
	});

	list.addEventListener('dragend', function () {
		if (!dragCard) {
			return;
		}
		dragCard.classList.remove('is-dragging');
		dragCard.removeAttribute('draggable');
		dragCard = null;
		E.changed();
	});
})(window.LeadChatEditor || {});
