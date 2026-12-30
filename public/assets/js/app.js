// JavaScript nhỏ cho giao diện (không phụ thuộc thư viện nào ngoài Bootstrap)
document.addEventListener('DOMContentLoaded', function () {

  // Bảng lịch: bấm vào tên ca (Sáng/Chiều/Tối) để chọn/bỏ chọn cả hàng
  document.querySelectorAll('.schedule:not(.readonly) .row-h').forEach(function (th) {
    th.addEventListener('click', function () {
      var boxes = th.parentElement.querySelectorAll('input[type=checkbox]');
      var all = Array.prototype.every.call(boxes, function (b) { return b.checked; });
      boxes.forEach(function (b) { b.checked = !all; });
    });
  });

  // Form đăng ký: chỉ hiện ô "Tên cơ sở" khi chọn vai trò nhà tuyển dụng
  var roles = document.querySelectorAll('input[name=role]');
  var company = document.getElementById('company-group');
  function toggleCompany() {
    var checked = document.querySelector('input[name=role]:checked');
    if (company && checked) company.classList.toggle('d-none', checked.value !== 'employer');
  }
  roles.forEach(function (r) { r.addEventListener('change', toggleCompany); });
  toggleCompany();

  // Hộp xác nhận cho các nút nguy hiểm: <form data-confirm="Bạn chắc chứ?">
  document.querySelectorAll('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      if (!confirm(f.getAttribute('data-confirm'))) e.preventDefault();
    });
  });
});

// ---------- Khung chat: gửi bằng AJAX + tự lấy tin mới mỗi 4 giây ----------
document.addEventListener('DOMContentLoaded', function () {
  var body = document.getElementById('chat-body');
  var form = document.getElementById('chat-form');
  if (!body || !form) return;

  var lastId = parseInt(body.dataset.last || '0', 10);
  var input = form.querySelector('textarea');

  var GAP = 300; // giây: quá 5 phút thì tách nhóm

  function el(tag, cls, text) {
    var n = document.createElement(tag);
    if (cls) n.className = cls;
    if (text !== undefined) n.textContent = text;   // textContent: không bao giờ chạy HTML (chống XSS)
    return n;
  }

  function addBubble(m) {
    var empty = document.getElementById('chat-empty');
    if (empty) empty.remove();

    var groups = body.querySelectorAll('.zc-group');
    var last;
    last = groups.length ? groups[groups.length - 1] : null;

    var sameGroup = last && parseInt(last.dataset.sender, 10) === m.sender_id &&
      last.dataset.day === m.day && (m.ts - parseInt(last.dataset.ts, 10)) <= GAP;

    if (!sameGroup) {
      var days = body.querySelectorAll('.zc-day');
      if (!days.length || days[days.length - 1].dataset.day !== m.day) {
        var d = el('div', 'zc-day'); d.dataset.day = m.day;
        d.appendChild(el('span', '', m.day_label));
        body.appendChild(d);
      }
      last = el('div', 'zc-group ' + (m.mine ? 'mine' : 'theirs'));
      last.dataset.sender = m.sender_id;
      last.dataset.day = m.day;
      if (!m.mine) last.appendChild(el('div', 'zc-avatar', m.initial));
      var stack = el('div', 'zc-stack');
      stack.appendChild(el('div', 'zc-name', m.mine ? 'Bạn' : m.name));
      last.appendChild(stack);
      body.appendChild(last);
    }
    last.dataset.ts = m.ts;

    var stackEl = last.querySelector('.zc-stack');
    var oldTime = stackEl.querySelector('.zc-time');
    if (oldTime) oldTime.remove();
    var bubble = el('div', 'zc-bubble', m.body);
    bubble.title = m.full;
    stackEl.appendChild(bubble);
    stackEl.appendChild(el('div', 'zc-time', m.time));
    body.scrollTop = body.scrollHeight;
  }

  var peerStatus = document.getElementById('peer-status');
  var peerAvatar = document.getElementById('peer-avatar');
  function setPresence(p) {
    if (!p || !peerStatus) return;
    peerStatus.classList.toggle('on', !!p.online);
    if (peerAvatar) peerAvatar.classList.toggle('on', !!p.online);
    peerStatus.querySelector('.zc-presence-text').textContent = p.text;
  }

  function poll() {
    fetch(body.dataset.poll + '?after=' + lastId, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
      .then(function (r) { return r.ok ? r.json() : null; })
      .then(function (data) {
        if (!data) return;
        setPresence(data.presence);
        data.messages.forEach(function (m) { lastId = Math.max(lastId, m.id); addBubble(m); });
      }).catch(function () {});
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var text = input.value.trim();
    if (!text) return;
    var data = new FormData(form);
    data.append('ajax', '1');
    fetch(form.action, { method: 'POST', body: data, credentials: 'same-origin' })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (res.ok) { input.value = ''; poll(); } else { alert(res.error || 'Không gửi được tin nhắn.'); }
      }).catch(function () { alert('Lỗi kết nối, vui lòng thử lại.'); });
  });

  // Enter = gửi, Shift+Enter = xuống dòng
  input.addEventListener('keydown', function (e) {
    if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); form.requestSubmit(); }
  });

  body.scrollTop = body.scrollHeight;
  setInterval(poll, 4000);
});
