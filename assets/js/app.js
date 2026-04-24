const modeButtons = document.querySelectorAll(".mode-btn");
const modeInput = document.getElementById("modeInput");
const modeTitle = document.getElementById("modeTitle");
const modeDescription = document.getElementById("modeDescription");
const currentModeText = document.getElementById("currentModeText");
const chatForm = document.getElementById("chatForm");
const userMessage = document.getElementById("userMessage");
const chatBox = document.getElementById("chatBox");

const modeContent = {
    explain: {
        title: "Explain Mode",
        description: "Best for understanding difficult topics in simple words with examples.",
        placeholder: "Example: Explain recursion in simple words..."
    },
    summarize: {
        title: "Summarize Mode",
        description: "Best for turning long notes into short key points.",
        placeholder: "Paste your notes here and I will summarize them..."
    },
    code: {
        title: "Code Help Mode",
        description: "Best for debugging, explaining, or improving code.",
        placeholder: "Paste your code or describe the error..."
    },
    quiz: {
        title: "Quiz Me Mode",
        description: "Best for creating practice questions and answers.",
        placeholder: "Example: Make 5 MCQs about operating systems..."
    },
    plan: {
        title: "Study Plan Mode",
        description: "Best for creating structured study schedules.",
        placeholder: "Example: Make a 7-day plan to learn SQL..."
    }
};

modeButtons.forEach((button) => {
    button.addEventListener("click", () => {
        modeButtons.forEach((btn) => btn.classList.remove("active"));
        button.classList.add("active");

        const mode = button.dataset.mode;
        modeInput.value = mode;

        modeTitle.textContent = modeContent[mode].title;
        modeDescription.textContent = modeContent[mode].description;
        currentModeText.textContent = "Current mode: " + modeContent[mode].title.replace(" Mode", "");
        userMessage.placeholder = modeContent[mode].placeholder;
    });
});

if (chatForm) {
    chatForm.addEventListener("submit", async (e) => {
        e.preventDefault();

        const message = userMessage.value.trim();
        const mode = modeInput.value;

        if (message === "") return;

        addMessage("user", "You", message);
        userMessage.value = "";

        const loadingId = addMessage("ai", "StudyMind", "Thinking...");

        const formData = new FormData();
        formData.append("mode", mode);
        formData.append("message", message);

        try {
            const response = await fetch("ask_ai.php", {
                method: "POST",
                body: formData
            });

            const data = await response.json();

            const loadingMessage = document.getElementById(loadingId);

            if (data.success) {
                loadingMessage.querySelector("p").textContent = data.response;
            } else {
                loadingMessage.querySelector("p").textContent = "Error: " + data.message;
            }
        } catch (error) {
            const loadingMessage = document.getElementById(loadingId);
            loadingMessage.querySelector("p").textContent = "Request failed. Check your server, API key, or internet connection.";
        }

        chatBox.scrollTop = chatBox.scrollHeight;
    });
}

function addMessage(type, sender, text) {
    const id = "msg-" + Date.now();

    const div = document.createElement("div");
    div.className = `message ${type}-message`;
    div.id = id;

    const strong = document.createElement("strong");
    strong.textContent = sender + ":";

    const p = document.createElement("p");
    p.textContent = text;

    div.appendChild(strong);
    div.appendChild(p);

    chatBox.appendChild(div);
    chatBox.scrollTop = chatBox.scrollHeight;

    return id;
}

function clearChatBox() {
    chatBox.innerHTML = `
        <div class="message ai-message">
            <strong>StudyMind:</strong>
            <p>Screen cleared. Your saved chat history is still available in the History page.</p>
        </div>
    `;
}

document.addEventListener("DOMContentLoaded", () => {
    const light = document.querySelector(".cursor-light");

    document.addEventListener("mousemove", (e) => {
        if (light) {
            light.style.left = e.clientX + "px";
            light.style.top = e.clientY + "px";
        }
    });
});