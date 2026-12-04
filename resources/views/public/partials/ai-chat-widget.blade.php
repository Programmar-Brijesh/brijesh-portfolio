{{-- Floating AI Portfolio Assistant Widget (Scoped: #db-ai-root) --}}
<div id="db-ai-root" data-endpoint="{{ route('api.portfolio-chat') }}">
    <button
        type="button"
        id="db-ai-fab"
        aria-label="Open AI Portfolio Assistant"
        aria-expanded="false"
        aria-controls="db-ai-panel"
    >
        <span class="db-ai-fab-pulse" aria-hidden="true"></span>
        <i class="bi bi-stars db-ai-fab-icon" aria-hidden="true"></i>
        <span class="db-ai-fab-label">Ask AI</span>
    </button>

    <section
        id="db-ai-panel"
        role="dialog"
        aria-modal="false"
        aria-labelledby="db-ai-title"
        aria-hidden="true"
    >
        <header class="db-ai-header">
            <div class="db-ai-header-info">
                <div class="db-ai-avatar" aria-hidden="true">
                    <i class="bi bi-cpu-fill"></i>
                    <span class="db-ai-status-dot"></span>
                </div>
                <div class="db-ai-title-wrap">
                    <h2 id="db-ai-title" class="db-ai-title">Developer Brijesh AI</h2>
                    <p class="db-ai-subtitle">Auto-synced with live portfolio</p>
                </div>
            </div>
            <div class="db-ai-header-actions">
                <button type="button" id="db-ai-clear" class="db-ai-icon-btn" title="Clear conversation" aria-label="Clear conversation">
                    <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                </button>
                <button type="button" id="db-ai-close" class="db-ai-icon-btn" title="Close assistant" aria-label="Close assistant">
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </button>
            </div>
        </header>

        <div id="db-ai-messages" class="db-ai-messages" aria-live="polite">
            <div class="db-ai-msg db-ai-msg-assistant">
                <div class="db-ai-msg-bubble">
                    Hi! I'm Brijesh's AI Portfolio Assistant. Ask me anything about his skills, projects, experience, education, or how to get in touch — in English or Hindi/Hinglish.
                </div>
            </div>
            <div class="db-ai-chips" id="db-ai-chips" aria-label="Suggested questions">
                <button type="button" class="db-ai-chip" data-prompt="What are Brijesh's core skills and tech stack?">Skills &amp; Tech</button>
                <button type="button" class="db-ai-chip" data-prompt="Tell me about Brijesh's featured projects.">Projects</button>
                <button type="button" class="db-ai-chip" data-prompt="What is Brijesh's work experience and education?">Experience</button>
                <button type="button" class="db-ai-chip" data-prompt="How can I contact Brijesh?">Contact</button>
            </div>
        </div>

        <form id="db-ai-form" class="db-ai-footer" novalidate>
            <div class="db-ai-input-wrap">
                <textarea
                    id="db-ai-input"
                    rows="1"
                    maxlength="2000"
                    placeholder="Ask about skills, projects, experience..."
                    aria-label="Message for AI Portfolio Assistant"
                    autocomplete="off"
                ></textarea>
                <button type="submit" id="db-ai-send" aria-label="Send message">
                    <i class="bi bi-send-fill" aria-hidden="true"></i>
                </button>
            </div>
            <div class="db-ai-hint">
                <span>Live-synced context</span>
                <span>Enter to send</span>
            </div>
        </form>
    </section>
</div>
