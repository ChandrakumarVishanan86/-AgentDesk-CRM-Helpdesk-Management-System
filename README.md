<div align="center">

# 🎧 AgentDesk

### An AI customer support agent for small businesses

Answers from your own notes in **English, Tamil or Sinhala** · hands off what it can't answer · shows its work on every reply

`Laravel` · `PHP 8.2+` · `MySQL` · `Claude API` · `Plain CSS + JS`

[**Quick start**](#-quick-start) · [**Features**](#-features) · [**Switch Claude on**](#-switch-claude-on) · [**Project map**](#-project-map) · [**Security**](#-security) · [**Roadmap**](#-roadmap)

</div>

---

## ✨ Why AgentDesk

Small businesses answer the same questions every day. AgentDesk learns from the owner's own notes, replies to customers instantly, and knows when to step back:

- 💬 **Answers** questions from your knowledge base
- 🎫 **Escalates** anything it can't answer as a ticket for a human
- 🧾 **Explains itself** with a step-by-step trace behind every reply

No frontend build step. Just Laravel, MySQL, plain CSS and JavaScript.

---

## 🚀 Quick start

### Windows (WAMP)

| Step | What to do |
| :---: | --- |
| **1** | Start **WAMP** and wait for the green icon |
| **2** | Install **[Composer](https://getcomposer.org/download/)** if you don't have it |
| **3** | Add WAMP's PHP to your `PATH` (e.g. `C:\wamp64\bin\php\php8.3.0`), open a new terminal and check that `php -v` shows **8.2 or higher** |
| **4** | Double-click **`setup.bat`** |

The setup script:

1. Creates the `agentdesk` database
2. Installs a fresh Laravel project in a new `agentdesk-app` folder
3. Copies the AgentDesk files into it
4. Builds the tables and adds demo data
5. Opens **http://localhost:8000** 🎉

### Mac / Linux

```bash
./setup.sh
```

### Next time

```bash
cd agentdesk-app
php artisan serve
```

### 🔑 Demo access

| | |
| --- | --- |
| **Dashboard login** | `demo@agentdesk.test` / `password` |
| **Customer chat** | http://localhost:8000/a/lanka-phone-fix |

---

## 🤖 Switch Claude on

Without an API key, AgentDesk runs in **offline mode** and quotes your notes directly. To let Claude write the replies:

```bash
# 1. Create a key at https://console.anthropic.com
# 2. Add it to agentdesk-app/.env
ANTHROPIC_API_KEY=your-key

# 3. Clear the config cache
php artisan config:clear
```

> [!TIP]
> **Settings** in the app shows which mode you're in.

> [!WARNING]
> **Seeing `cURL error 60` on Windows?**
> Download [cacert.pem](https://curl.se/ca/cacert.pem), set `curl.cainfo` to its path in `php.ini`, and restart WAMP.

---

## 🧩 Features

| | Feature | What it does |
| :---: | --- | --- |
| 🧠 | **Agent** | Searches your notes, asks Claude with three tools (`search_knowledge`, `create_ticket`, `capture_lead`) and records a trace of each step |
| 🧾 | **Trace receipt** | Open any conversation to see what was searched, the match score, which tools ran and how the reply was written |
| 📚 | **Knowledge** | Add notes by hand, or paste or upload a `.txt`, `.md` or `.csv` file to split it into notes |
| 🎓 | **Teach the agent next** | Questions that matched nothing collect on the overview, with a button to write the answer |
| 📥 | **Inbox** | Take over a conversation (the agent goes quiet), reply as your team, hand it back or close it. Customers see human replies in their chat |
| 🎫 | **Tickets & leads** | Status and priority tracking, plus CSV export of leads |
| 🌐 | **Chat page & website bubble** | One shareable link, plus a one-line embed snippet in Settings |

### How a reply happens

```mermaid
flowchart LR
    A[💬 Customer message] --> B[🔎 Search notes]
    B --> C{Good match?}
    C -- Yes --> D[✍️ Claude writes reply]
    C -- No --> E[🎫 Create ticket]
    D --> F[🧾 Trace saved]
    E --> F
    F --> G[👩‍💼 Human can take over from Inbox]
```

---

## 🗂️ Project map

| Path | What it does |
| --- | --- |
| `app/Services/AgentService.php` | The agent loop and tools |
| `app/Services/KnowledgeSearch.php` | Keyword search and document splitting |
| `app/Services/ClaudeClient.php` | Messages API call |
| `app/Http/Controllers/` | Dashboard, knowledge, inbox, tickets, leads, settings, public chat |
| `resources/views/` | Blade pages |
| `public/css/agentdesk.css` | Design system |
| `public/js/` | Chat widget and embed script |
| `database/seeders/AgentDeskSeeder.php` | Demo shop, conversations and tickets |
| `config/agentdesk.php` | Model name, history length, confidence threshold |

---

## 🔒 Security

- 🛡️ Customer messages and notes are passed to Claude **as data**; the system prompt tells it to ignore instructions inside them
- ⏱️ Customer chat is **rate limited per IP**
- 🔑 The message endpoint skips CSRF so the embedded widget works; conversations are identified by a **random 32-character token**
- 🏢 Every dashboard query is **scoped to the signed-in user's business**
- 📄 CSV export neutralises cells starting with `=`, `+`, `-` or `@`

> [!CAUTION]
> **Before going live on a public server:**
> - Delete the demo user (or change its password)
> - Set `APP_DEBUG=false`

---

## 📋 Honest status

> [!NOTE]
> - ✅ PHP syntax-checked
> - ✅ Blade templates checked for balanced directives and valid route names
> - ✅ Search and document-splitting logic run against test questions
> - ✅ Main screens rendered and reviewed in a browser
> - ⚠️ The full Laravel app could not be installed where this was written, so **the first run on your machine is the first end-to-end run**
>
> If setup fails, send the error text and it will be fixed.

---

## 🛣️ Roadmap

- [ ] 📧 Email the team when a ticket opens (Laravel Mail, using `escalation_email`)
- [ ] 🧬 Replace keyword search with embeddings
- [ ] 📑 PDF upload
- [ ] 📱 WhatsApp channel

---
👨‍💻 Author
Chandrakumar Vishanan (SLIATE)

<div align="center">

Built with ❤️ for small businesses · **Laravel** + **MySQL** + **Claude**

</div>
