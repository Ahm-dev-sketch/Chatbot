import './bootstrap';
import { marked } from "marked";
import hljs from "highlight.js";
import "highlight.js/styles/github-dark.css";

document.addEventListener("DOMContentLoaded", () => {
    const API_URL = "/api/chat";
    let sessionId = localStorage.getItem("session_id") || null;

    const chatApp = document.getElementById("chatApp");
    if (!chatApp) return;

    // Inject UI
    chatApp.innerHTML = `
    <aside class="bg-gray-800 border-r border-gray-700 flex flex-col">
      <div class="p-3 flex justify-between items-center border-b border-gray-700">
        <span class="font-bold">History</span>
        <button id="refreshHistory" class="text-sm bg-gray-700 px-2 py-1 rounded">↻</button>
      </div>
      <ul id="historyList" class="flex-1 overflow-y-auto text-sm"></ul>
    </aside>
    <div class="flex flex-col">
      <header class="flex justify-between items-center p-4 border-b border-gray-700">
        <h3>Chatbot • Laravel + Gemini</h3>
        <div class="flex gap-2">
          <button id="resetBtn" class="bg-red-500 px-3 py-1 rounded text-sm">Reset</button>
          <button id="logoutBtn" class="bg-gray-600 px-3 py-1 rounded text-sm">Logout</button>
        </div>
      </header>
      <main id="messages" class="flex-1 p-4 overflow-y-auto flex flex-col gap-2"></main>
      <form id="form" class="p-3 border-t border-gray-700 flex gap-2">
        <input id="input" type="text" class="flex-1 px-3 py-2 rounded bg-gray-700 border border-gray-600" placeholder="Tulis pesan...">
        <button class="bg-green-500 px-4 rounded">Kirim</button>
      </form>
    </div>
    `;

    const messagesEl = document.getElementById("messages");
    const input = document.getElementById("input");
    const form = document.getElementById("form");
    const historyList = document.getElementById("historyList");
    const refreshBtn = document.getElementById("refreshHistory");
    const resetBtn = document.getElementById("resetBtn");
    const logoutBtn = document.getElementById("logoutBtn");

    // Render bubble
    function bubble(content, role, typing = false, isCode = false) {
        const div = document.createElement("div");
        div.className = "bubble " + (role === "user" ? "user" : "bot");

        if (role === "assistant" && !typing) {
            if (isCode) {
                div.innerHTML = `<pre><code>${content}</code></pre>`;
                div.querySelectorAll("pre code").forEach(el => hljs.highlightElement(el));
            } else {
                div.innerHTML = marked.parse(content);
                div.querySelectorAll("pre code").forEach(el => hljs.highlightElement(el));
            }
        } else {
            div.textContent = content;
        }

        messagesEl.appendChild(div);
        messagesEl.scrollTo({ top: messagesEl.scrollHeight, behavior: "smooth" });
        return div;
    }

    // Typing effect
    async function typeEffect(div, text) {
        div.textContent = "";
        for (let i = 0; i < text.length; i++) {
            div.textContent += text[i];
            messagesEl.scrollTo({ top: messagesEl.scrollHeight, behavior: "smooth" });
            await new Promise(r => setTimeout(r, 15));
        }

        // ✅ Split bubble kalau full kode
        if (/^```[\s\S]*```$/.test(div.textContent.trim())) {
            div.remove();
            bubble("💡 Berikut kode yang dikirim bot:", "assistant");
            bubble(div.textContent.replace(/```[a-z]*\n?|\n?```/g, ""), "assistant", false, true);
        } else {
            div.innerHTML = marked.parse(div.textContent);
            div.querySelectorAll("pre code").forEach(el => hljs.highlightElement(el));
        }
    }

    // Kirim pesan
    form.addEventListener("submit", async (e) => {
        e.preventDefault();
        if (!input.value.trim()) {
            bubble("⚠️ Kamu belum mengetik pertanyaan.", "assistant");
            return;
        }

        let text = input.value.trim();
        input.value = "";
        bubble(text, "user");
        let loading = bubble("...", "assistant");

        try {
            let res = await fetch(API_URL, {
                method: "POST",
                headers: {
                    Authorization: "Bearer " + localStorage.getItem("token"),
                    "Content-Type": "application/json",
                },
                body: JSON.stringify({ message: text, session_id: sessionId }),
            });

            let data = await res.json();
            loading.remove();

            if (!res.ok) {
                bubble("❌ Error: " + (data.message || res.statusText), "assistant");
                return;
            }

            if (!data.message.content || data.message.content.trim() === "") {
                bubble("⚠️ Bot tidak memberikan jawaban. Coba tanyakan dengan cara lain.", "assistant");
                return;
            }

            let div = bubble("", "assistant", true);
            typeEffect(div, data.message.content);

            sessionId = data.session_id;
            localStorage.setItem("session_id", sessionId);
        } catch (err) {
            loading.remove();
            bubble("⚠️ Terjadi kesalahan jaringan. Coba lagi nanti.", "assistant");
        }
    });

    // Load history
    async function loadHistory() {
        let res = await fetch("/api/chat/sessions", {
            headers: { Authorization: "Bearer " + localStorage.getItem("token") },
        });
        if (!res.ok) return;

        let sessions = await res.json();
        historyList.innerHTML = "";
        sessions.forEach(s => {
            let li = document.createElement("li");
            li.className = "p-2 hover:bg-gray-700 cursor-pointer";
            li.textContent = s.title || "(untitled)";
            li.onclick = () => loadSession(s.id);
            historyList.appendChild(li);
        });
    }

    // Load session detail
    async function loadSession(id) {
        let res = await fetch("/api/chat/sessions/" + id, {
            headers: { Authorization: "Bearer " + localStorage.getItem("token") },
        });
        if (!res.ok) return;

        let data = await res.json();
        sessionId = data.id;
        localStorage.setItem("session_id", sessionId);
        messagesEl.innerHTML = "";
        data.messages.forEach(m => {
            if (/^```[\s\S]*```$/.test(m.content.trim())) {
                bubble("💡 Berikut kode yang dikirim bot:", "assistant");
                bubble(m.content.replace(/```[a-z]*\n?|\n?```/g, ""), "assistant", false, true);
            } else {
                bubble(m.content, m.role);
            }
        });
    }

    refreshBtn.onclick = loadHistory;
    loadHistory();

    // Reset percakapan
    resetBtn.onclick = async () => {
        let res = await fetch("/api/chat/reset", {
            method: "POST",
            headers: { Authorization: "Bearer " + localStorage.getItem("token") },
        });
        let data = await res.json();
        sessionId = data.session_id;
        localStorage.setItem("session_id", sessionId);
        messagesEl.innerHTML = "";
        bubble("Percakapan baru dimulai ✅", "assistant");
    };

    // Logout
    logoutBtn.onclick = async () => {
        await fetch("/api/logout", {
            method: "POST",
            headers: { Authorization: "Bearer " + localStorage.getItem("token") },
        });
        localStorage.clear();
        window.location.href = "/login";
    };
});
