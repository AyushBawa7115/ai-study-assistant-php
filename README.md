# ScholarAI – AI Study Assistant (PHP + OpenAI)

A professional AI-powered study assistant built using **PHP, MySQL, HTML, CSS, and JavaScript**.  
This application helps students understand concepts, summarize notes, debug code, generate quizzes, and create study plans using a structured, mode-based AI system.

---

## 🚀 Features

### 🧠 Mode-Based AI Assistant
Unlike generic chatbots, ScholarAI provides focused modes:

- **Explain Mode** – Simplifies complex topics with examples  
- **Summarize Mode** – Converts long text into key points  
- **Code Help Mode** – Explains and debugs code  
- **Quiz Mode** – Generates practice questions with answers  
- **Study Plan Mode** – Creates structured learning schedules  

---

### 💬 Chat System
- Real-time chat interface  
- Clean conversation layout  
- User vs AI message separation  
- Scrollable chat window  

---

### 📊 Chat History
- Saves all conversations in MySQL  
- View previous questions and responses  
- Organized by mode and timestamp  
- Clear history functionality  

---

### 🎨 UI / UX
- Professional dashboard-style layout  
- Sidebar mode selection  
- Minimal and clean design (no clutter)  
- Responsive layout (mobile-friendly)  

---

## 🛠️ Tech Stack

- **Frontend:** HTML, CSS, JavaScript  
- **Backend:** PHP  
- **Database:** MySQL  
- **API:** OpenAI (Responses API)  
- **Server:** XAMPP  

---

## 📂 Project Structure

```bash
ai-study-assistant-php/
│
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── app.js
│
├── config/
│   ├── db.php
│   └── openai.php
│
├── includes/
│   ├── header.php
│   └── footer.php
│
├── sql/
│   └── schema.sql
│
├── index.php
├── ask_ai.php
├── history.php
├── clear_history.php
└── README.md
