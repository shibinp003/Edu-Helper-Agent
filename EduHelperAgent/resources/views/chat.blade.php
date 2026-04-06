<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>EduHelperAgent</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>
            :root {
                --edu-ink: #112239;
                --edu-blue: #2b6cb0;
                --edu-paper: rgba(255, 253, 250, 0.88);
                --edu-mint: #ddf7ea;
                --edu-shadow: 0 24px 60px rgba(17, 34, 57, 0.14);
                --font-sans: "Instrument Sans", ui-sans-serif, system-ui, sans-serif;
            }
            body.edu-page { min-height: 100vh; margin: 0; color: var(--edu-ink); background: radial-gradient(circle at top left, rgba(243, 179, 61, 0.35), transparent 28%), radial-gradient(circle at bottom right, rgba(43, 108, 176, 0.2), transparent 32%), linear-gradient(160deg, #f6fbff 0%, #e8f4ff 48%, #fff8ed 100%); font-family: var(--font-sans); }
            .edu-shell { width: min(1080px, calc(100% - 2rem)); margin: 0 auto; padding: 3rem 0 4rem; display: grid; gap: 1.5rem; }
            .edu-hero, .chat-card { border: 1px solid rgba(17, 34, 57, 0.08); border-radius: 28px; background: var(--edu-paper); box-shadow: var(--edu-shadow); backdrop-filter: blur(14px); }
            .edu-hero { padding: 2rem; }
            .edu-kicker { margin: 0 0 0.75rem; letter-spacing: 0.18em; text-transform: uppercase; font-size: 0.78rem; font-weight: 700; color: var(--edu-blue); }
            .edu-hero h1 { margin: 0; font-size: clamp(2.5rem, 5vw, 4.5rem); line-height: 0.95; }
            .edu-subtitle { max-width: 42rem; margin: 1rem 0 0; font-size: 1.05rem; }
            .edu-tags { display: flex; flex-wrap: wrap; gap: 0.75rem; margin-top: 1.5rem; }
            .edu-tags span { padding: 0.65rem 0.9rem; border-radius: 999px; background: white; border: 1px solid rgba(17, 34, 57, 0.08); font-size: 0.92rem; }
            .chat-card { padding: 1.25rem; }
            .chat-header, .chat-actions { display: flex; justify-content: space-between; align-items: center; gap: 1rem; }
            .chat-header h2, .chat-header p, .helper-text, .message-role, .message-bubble p { margin: 0; }
            .chat-messages { display: grid; gap: 0.9rem; margin: 1.25rem 0; max-height: 460px; overflow-y: auto; padding-right: 0.35rem; }
            .message-bubble { max-width: min(100%, 38rem); padding: 1rem 1.05rem; border-radius: 22px; }
            .message-bubble p { margin-top: 0.35rem; line-height: 1.55; }
            .message-bubble.assistant { background: linear-gradient(145deg, white, #f5fbff); border: 1px solid rgba(43, 108, 176, 0.16); }
            .message-bubble.user { justify-self: end; background: linear-gradient(145deg, #17345a, #2b6cb0); color: white; }
            .message-bubble.user .message-role, .chat-header p, .helper-text, .message-role { color: rgba(17, 34, 57, 0.72); }
            .message-bubble.user .message-role { color: rgba(255,255,255,0.72); }
            .chat-form textarea { width: 100%; resize: vertical; min-height: 96px; padding: 1rem; border-radius: 20px; border: 1px solid rgba(17, 34, 57, 0.12); background: rgba(255,255,255,0.92); font: inherit; color: var(--edu-ink); outline: none; box-sizing: border-box; }
            .primary-button, .secondary-button { border: 0; border-radius: 999px; padding: 0.85rem 1.2rem; font: inherit; font-weight: 700; cursor: pointer; }
            .primary-button { color: white; background: linear-gradient(135deg, #2b6cb0, #17345a); }
            .secondary-button { color: var(--edu-ink); background: var(--edu-mint); }
            .sr-only { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0; }
            @media (max-width: 720px) { .edu-shell { width: min(100% - 1rem, 1080px); padding-top: 1rem; } .edu-hero, .chat-card { border-radius: 22px; } .chat-header, .chat-actions { flex-direction: column; align-items: stretch; } .primary-button, .secondary-button { width: 100%; } }
        </style>
    @endif
</head>
<body class="edu-page">
    <main class="edu-shell">
        <section class="edu-hero">
            <p class="edu-kicker">Learning Agent</p>
            <h1>EduHelperAgent</h1>
            <p class="edu-subtitle">
                A focused student chatbot for Solar System, Fractions, and Water Cycle.
            </p>
            <div class="edu-tags">
                <span>Polite greeting</span>
                <span>3 topics only</span>
                <span>60-word replies</span>
                <span>Session memory on</span>
            </div>
        </section>

        <section class="chat-card">
            <header class="chat-header">
                <div>
                    <h2>Chat Session</h2>
                    <p>Ask one of the supported topics to start learning.</p>
                </div>
                <button class="secondary-button" id="reset-chat" type="button">Reset</button>
            </header>

            <div class="chat-messages" id="chat-messages">
                @forelse ($messages as $message)
                    <article class="message-bubble {{ $message['role'] === 'user' ? 'user' : 'assistant' }}">
                        <span class="message-role">{{ $message['role'] === 'user' ? 'You' : 'EduHelperAgent' }}</span>
                        <p>{{ $message['content'] }}</p>
                    </article>
                @empty
                    <article class="message-bubble assistant" id="welcome-message">
                        <span class="message-role">EduHelperAgent</span>
                        <p>Hello! I can help with Solar System, Fractions, or Water Cycle.</p>
                    </article>
                @endforelse
            </div>

            <form class="chat-form" id="chat-form">
                <label class="sr-only" for="message">Type your message</label>
                <textarea
                    id="message"
                    name="message"
                    rows="3"
                    maxlength="1000"
                    placeholder="Example: What is the water cycle?"
                    required
                ></textarea>
                <div class="chat-actions">
                    <p class="helper-text">The agent remembers the previous messages in this chat session.</p>
                    <button class="primary-button" type="submit">Send</button>
                </div>
            </form>
        </section>
    </main>

    @if (! (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'))))
        <script>
            const form = document.getElementById('chat-form');
            const input = document.getElementById('message');
            const messages = document.getElementById('chat-messages');
            const resetButton = document.getElementById('reset-chat');
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

            const createBubble = (role, content) => {
                const article = document.createElement('article');
                article.className = `message-bubble ${role}`;

                const label = document.createElement('span');
                label.className = 'message-role';
                label.textContent = role === 'user' ? 'You' : 'EduHelperAgent';

                const text = document.createElement('p');
                text.textContent = content;

                article.append(label, text);

                return article;
            };

            const appendMessage = (role, content) => {
                const welcomeMessage = document.getElementById('welcome-message');

                if (welcomeMessage) {
                    welcomeMessage.remove();
                }

                messages.appendChild(createBubble(role, content));
                messages.scrollTop = messages.scrollHeight;
            };

            if (form && input && messages && csrfToken) {
                form.addEventListener('submit', async (event) => {
                    event.preventDefault();

                    const content = input.value.trim();

                    if (!content) {
                        return;
                    }

                    appendMessage('user', content);
                    input.value = '';
                    input.disabled = true;

                    try {
                        const response = await fetch('/chat', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({ message: content }),
                        });

                        const data = await response.json();
                        appendMessage('assistant', data.reply ?? 'Something went wrong.');
                    } catch (error) {
                        appendMessage('assistant', 'Something went wrong. Please try again.');
                    } finally {
                        input.disabled = false;
                        input.focus();
                    }
                });

                resetButton?.addEventListener('click', async () => {
                    try {
                        await fetch('/chat/reset', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json',
                            },
                        });
                    } finally {
                        messages.innerHTML = '';

                        const welcomeBubble = createBubble('assistant', 'Hello! I can help with Solar System, Fractions, or Water Cycle.');
                        welcomeBubble.id = 'welcome-message';
                        messages.appendChild(welcomeBubble);
                        input.focus();
                    }
                });
            }
        </script>
    @endif
</body>
</html>
