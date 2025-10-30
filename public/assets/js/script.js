const sendButton = document.querySelector('button');
const input = document.getElementById('userInput');
const chatBody = document.getElementById('chatBody');

async function sendMessage() {
    const message = input.value.trim();
    if (!message) return;

    // Append user message
    chatBody.innerHTML += `<div class="message user-msg"><b>You:</b> ${escapeHtml(message)}</div>`;

    // Disable send button and show loading indicator
    sendButton.disabled = true;
    chatBody.innerHTML += `<div class="message bot-msg" id="loading">Justice Engine is typing...</div>`;

    try {
        const response = await fetch('/chat', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ message: message, language: 'en' }),
        });

        // Parse JSON response
        const data = await response.json();

        // Remove loading message
        const loadingElem = document.getElementById('loading');
        if (loadingElem) loadingElem.remove();

        // Append bot response
        chatBody.innerHTML += `<div class="message bot-msg"><b>Justice Engine:</b> ${escapeHtml(data.response || 'Sorry, no response')}</div>`;
    } catch (error) {
        console.error('Send message error:', error);

        const loadingElem = document.getElementById('loading');
        if (loadingElem) loadingElem.remove();

        chatBody.innerHTML += `<div class="message bot-msg"><b>Justice Engine:</b> Sorry, something went wrong.</div>`;
    }

    // Clear input, restore button and scroll chat to bottom
    input.value = '';
    input.focus();
    chatBody.scrollTop = chatBody.scrollHeight;
    sendButton.disabled = false;
}

// Escape HTML to prevent XSS
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

input.addEventListener('keydown', function (event) {
    if (event.key === 'Enter') {
        event.preventDefault();
        sendMessage();
    }
});
