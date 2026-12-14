/* common.js - tiny helpers used by many pages (message box, toast, popup, bell). */

// message box inside the page: <div id="msg" class="msg"></div>
function showMsg(text, type) {
  var box = document.getElementById("msg");
  box.textContent = text;
  box.className = "msg " + type;   // "error" or "success"
}

// small popup message at the bottom
function toast(text, type) {
  var t = document.createElement("div");
  t.className = "toast " + (type || "");
  t.textContent = text;
  document.body.appendChild(t);
  setTimeout(function () { t.remove(); }, 3000);
}

// escape text before putting it inside HTML
function esc(text) {
  return String(text == null ? "" : text).replace(/[&<>"']/g, function (c) {
    return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c];
  });
}

// popup window
function openModal(html) {
  var m = document.getElementById("modal");
  if (!m) {
    m = document.createElement("div");
    m.id = "modal";
    m.className = "modal";
    document.body.appendChild(m);
  }
  m.innerHTML = '<div class="modal-box">' + html + "</div>";
  m.style.display = "flex";
  m.onclick = function (e) { if (e.target === m) closeModal(); };
}
function closeModal() {
  var m = document.getElementById("modal");
  if (m) m.style.display = "none";
}

// message sent by PHP after a redirect (see flashToast() in functions.php)
var flash = document.getElementById("flash");
if (flash) toast(flash.textContent, flash.getAttribute("data-type"));

// notification bell: click = open / close the box
var bellBtn = document.getElementById("bellBtn");
if (bellBtn) {
  bellBtn.addEventListener("click", function () {
    document.getElementById("notifPanel").classList.toggle("show");
  });
  document.addEventListener("click", function (e) {
    var wrap = document.querySelector(".bell-wrap");
    if (!wrap.contains(e.target)) document.getElementById("notifPanel").classList.remove("show");
  });
}
