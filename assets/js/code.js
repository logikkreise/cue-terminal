/* Cue Terminal: language label, copy button and light PowerShell highlighting for code blocks. */
(function () {
	'use strict';

	var CMDLET = /\b(?:Add|Clear|Close|Compare|Connect|ConvertFrom|ConvertTo|Copy|Disable|Disconnect|Enable|Enter|Exit|Export|Find|ForEach|Format|Get|Grant|Import|Install|Invoke|Join|Measure|Move|New|Out|Read|Register|Remove|Rename|Reset|Resolve|Restart|Restore|Revoke|Select|Send|Set|Sort|Split|Start|Stop|Test|Uninstall|Unregister|Update|Wait|Where|Write)-[A-Za-z][A-Za-z0-9]*\b/;

	function detect(pre) {
		var el = pre.querySelector('code') || pre;
		var m = ((pre.className || '') + ' ' + (el.className || '')).match(/(?:language|lang)-([\w+-]+)/);
		if (m) { return m[1].toLowerCase(); }
		var t = el.textContent;
		if (CMDLET.test(t) || /\$\w+\s*=|\|\s*(Select|Where|ForEach)/.test(t)) { return 'powershell'; }
		if (/^\s*(resource|provider|variable|terraform|module|data)\s+"/m.test(t)) { return 'terraform'; }
		if (/^\s*[\[{]/.test(t) && /[\]}]\s*$/.test(t)) { return 'json'; }
		if (/^\s*(on|jobs|steps|name):/m.test(t)) { return 'yaml'; }
		if (/^\s*(GET|POST|PATCH|PUT|DELETE)\s+https?:/m.test(t)) { return 'http'; }
		return 'code';
	}

	function esc(s) { return s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;'); }

	// One pass tokenizer so tokens never nest inside each other.
	var PS = new RegExp([
		'(<#[\\s\\S]*?#>|#[^\\n]*)',                     // 1 comment
		'("(?:[^"`]|`.)*"|\'(?:[^\']|\'\')*\')',          // 2 string
		'(\\$[\\w:]+|\\$\\{[^}]+\\})',                   // 3 variable
		'(' + CMDLET.source + ')',                       // 4 cmdlet
		'((?:^|(?<=\\s))-[A-Za-z][\\w]*)',               // 5 parameter / operator
		'(\\b(?:if|else|elseif|foreach|for|while|function|return|param|try|catch|finally|switch|in|throw)\\b)', // 6 keyword
		'(\\b\\d+(?:\\.\\d+)?\\b)'                       // 7 number
	].join('|'), 'gm');
	var CLS = [null, 'com', 'str', 'var', 'cmd', 'par', 'kw', 'num'];

	function highlight(code) {
		var src = code.textContent, out = '', last = 0;
		src.replace(PS, function (m) {
			var idx = arguments[arguments.length - 2];
			var g = 1;
			while (g < 8 && arguments[g] === undefined) { g++; }
			out += esc(src.slice(last, idx)) + '<span class="ck-t-' + CLS[g] + '">' + esc(m) + '</span>';
			last = idx + m.length;
			return m;
		});
		code.innerHTML = out + esc(src.slice(last));
	}

	function copy(text, btn) {
		var done = function () {
			btn.textContent = 'copied';
			btn.classList.add('is-done');
			setTimeout(function () { btn.textContent = 'copy'; btn.classList.remove('is-done'); }, 1600);
		};
		if (navigator.clipboard && window.isSecureContext) {
			navigator.clipboard.writeText(text).then(done, function () { fallback(text); done(); });
		} else { fallback(text); done(); }
	}
	function fallback(text) {
		var ta = document.createElement('textarea');
		ta.value = text; ta.setAttribute('readonly', ''); ta.style.position = 'absolute'; ta.style.left = '-9999px';
		document.body.appendChild(ta); ta.select();
		try { document.execCommand('copy'); } catch (e) {}
		document.body.removeChild(ta);
	}

	function enhance(pre) {
		if (pre.closest('.ck-code') || pre.closest('.wp-block-table')) { return; }
		var lang = detect(pre);
		var code = pre.querySelector('code') || pre;
		// Leave blocks alone that a syntax highlighting plugin already coloured.
		if (lang === 'powershell' && !code.querySelector('span')) { highlight(code); }

		var wrap = document.createElement('div');
		wrap.className = 'ck-code';
		var bar = document.createElement('div');
		bar.className = 'ck-code__bar';
		var label = document.createElement('span');
		label.className = 'ck-code__lang';
		label.setAttribute('data-lang', lang);
		label.textContent = lang;
		var btn = document.createElement('button');
		btn.type = 'button';
		btn.className = 'ck-copy';
		btn.textContent = 'copy';
		btn.setAttribute('aria-label', 'Copy code to clipboard');
		btn.addEventListener('click', function () { copy(code.textContent, btn); });
		bar.appendChild(label);
		bar.appendChild(btn);
		pre.parentNode.insertBefore(wrap, pre);
		wrap.appendChild(bar);
		wrap.appendChild(pre);
	}

	function run() {
		document.querySelectorAll('.wp-block-post-content pre, .entry-content pre').forEach(enhance);
	}
	if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', run); } else { run(); }
})();
