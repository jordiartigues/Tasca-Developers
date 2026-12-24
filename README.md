# Tasca Developers

A to-do web app built with PHP and the MVC pattern. Tasks are displayed as notes pinned to a cork board, and each task is linked to a user and a category. Data is stored in JSON files, so no database is needed.

<img width="960" height="540" alt="Captura de pantalla 2026-12-24 184146" src="https://github.com/user-attachments/assets/45517fc8-2fd9-4971-972b-dc92474a2be0" />


## Features

- **Tasks**: full CRUD (list, detail, create, edit and delete). Each task has a title, a description, a status (`Pending`, `In progress` or `Done`), a start and end date, an assigned user and a category.
- **Users**: full CRUD (`name`, `surname` and `email`).
- **Categories**: full CRUD.
- Fixed navigation bar to move between Tasks, Users and Categories. The home page shows the task list.
- JSON file persistence in the `data/` folder, with demo data included.
- The interface texts are in Spanish.

## Tech stack

- PHP, following the MVC pattern
- JSON files for persistence
- Tailwind CSS (loaded from the CDN)
- Based on the [IT-Academy-BCN/phpInitialDemo](https://github.com) framework

## Getting started

Clone the repository:

```bash
git clone https://github.com/jordiartigues/Tasca-Developers
```

You need PHP installed (or XAMPP, which includes it). There are two ways to run the app.

### Option 1: PHP built-in server (from VS Code terminal)

1. Open the project root folder in Visual Studio Code.
2. Open the integrated terminal and start PHP's built-in server pointing to `web/` as the document root:

```bash
php -S localhost:8000 -t web
```

3. Open [http://localhost:8000](http://localhost:8000) in your browser.

### Option 2: XAMPP

1. Copy the project folder into the `htdocs` folder of XAMPP (for example `C:\xampp\htdocs`).
2. Start Apache from the XAMPP control panel.
3. Open `http://localhost/<path-to-project>/web` in your browser, where `<path-to-project>` is the folder where you saved the project.

## Project structure

```text
.
├── app/
│   ├── controllers/      # TaskController, UserController, CategoryController
│   ├── models/           # Models that read and write the JSON files
│   └── views/
│       ├── layouts/      # layout.phtml: page shell and navigation bar
│       └── scripts/
│           ├── task/     # index, show, create and edit views
│           ├── user/     # user views
│           └── category/ # category views
├── config/
│   └── routes.php        # Route definitions
├── data/                 # tasks.json, users.json and categories.json
├── lib/
│   └── base/             # Base framework files from phpInitialDemo
└── web/                  # Public entry point (index.php)
```

## Team

- Jordi Artigues ([@jordiartigues](https://github.com/jordiartigues))
- David Garcia ([@dagares-dev](https://github.com/dagares-dev))
- Jose Bermejo ([@JoseBermejo-N](https://github.com/JoseBermejo-N))

Each team member built one of the three modules (tasks, users and categories), and then we joined them and styled the app together.

## Git workflow

We followed a Gitflow approach:

- `main`: stable version.
- `dev`: integration branch where all completed work is merged.
- `feature/*`: one short-lived branch per feature (for example `feature/tasks-create`), created from `dev` and merged back with a pull request.

Commit messages follow the Conventional Commits format, for example `feat(tasks): create task` or `style(tasks): style task detail view with tailwind`.

