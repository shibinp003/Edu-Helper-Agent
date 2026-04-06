import './bootstrap';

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
                    Accept: 'application/json',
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
                    Accept: 'application/json',
                },
            });
        } finally {
            messages.innerHTML = '';
            messages.appendChild(
                createBubble('assistant', 'Hello! I can help with Solar System, Fractions, or Water Cycle.'),
            ).id = 'welcome-message';
            input.focus();
        }
    });
}
