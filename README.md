This quiz portal thing is for a coding assignment at Causal Funnel, where they want a timed quiz app as part of being a software engineer intern. I think the main idea is to build something that starts with the user putting in their email, then they get to tackle 15 questions pulled from some API, all within 15 minutes or so. It feels like the focus is on getting it right, keeping the code clean, making sure the user experience is okay, and sticking to what they asked for.

The app lets you navigate between questions, maybe with buttons for previous and next, and theres a panel on the left for jumping around. You have to answer everything before you can submit manually, but if the timer runs out, it just submits automatically without checking that. After that, or when you finish, it shows a report with the questions, what you picked, and the real answers. Kind of detailed, I guess, to see where you went wrong.

Features wise, it starts on an email page, fetches 15 questions dynamically from Open Trivia DB, has this countdown timer that hits zero and submits on its own. Single question view to keep it focused, and the whole thing should be responsive, user friendly, with smooth moving between questions. Some people might think the navigation is the tricky part, but it seems straightforward enough.

For the tech, they use PHP 8 or higher on the backend, MySQL for the database, and frontend is basic HTML5, CSS3, vanilla JavaScript. Pulling from that external API for the questions. No fancy frameworks, which makes sense for an intern thing.

The flow goes like this. User opens it, enters email, quiz kicks off right away with the first question. Timer starts from 15 minutes down. You go through using the panel or buttons, answer all to submit, or it autosubmits on timeout. Then redirect to the report page with results. That part gets a bit messy if the timer interrupts, I am not totally sure how to handle the validation bypass perfectly, but it works. The report shows question text, your answer, correct one, all that.

Overall, its about correctness and clean structure, but the user experience matters too. I might be oversimplifying the navigation, though it stands out as key for not getting stuck.

Structure:


QuizPortal/
├── config/
│   └── db.php
├── public/
│   ├── index.php
│   ├── quiz.php
│   ├── submit.php
│   ├── report.php
│   └── assets/
│       ├── css/
│       └── js/
├── services/
│   └── QuizService.php
├── sql/
│   └── schema.sql
└── README.md



I worked on this quiz system project, and one thing I focused on was security. Like, using prepared statements to stop SQL injection attacks, that seemed important right from the start. Output escaping helps with XSS too, so nothing gets injected there. Sessions track users without storing extra sensitive stuff, which keeps things clean. I did not want to hold onto data longer than needed.

Assumptions I made along the way. Each quiz attempt starts fresh as a new session, that made sense for simplicity. Email just identifies the user, nothing more. Questions come from the API, and I figured they are valid, no need to double check everything. Page refresh does not resume the quiz, it is more like starting over, though that might not be ideal.

Handling challenges was tricky. The timer and auto submission, I used JavaScript for that, with some validation to bypass controls carefully. Rendering one question at a time, it improves focus I think, makes it less overwhelming. Navigation logic, I had to manage it so no skips or duplicates happen in submissions. Answer validation checks for completeness but does not block the auto submit, which feels like a balance.

There are possible improvements, sort of obvious ones. Persisting the quiz state if the page refreshes would be better, maybe using local storage or something. Visual progress indicators could help users see where they are. Mobile navigation needs work, it is not smooth yet. Adding authentication and score analytics, that would make it more complete, but I did not get to it.

This project shows designing a quiz system that works, with user experience in mind and clean code. It meets the assignment requirements, I believe, and is set up for future changes. Some parts get a bit messy, like the refresh issue, but overall it functions. It seems scalable enough for now.
