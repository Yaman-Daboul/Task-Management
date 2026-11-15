# 📋 Task Management API (Laravel & Docker)

A robust and RESTful Task Management API built with Laravel, secured using Laravel Sanctum, and fully containerized with **Docker & Docker Compose** for a seamless development experience.

---

## 🚀 Features

- **Authentication & Authorization:** Secure user registration, login, and logout powered by Laravel Sanctum (Bearer Token).
- **User & Profile Management:** Complete CRUD operations for user profiles and user-specific task/profile retrieval.
- **Task Management:** Create, read, update, and delete tasks with custom ordering and administrative global view (`checkUser` middleware).
- **Categorization System:** Organize tasks by assigning multiple categories to tasks and filtering tasks by category.
- **Favorites System:** Easily bookmark/unbookmark important tasks and retrieve a dedicated list of favorite tasks.
- **Containerized Environment:** Pre-configured with Docker Compose supporting MySQL 8.0 and phpMyAdmin.
- **Ready-to-Use API Collection:** Pre-configured Thunder Client collection included for instant testing.

---

## 🛠️ Tech Stack

- **Framework:** Laravel (PHP)
- **Containerization:** Docker & Docker Compose (MySQL 8.0 & phpMyAdmin)
- **Authentication:** Laravel Sanctum
- **API Testing:** Thunder Client (VS Code Extension)

---

## ⚙️ Installation & Setup (Docker Guide)

Follow these steps to set up and run the project locally using Docker:

### 1. Clone the Repository
```bash
git clone [https://github.com/Yaman-daboul/Task-Management.git](https://github.com/Yaman-daboul/Task-Management.git)
cd your-repo-name

2. Environment ConfigurationCopy the example environment file:Bashcp .env.example .env
Update your database credentials inside the .env file to match the Docker container setup:مقتطف الرمزDB_CONNECTION=mysql
DB_HOST=host.docker.internal
DB_PORT=3307
DB_DATABASE=laravel_db
DB_USERNAME=root
DB_PASSWORD=root
(Note: If you are running Laravel locally via php artisan serve while MySQL runs in Docker, use DB_HOST=127.0.0.1 and DB_PORT=3307).3. Run Docker ContainersMake sure XAMPP MySQL (or any local MySQL service using port 3306) is stopped to avoid port conflicts, then start the containers using Docker Compose:Bashdocker compose up -d
This will spin up:MySQL 8.0 ( exposed on port 3307 externally)phpMyAdmin (available at http://localhost:8081)App Container4. Install PHP Dependencies & Generate KeyIf running inside the application container or locally:Bashcomposer install
php artisan key:generate
(If clearing cache inside Docker container):Bashdocker exec -it task-app php artisan config:clear
5. Run Database Migrations or Import SQLYou can either run migrations:Bashphp artisan migrate
Or import your pre-existing .sql database via phpMyAdmin:Open your browser and go to http://localhost:8081.Log in with username root and password root.Select your database, go to the Import tab, upload your .sql file, and click Go.6. Start the Development ServerBashphp artisan serve
The API will be available at: http://127.0.0.1:8000/api🧪 Testing with Thunder ClientThis repository includes a complete Thunder Client collection containing pre-configured requests for every endpoint.Open the project in VS Code.Install the Thunder Client extension if you haven't already.Navigate to the Thunder Client tab -> Collections -> Import.Select the thunder-collection_tasks-api.json file located in the root (or /docs) directory of this project.Authentication Setup:Run the Login request to receive your access_token.Copy the token and set it in your Thunder Client Environment variable ({{token}}) or paste it directly under the Auth -> Bearer tab for protected routes.⚠️ Security Note: Make sure to remove any personal tokens, real passwords, or local .env secrets before exporting and committing your Thunder Client JSON file to GitHub.📚 API Endpoints ReferenceBase URL: /apiRequired Headers for Protected Routes:HTTPAccept: application/json
Authorization: Bearer <your_sanctum_token>
1. Health CheckMethodEndpointAuthDescriptionGET/welcome❌Check if the API service is running2. Authentication & UsersMethodEndpointAuthDescriptionPOST/register❌Register a new user accountPOST/login❌Authenticate user and retrieve Sanctum tokenPOST/logout✅Revoke current user access tokenGET/user✅Get currently authenticated user detailsGET/users❌List all usersPOST/users❌Create a new userGET/users/{id}❌Get specific user detailsPUT/PATCH/users/{id}❌Update specific userDELETE/users/{id}❌Delete specific userGET/user/{id}/profile❌Get the profile associated with a specific userGET/user/{id}/tasks❌Get all tasks belonging to a specific user3. Profiles (Protected)MethodEndpointAuthDescriptionGET/profile✅Retrieve profilesPOST/profile✅Create a user profileGET/profile/{id}✅View a specific profilePUT/PATCH/profile/{id}✅Update a specific profileDELETE/profile/{id}✅Delete a specific profile4. Tasks (Protected)MethodEndpointAuthDescriptionGET/tasks✅Get all tasks for the authenticated userPOST/tasks✅Create a new taskGET/tasks/{id}✅Get details of a specific taskPUT/PATCH/tasks/{id}✅Update an existing taskDELETE/tasks/{id}✅Delete a taskGET/tasks/all✅Get all tasks across system (Requires checkUser middleware)GET/tasks/ordered✅Get tasks sorted in a specific orderGET/tasks/{id}/user✅Get the creator/owner of a specific task5. Task Favorites (Protected)MethodEndpointAuthDescriptionGET/tasks/favorites✅List all tasks marked as favoritePOST/tasks/{id}/favorite✅Add a task to favoritesDELETE/tasks/{id}/favorite✅Remove a task from favorites6. Categories & Task Relations (Protected)MethodEndpointAuthDescriptionGET/categories✅List all categoriesPOST/categories✅Create a new categoryGET/categories/{id}✅Get details of a specific categoryPUT/PATCH/categories/{id}✅Update a categoryDELETE/categories/{id}✅Delete a categoryPOST/tasks/{taskId}/categories✅Attach categories to a specific taskGET/tasks/{tasksId}/categories✅Get all categories assigned to a specific taskGET/categories/{categoryId}/tasks✅Get all tasks under a specific category💡 Developer Notes & Best PracticesRoute Ordering Tip in api.php: In Laravel, static routes like GET /tasks/favorites should be placed above Route::apiResource('tasks', TaskController::class). Otherwise, Laravel will treat the word "favorites" as an {id} parameter for tasks.URL Naming: Consider changing Route::get('welcome to api', ...) to Route::get('welcome', ...) or Route::get('health', ...) to avoid spaces (%20) in URLs.📄 LicenseThis project is open-source and available under the MIT License.
