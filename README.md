🌲 Spiegel Reloskop Interactive Desktop Application

An offline-capable interactive learning and assessment system for forestry students, designed as a modern alternative to traditional slide presentations. This application focuses on the Spiegel Reloscope (Bitterlich Relascope) and provides guided instruction, multimedia content, and a built-in randomized exam with QR-based result verification.

🎯 Purpose

This system is developed to support classroom instruction by:

Replacing static presentations with interactive guided learning
Providing self-paced topic exploration
Enabling offline exam assessment
Generating QR-based proof of completion for students
🧩 Features
📚 Interactive Learning Module
Topic-based navigation (overview, history, parts, usage, etc.)
Dynamic content rendering
Integrated Text-to-Speech (TTS) narration
Visual modes:
Guide avatar
Instrument viewer (rotating model)
Embedded instructional videos
🎓 Exam Module
Student enters name before exam
Fully randomized questions and answer choices
Prevents predictable patterns and basic cheating
Single-session exam flow (no reshuffling during attempt)
📊 Scoring System
Automatic evaluation after submission
Displays:
Score
Total items
Completion date
🔳 QR Code Result System
Generates a QR code after exam completion
Encodes:
Student name
Score
Total items
Date
Application identifier
Secure signature (anti-tampering)

Example encoded data:

{
  "app": "SRD",
  "name": "Juan Dela Cruz",
  "score": 8,
  "total": 10,
  "date": "2026-04-22",
  "sig": "hashed_signature"
}
🔐 Anti-Tampering Mechanism
QR data includes a hashed signature (HMAC)
Prevents manual editing of results
Ensures integrity when presented to instructor
💻 Offline Capability
Fully functional without internet connection
Designed for NativePHP Desktop (Electron)
No external API dependencies
🏗️ System Architecture
Learning Module (Blade + JS)
        ↓
Exam Module (JS-driven)
        ↓
Randomization Engine
        ↓
Scoring Logic
        ↓
QR Generator (Signed Data)
⚙️ Tech Stack
Backend: Laravel
Frontend: Blade + Vanilla JavaScript
Desktop Runtime: NativePHP (Electron)
Storage (optional): SQLite
TTS: Browser SpeechSynthesis API
📁 Project Structure (Simplified)
app/
 └── Http/Controllers/
      └── ReloskopController.php

resources/
 └── views/
      └── reloskop/
           └── index.blade.php

public/
 └── assets/
      ├── images
      ├── videos
      └── avatar
🚀 Getting Started
composer install
npm install

php artisan serve
php artisan native:serve

Open:

http://127.0.0.1:8000/reloskop
🧠 Exam Logic Overview
Questions are loaded from a predefined dataset
Questions are shuffled once per session
Choices are shuffled per question
Answers are evaluated using a correct flag
Results are locked after submission
📌 Design Principles
Offline-first
Simple but effective anti-cheat
Minimal dependencies
Classroom-ready reliability
Interactive over passive learning
📖 Use Case

Designed for:

Forestry instructors (e.g., UPLB)
Classroom demonstrations
Laboratory exercises
Self-paced student review
🔮 Future Improvements
Instructor-side QR verifier tool
Result export (PDF / CSV)
Multi-topic expansion beyond reloscope
User progress tracking
React-based UI upgrade (optional)
👨‍🏫 Author Notes

This system is intended as a teaching aid, not a high-security examination platform. The goal is to balance usability, interactivity, and basic integrity in an offline classroom environment.

📜 License

This project is for academic and educational use.