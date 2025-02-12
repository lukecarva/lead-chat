/* Lead Chat – formulário conversacional flutuante, montado a partir de LEADCHAT_DATA. */
(function () {
	'use strict';

	var D = window.LEADCHAT_DATA;
	var root = document.getElementById('leadchat-root');
	if (!D || !root) {
		return;
	}

	var S = D.settings || {};
	var T = D.i18n || {};
	var questions = Array.isArray(D.questions) ? D.questions.slice() : [];

	// Rede de segurança: sem passo de contato nenhum lead é capturado, então adiciona um.
	var hasContact = questions.some(function (q) {
		return q.type === 'contact';
	});
	if (!hasContact) {
		questions.push({
			id: 'contato',
			type: 'contact',
			question: T.contact_title || 'Para finalizarmos, deixe seu contato 👇',
			condition: { key: '', value: '' },
			options: []
		});
	}

	var answers = {}; // ID da pergunta → valor salvo (enviado ao servidor).
	var labels = {};  // ID da pergunta → texto exibido no balão do usuário.
	var history = []; // Índices das perguntas respondidas, na ordem.
	var current = -1;
	var done = false;

	// ---- Cores ---------------------------------------------------------------
	var brand = S.bubble_color || '#25d366';
	var accent = S.accent_color || '#0effe4';
	root.style.setProperty('--leadchat-brand', brand);
	root.style.setProperty('--leadchat-brand-ink', inkFor(brand));
	root.style.setProperty('--leadchat-accent', accent);
	root.style.setProperty('--leadchat-accent-ink', inkFor(accent));

	// ---- Estrutura ----------------------------------------------------------------
	var launcher = el('button', 'leadchat-launcher');
	launcher.type = 'button';
	launcher.setAttribute('aria-label', T.open || 'Abrir conversa');
	launcher.setAttribute('aria-expanded', 'false');
	launcher.setAttribute('aria-controls', 'leadchat-panel');
	var launcherIcon = el('span', 'leadchat-launcher-icon');
	launcherIcon.setAttribute('aria-hidden', 'true');
	launcherIcon.textContent = S.launcher || '💬';
	var launcherClose = el('span', 'leadchat-launcher-close');
	launcherClose.setAttribute('aria-hidden', 'true');
	launcherClose.innerHTML = ICON_CLOSE();
	launcher.appendChild(launcherIcon);
	launcher.appendChild(launcherClose);

	var panel = el('div', 'leadchat-panel leadchat-hidden');
	panel.id = 'leadchat-panel';
	panel.setAttribute('role', 'dialog');
	panel.setAttribute('aria-label', S.title || 'Chat');

	var head = el('div', 'leadchat-head');
	head.appendChild(avatar());
	var headText = el('div', 'leadchat-head-text');
	var title = el('strong', 'leadchat-title');
	title.textContent = S.title || 'Chat';
	headText.appendChild(title);
	if (S.subtitle) {
		var subtitle = el('span', 'leadchat-subtitle');
		subtitle.textContent = S.subtitle;
		headText.appendChild(subtitle);
	}
	head.appendChild(headText);
	var closeBtn = el('button', 'leadchat-close');
	closeBtn.type = 'button';
	closeBtn.setAttribute('aria-label', T.close || 'Fechar');
	closeBtn.innerHTML = ICON_CLOSE();
	head.appendChild(closeBtn);

	var progress = el('div', 'leadchat-progress');
	progress.setAttribute('aria-hidden', 'true');
	var progressBar = el('span');
	progress.appendChild(progressBar);

	var body = el('div', 'leadchat-body');
	var log = el('div', 'leadchat-log');
	var reply = el('div', 'leadchat-reply');
	body.appendChild(log);
	body.appendChild(reply);

	// Leitores de tela ouvem só a última mensagem do bot, não o re-render inteiro.
	var live = el('div', 'leadchat-sr');
	live.setAttribute('aria-live', 'polite');

	panel.appendChild(head);
	panel.appendChild(progress);
	panel.appendChild(body);
	panel.appendChild(live);
	root.appendChild(panel);
	root.appendChild(launcher);

	// ---- Abrir / fechar ---------------------------------------------------------
	function isOpen() {
		return !panel.classList.contains('leadchat-hidden');
	}
	function open() {
		panel.classList.remove('leadchat-hidden');
		root.classList.add('is-open');
		launcher.setAttribute('aria-expanded', 'true');
		launcher.setAttribute('aria-label', T.close || 'Fechar');
		if (current === -1 && !done) {
			start();
		} else {
			focusReply();
		}
	}
	function close() {
		panel.classList.add('leadchat-hidden');
		root.classList.remove('is-open');
		launcher.setAttribute('aria-expanded', 'false');
		launcher.setAttribute('aria-label', T.open || 'Abrir conversa');
		launcher.focus();
	}
	launcher.addEventListener('click', function () {
		if (isOpen()) {
			close();
		} else {
			open();
		}
	});
	closeBtn.addEventListener('click', close);
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && isOpen()) {
			close();
		}
	});

	// ---- Fluxo -----------------------------------------------------------------
	function conditionMet(q) {
		if (!q.condition || !q.condition.key) {
			return true;
		}
		return answers[q.condition.key] === q.condition.value;
	}

	function nextIndex(from) {
		for (var i = from; i < questions.length; i++) {
			if (conditionMet(questions[i])) {
				return i;
			}
		}
		return -1;
	}

	function start() {
		answers = {};
		labels = {};
		history = [];
		done = false;
		current = nextIndex(0);
		render();
	}

	function answer(q, value, label) {
		answers[q.id] = value;
		labels[q.id] = label;
		history.push(current);
		current = nextIndex(current + 1);
		if (current === -1) {
			done = true;
		}
		render();
	}

	function goBack() {
		if (!history.length) {
			return;
		}
		current = history.pop();
		// Esquece esta resposta e as seguintes (os ramos podem mudar).
		for (var i = current; i < questions.length; i++) {
			delete answers[questions[i].id];
			delete labels[questions[i].id];
		}
		render();
	}

	// Quanto já foi respondido. Perguntas cuja condição ainda não dá p/ decidir
	// contam como restantes, então a barra nunca corre à frente do visitante.
	function progressRatio() {
		if (done) {
			return 1;
		}
		var remaining = 0;
		for (var i = current; i < questions.length; i++) {
			var c = questions[i].condition;
			var known = !c || !c.key || Object.prototype.hasOwnProperty.call(answers, c.key);
			if (!known || conditionMet(questions[i])) {
				remaining++;
			}
		}
		return history.length / (history.length + Math.max(remaining, 1));
	}

	// ---- Render ---------------------------------------------------------------
	function render() {
		log.innerHTML = '';
		reply.innerHTML = '';

		if (S.intro) {
			botMsg(S.intro);
		}
		// Mensagem do bot logo após resposta do usuário inicia novo grupo (espaço extra).
		history.forEach(function (idx, k) {
			var q = questions[idx];
			botMsg(q.question, k > 0);
			userMsg(labels[q.id]);
		});

		progressBar.style.width = Math.round(progressRatio() * 100) + '%';

		if (done || !questions[current]) {
			done = true;
			botMsg(S.final || '', history.length > 0).classList.add('leadchat-row-final');
			announce(S.final || '');
			scrollToExchange();
			return;
		}

		var q = questions[current];
		botMsg(q.question, history.length > 0).classList.add('leadchat-row-question');
		announce(q.question);

		if (q.type === 'contact') {
			renderContact();
		} else if (q.type === 'text') {
			renderText(q);
		} else {
			renderChoice(q);
		}

		if (history.length) {
			var back = el('button', 'leadchat-back');
			back.type = 'button';
			back.innerHTML = ICON_BACK();
			back.appendChild(document.createTextNode(T.back || 'Voltar'));
			back.addEventListener('click', goBack);
			reply.appendChild(back);
		}

		scrollToExchange();
		focusReply();
	}

	// Mensagem do bot, alinhada à esquerda com as opções. O avatar aparece
	// uma vez, no cabeçalho.
	function botMsg(text, newGroup) {
		var row = el('div', 'leadchat-row leadchat-row-bot');
		if (newGroup) {
			row.classList.add('leadchat-row-group');
		}
		var msg = el('div', 'leadchat-msg');
		msg.textContent = text;
		row.appendChild(msg);
		log.appendChild(row);
		return row;
	}

	function userMsg(text) {
		var row = el('div', 'leadchat-row leadchat-row-user');
		var msg = el('div', 'leadchat-msg');
		msg.textContent = text;
		row.appendChild(msg);
		log.appendChild(row);
	}

	function renderChoice(q) {
		var wrap = el('div', 'leadchat-options' + (q.layout === 'grid' ? ' leadchat-grid' : ''));
		(q.options || []).forEach(function (opt) {
			var b = el('button', 'leadchat-option');
			b.type = 'button';
			// Rótulos "Título – descrição" ganham uma linha de descrição mais clara.
			var parts = String(opt.label).split(/\s+[–—]\s+/);
			var main = el('span', 'leadchat-option-title');
			main.textContent = parts[0];
			b.appendChild(main);
			if (parts.length > 1) {
				var sub = el('span', 'leadchat-option-desc');
				sub.textContent = parts.slice(1).join(' – ');
				b.appendChild(sub);
			}
			b.addEventListener('click', function () {
				answer(q, opt.value, parts[0]);
			});
			wrap.appendChild(b);
		});
		reply.appendChild(wrap);
	}

	function renderText(q) {
		var form = el('form', 'leadchat-composer');
		var input = el('input', 'leadchat-input');
		input.type = 'text';
		input.required = true;
		input.maxLength = 500;
		input.placeholder = T.type_here || 'Digite sua resposta…';
		input.setAttribute('aria-label', q.question);
		var send = el('button', 'leadchat-send');
		send.type = 'submit';
		send.setAttribute('aria-label', T.send || 'Enviar');
		send.innerHTML = ICON_SEND();
		form.appendChild(input);
		form.appendChild(send);
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			var v = input.value.trim();
			if (v) {
				answer(q, v, v);
			}
		});
		reply.appendChild(form);
	}

	function renderContact() {
		var form = el('form', 'leadchat-form');
		form.noValidate = true;

		var name = field(form, 'text', 'nome', T.name || 'Seu nome', T.name || 'Seu nome', 'name');
		name.maxLength = 190;

		var phone = null;
		if (S.ask_whatsapp) {
			phone = field(form, 'tel', 'whatsapp', T.whatsapp || 'WhatsApp', T.whatsapp_ph || '', 'tel');
			phone.inputMode = 'tel';
			phone.addEventListener('input', function () {
				phone.value = formatPhone(phone.value);
			});
		}

		var email = null;
		if (S.ask_email) {
			email = field(form, 'email', 'email', T.email || 'E-mail', T.email_ph || '', 'email');
		}

		// Honeypot (escondido de humanos).
		var hp = el('input', 'leadchat-hp');
		hp.type = 'text';
		hp.name = 'leadchat_hp';
		hp.tabIndex = -1;
		hp.autocomplete = 'off';
		hp.setAttribute('aria-hidden', 'true');
		form.appendChild(hp);

		var consent = null;
		if (S.consent_text) {
			var cl = el('label', 'leadchat-consent');
			consent = el('input');
			consent.type = 'checkbox';
			var span = el('span');
			span.textContent = S.consent_text;
			cl.appendChild(consent);
			cl.appendChild(span);
			form.appendChild(cl);
		}

		var error = el('p', 'leadchat-error');
		error.setAttribute('role', 'alert');
		error.hidden = true;
		form.appendChild(error);

		var submit = el('button', 'leadchat-submit');
		submit.type = 'submit';
		submit.textContent = T.send || 'Enviar';
		form.appendChild(submit);

		function fail(msg, input) {
			error.textContent = msg;
			error.hidden = false;
			if (input) {
				input.setAttribute('aria-invalid', 'true');
				input.focus();
			}
		}

		form.addEventListener('input', function (e) {
			e.target.removeAttribute('aria-invalid');
		});

		form.addEventListener('submit', function (e) {
			e.preventDefault();
			error.hidden = true;

			var n = name.value.trim();
			if (!n) {
				return fail(T.name_required || T.name || 'Seu nome', name);
			}
			var digits = phone ? phone.value.replace(/\D/g, '') : '';
			if (phone && (digits.length < 10 || digits.length > 15)) {
				return fail(T.bad_phone || 'WhatsApp inválido', phone);
			}
			var mail = email ? email.value.trim() : '';
			if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(mail)) {
				return fail(T.bad_email || 'E-mail inválido', email);
			}
			if (consent && !consent.checked) {
				return fail(S.consent_text, consent);
			}

			answers.nome = n;
			if (phone) {
				answers.whatsapp = digits;
			}
			if (email) {
				answers.email = mail;
			}
			submit.disabled = true;
			submit.classList.add('is-loading');

			sendLead(hp.value)
				.then(function (j) {
					if (j && j.success) {
						history.push(current);
						labels[questions[current].id] = n;
						done = true;
						render();
					} else {
						fail(j && typeof j.data === 'string' ? j.data : (T.error || 'Erro'));
					}
				})
				.catch(function () {
					fail(T.conn_error || 'Erro de conexão');
				})
				.then(function () {
					submit.disabled = false;
					submit.classList.remove('is-loading');
				});
		});

		reply.appendChild(form);
	}

	// Input com rótulo adicionado ao form.
	function field(form, type, nameAttr, labelText, placeholder, autocomplete) {
		var label = el('label', 'leadchat-field');
		var span = el('span');
		span.textContent = labelText;
		var input = el('input', 'leadchat-input');
		input.type = type;
		input.name = nameAttr;
		input.placeholder = placeholder;
		input.autocomplete = autocomplete;
		label.appendChild(span);
		label.appendChild(input);
		form.appendChild(label);
		return input;
	}

	function formatPhone(v) {
		// Máscara BR leve: (11) 91234-5678. Números internacionais (+…) ficam como digitados.
		if (/^\s*\+/.test(v)) {
			return v;
		}
		var d = v.replace(/\D/g, '').slice(0, 11);
		if (d.length <= 2) {
			return d.length ? '(' + d : '';
		}
		if (d.length <= 6) {
			return '(' + d.slice(0, 2) + ') ' + d.slice(2);
		}
		if (d.length <= 10) {
			return '(' + d.slice(0, 2) + ') ' + d.slice(2, 6) + '-' + d.slice(6);
		}
		return '(' + d.slice(0, 2) + ') ' + d.slice(2, 7) + '-' + d.slice(7);
	}

	// ---- Servidor ---------------------------------------------------------------
	function post(params) {
		var data = new URLSearchParams();
		Object.keys(params).forEach(function (k) {
			data.append(k, params[k]);
		});
		return fetch(D.ajax, {
			method: 'POST',
			credentials: 'same-origin',
			headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
			body: data
		}).then(function (r) {
			return r.json();
		});
	}

	// Salva o lead. Página vinda de cache pode ter nonce expirado: busca um
	// novo e tenta mais uma vez.
	function sendLead(honeypot, retried) {
		return post({
			action: D.action,
			_ajax_nonce: D.nonce,
			leadchat_hp: honeypot,
			payload: JSON.stringify(answers)
		}).then(function (j) {
			if (!retried && j && !j.success && j.data && j.data.code === 'nonce') {
				return post({ action: D.nonce_action }).then(function (n) {
					if (!n || !n.success) {
						return j;
					}
					D.nonce = n.data;
					return sendLead(honeypot, true);
				});
			}
			return j;
		});
	}

	// ---- Auxiliares --------------------------------------------------------------
	function el(tag, cls) {
		var n = document.createElement(tag);
		if (cls) {
			n.className = cls;
		}
		return n;
	}

	function avatar() {
		var a = el('span', 'leadchat-avatar');
		a.setAttribute('aria-hidden', 'true');
		a.textContent = S.avatar || '👋';
		return a;
	}

	function announce(text) {
		live.textContent = '';
		setTimeout(function () {
			live.textContent = text;
		}, 50);
	}

	// Mostra a troca atual desde o início: a última resposta do visitante
	// (ou a mensagem de boas-vindas no primeiro passo) e a nova pergunta.
	function scrollToExchange() {
		var users = log.querySelectorAll('.leadchat-row-user');
		var from = users.length ? users[users.length - 1] : null;
		body.scrollTop = from ? from.offsetTop - 12 : 0;
	}

	function focusReply() {
		if (!isOpen()) {
			return;
		}
		var target = reply.querySelector('input:not(.leadchat-hp), .leadchat-option');
		if (target) {
			target.focus({ preventScroll: true });
		}
	}

	// Texto escuro ou branco, o que ler melhor sobre a cor dada.
	function inkFor(hex) {
		var m = /^#?([0-9a-f]{3}|[0-9a-f]{6})$/i.exec(hex || '');
		if (!m) {
			return '#fff';
		}
		var h = m[1].length === 3 ? m[1].replace(/./g, '$&$&') : m[1];
		var lin = [0, 2, 4].map(function (i) {
			var c = parseInt(h.substr(i, 2), 16) / 255;
			return c <= 0.03928 ? c / 12.92 : Math.pow((c + 0.055) / 1.055, 2.4);
		});
		var lum = 0.2126 * lin[0] + 0.7152 * lin[1] + 0.0722 * lin[2];
		// Contraste com branco vs. quase-preto (#1d2327).
		return (1.05 / (lum + 0.05)) >= ((lum + 0.05) / 0.0627) ? '#fff' : '#1d2327';
	}

	function ICON_CLOSE() {
		return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>';
	}
	function ICON_BACK() {
		return '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>';
	}
	function ICON_SEND() {
		return '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3.4 20.4l17.45-7.48a1 1 0 000-1.84L3.4 3.6a.993.993 0 00-1.39.91L2 9.12c0 .5.37.93.87.99L17 12 2.87 13.88c-.5.07-.87.5-.87 1l.01 4.61c0 .71.73 1.2 1.39.91z"/></svg>';
	}
})();
