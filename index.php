<?php include 'includes/header.php'; ?>

<section class="hero">
    <div class="hero-tag">Mode-Based AI Study Assistant</div>
    <h1>Study smarter with a focused AI assistant</h1>
    <p>
        Ask questions, summarize notes, generate quizzes, debug code, and create study plans
        using a clean AI-powered learning workspace.
    </p>
</section>

<section class="app-layout">

    <aside class="mode-panel">
        <h2>Choose Mode</h2>
        <p>Select how the assistant should respond.</p>

        <div class="mode-list">
            <button class="mode-btn active" data-mode="explain">Explain</button>
            <button class="mode-btn" data-mode="summarize">Summarize</button>
            <button class="mode-btn" data-mode="code">Code Help</button>
            <button class="mode-btn" data-mode="quiz">Quiz Me</button>
            <button class="mode-btn" data-mode="plan">Study Plan</button>
        </div>

        <div class="mode-info">
            <h3 id="modeTitle">Explain Mode</h3>
            <p id="modeDescription">
                Best for understanding difficult topics in simple words with examples.
            </p>
        </div>
    </aside>

    <section class="chat-panel">
        <div class="chat-header">
            <div>
                <h2>AI Study Chat</h2>
                <p id="currentModeText">Current mode: Explain</p>
            </div>
            <a href="history.php" class="small-link">View History</a>
        </div>

        <div class="chat-box" id="chatBox">
            <div class="message ai-message">
                <strong>StudyMind:</strong>
                <p>Hello! Choose a mode and ask me anything related to study, coding, summaries, quizzes, or planning.</p>
            </div>
        </div>

        <form id="chatForm" class="chat-form">
            <input type="hidden" id="modeInput" value="explain">

            <textarea
                id="userMessage"
                placeholder="Example: Explain recursion in simple words..."
                required></textarea>

            <div class="form-actions">
                <button type="submit" class="send-btn">Ask AI</button>
                <button type="button" class="clear-btn" onclick="clearChatBox()">Clear Screen</button>
            </div>
        </form>
    </section>

</section>

<?php include 'includes/footer.php'; ?>