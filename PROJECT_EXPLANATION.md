# Project Explanation & Workflow: Premium TaskFlow (Todo App)

Aapka yeh project ek **CodeIgniter 4 (PHP)** based Web Application hai, jo users ko register karne, login karne aur apne personal task list (Todo List) ko manage karne ki sahulat deta hai. Isme styling ke liye **Bootstrap 5** aur custom **CSS** ka istemal kiya gaya hai jo ise ek premium, modern aur clean design (Glassmorphic design) deta hai.

---

## 1. Project Overview & Features (Khulasa)

*   **Framework:** CodeIgniter 4 (CI4) - PHP MVC Framework.
*   **Database:** MySQL (Database Name: `todo_app`).
*   **Aesthetics:** Modern Inter font, Glassmorphism cards, gradients (violet to blue), smooth animations (fade-in), responsive layout (mobiles aur desktops dono ke liye).
*   **Core Workflow:**
    1.  **Guest User:** Sirf Registration ya Login page dekh sakta hai. Agar wo dashboard (`/tasks`) par jane ki koshish karega, toh system use login page par redirect kar dega.
    2.  **Registered User:** Apne unique username aur password ke sath log in kar sakta hai.
    3.  **Task Management (CRUD):** Har user sirf apne banaye huye tasks dekh sakta hai, edit kar sakta hai aur delete kar sakta hai. Dusre user ke tasks secure rehte hain.
    4.  **Security:** Passwords ko securely `password_hash()` ke zariye encrypted format mein database mein save kiya jata hai aur check karne ke liye `password_verify()` ka use kiya jata hai.

---

## 2. Database Schema (Database ki Structure)

Database mein do (2) tables hain jo aapas mein **Foreign Key Relation** ke zariye juri hui hain:

### A. `users` Table
Yeh table registered users ki details store karti hai.
*   `id`: Har user ki unique ID (Primary Key, Auto-Increment).
*   `username`: User ka unique naam (Unique index lagaya gaya hai takay aik naam ke do users na hon).
*   `password`: Hashed format mein password.
*   `created_at` & `updated_at`: Record kab bana aur kab edit hua.

### B. `tasks` Table
Yeh table har user ke tasks (todos) ko store karti hai.
*   `id`: Task ki unique ID (Primary Key, Auto-Increment).
*   `user_id`: Yeh column `users` table ki `id` se jura hua hai (Foreign Key). Agar user delete hoga, toh uske saare tasks bhi database se automatically delete ho jayenge (`CASCADE` constraint ki wajah se).
*   `title`: Task ka title (e.g., "Market se saman lana").
*   `description`: Task ki tafseel (Optional).
*   `created_at` & `updated_at`: Record kab bana aur kab edit hua.

---

## 3. Workflow & Request Life Cycle (Kaam Kaise Karta Hai)

Jab bhi koi browser mein link open karta hai, toh yeh steps follow hote hain:

```mermaid
graph TD
    A[User opens /tasks] --> B{Is User Logged In?}
    B -- No --> C[Redirect to /login]
    B -- Yes --> D[Load TaskController::index]
    D --> E[Fetch user-specific tasks from Database]
    E --> F[Render dashboard.php View]
    
    C --> G[Enter Username/Password]
    G --> H[Submit to /login/attempt]
    H --> I{Verify credentials in DB}
    I -- Valid --> J[Set Session & Redirect to /tasks]
    I -- Invalid --> K[Show Error Message on Login Page]
```

1.  **URL Request:** User website par ata hai. `app/Config/Routes.php` define karta hai ke kaunsa URL kis controller ke function par jayega.
2.  **Filter/Security Check:** Agar request `/tasks` par aayi hai, toh `AuthFilter` check karta hai ke session mein user logged in hai ya nahi. Agar nahi, toh login page (`/login`) par bhej diya jata hai.
3.  **Controller Execution:** Agar user authenticated hai, toh Controller database se relevant model (`TaskModel` ya `UserModel`) ke zariye data nikalta hai.
4.  **View Rendering:** Controller data ko process karke views (`app/Views/...`) ko bhejta hai jo HTML/CSS/Bootstrap generate karke user ke browser mein show karte hain.

---

## 4. File-by-File Detail (Word-to-Word Explanation)

### A. Configuration & Routing

#### 1. [Routes.php](file:///f:/xampp/htdocs/todo/app/Config/Routes.php)
*   **Line 8-10:** Jab user base path `/` par jata hai, toh system use `/tasks` par redirect kar deta hai.
*   **Line 13-17:** Authentication ke routes define hain:
    *   `GET /login` -> `AuthController::login` (Login page display karna).
    *   `POST /login/attempt` -> `AuthController::loginAttempt` (Login verify karna).
    *   `GET /register` -> `AuthController::register` (Register page display karna).
    *   `POST /register/attempt` -> `AuthController::registerAttempt` (Register save karna).
    *   `GET /logout` -> `AuthController::logout` (Session khatam karna).
*   **Line 20-27:** Yeh `/tasks` routes ka group hai jo **AuthFilter** (filter => auth) ke zariye protect hai:
    *   `GET /tasks` -> `TaskController::index` (List of tasks).
    *   `GET /tasks/create` -> `TaskController::create` (Task banane ka form).
    *   `POST /tasks/store` -> `TaskController::store` (Task save karna).
    *   `GET /tasks/edit/id` -> `TaskController::edit` (Task edit form).
    *   `POST /tasks/update/id` -> `TaskController::update` (Task update save).
    *   `GET /tasks/delete/id` -> `TaskController::delete` (Task delete action).

#### 2. [AuthFilter.php](file:///f:/xampp/htdocs/todo/app/Filters/AuthFilter.php)
*   Yeh aik middleware hai jo check karta hai ke user logged in hai ya nahi.
*   `before()` function mein `session()->get('isLoggedIn')` check hota hai. Agar user login nahi hai, toh page loading rok kar use direct `/login` par bhej diya jata hai.

---

### B. Models (Database Integration)

#### 1. [UserModel.php](file:///f:/xampp/htdocs/todo/app/Models/UserModel.php)
*   `$table = 'users'` database table ko map karta hai.
*   `$allowedFields = ['username', 'password']` specify karta hai ke kin columns mein inserts/updates ho sakti hain.
*   `$beforeInsert = ['hashPassword']`: Yeh CodeIgniter ka callback feature hai. User table mein data insert hone se pehle, password ko automatically `password_hash()` function se secure karke DB mein save karta hai.

#### 2. [TaskModel.php](file:///f:/xampp/htdocs/todo/app/Models/TaskModel.php)
*   `$table = 'tasks'` table ko map karta hai.
*   `$allowedFields = ['user_id', 'title', 'description']` define karta hai.
*   `$useTimestamps = true` ki wajah se `created_at` aur `updated_at` timestamps automatic save hotey hain jab koi task banta hai ya update hota hai.

---

### C. Controllers (Business Logic)

#### 1. [AuthController.php](file:///f:/xampp/htdocs/todo/app/Controllers/AuthController.php)
*   `login()`: `auth/login.php` view return karta hai.
*   `loginAttempt()`:
    1.  User se `username` aur `password` leta hai.
    2.  `UserModel` se check karta hai ke us username ka user database mein hai ya nahi.
    3.  Agar username mil jaye, toh password verify karta hai via `password_verify()`.
    4.  Sahi hone par session variables (`id`, `username`, `isLoggedIn = true`) set karta hai aur `/tasks` par redirect karta hai.
    5.  Galat hone par error message set karta hai (via `setFlashdata`) aur wapis `/login` par bhej deta hai.
*   `register()`: `auth/register.php` view return karta hai.
*   `registerAttempt()`:
    1.  Input validation rules check karta hai (username unique hona chahiye, minimum length password ki 6 honi chahiye, confirm password match hona chahiye).
    2.  Agar validation fail ho jaye, toh dubara register view dikhata hai errors ke sath.
    3.  Sagar validation pass ho jaye, toh data `UserModel` ke zariye save karta hai (jahan user model password ko hash kar deta hai) aur `/login` par redirect karta hai.
*   `logout()`: Active session ko tabah (`destroy()`) karta hai aur login page par redirect karta hai.

#### 2. [TaskController.php](file:///f:/xampp/htdocs/todo/app/Controllers/TaskController.php)
*   `index()`:
    *   Logged-in user ki ID session se nikalta hai (`session()->get('id')`).
    *   Database se sirf is user ke tasks fetch karta hai: `$model->where('user_id', $userId)->findAll()`.
    *   Tasks ka data `tasks/dashboard` view ko render kar deta hai.
*   `create()`: Naya task banane ka template view `tasks/create` load karta hai.
*   `store()`:
    *   Valid hone par data save karta hai, jisme `user_id` current session user id ke barabar set hota hai.
    *   Iske baad dashboard `/tasks` par redirect karta hai.
*   `edit($id)`:
    *   Database se check karta hai ke kya yeh specific task (`id` aur `user_id` match karke) is logged-in user ka hai ya nahi.
    *   Agar task user ka nahi hai, toh redirect to `/tasks` (Security check).
    *   Agar sahi hai, toh `tasks/edit` view data ke sath load karta hai.
*   `update($id)`:
    *   Valid hone par database mein is task ka title aur description update karta hai aur `/tasks` par bhej deta hai.
*   `delete($id)`:
    *   Verify karta hai ke task user ka hi hai.
    *   Agar match ho jaye, toh use database se remove kar deta hai aur wapis redirect karta hai.

---

### D. Views (User Interface)

Views mein Bootstrap 5, SVG Icons aur premium features design karne ke liye custom styling ka use hua hai:
1.  **[login.php](file:///f:/xampp/htdocs/todo/app/Views/auth/login.php):** Card structure glassmorphism class `glass-card auth-card` ke sath hai, user input credentials aur error messaging ke liye flash session read karta hai.
2.  **[register.php](file:///f:/xampp/htdocs/todo/app/Views/auth/register.php):** Naye user ke liye validation messages dikhata hai. 'Sign Up' button pe unique gradient styled color hai.
3.  **[dashboard.php](file:///f:/xampp/htdocs/todo/app/Views/tasks/dashboard.php):** Dashboard page par agar koi tasks na hon toh empty dashboard screen display hoti hai jisme custom illustration (SVG icon) aur text likha hota hai. Agar tasks hon toh table format mein title, description, aur edit/delete ke options aate hain.
4.  **[create.php](file:///f:/xampp/htdocs/todo/app/Views/tasks/create.php) / [edit.php](file:///f:/xampp/htdocs/todo/app/Views/tasks/edit.php):** Tasks ko create aur update karne ke simple aur responsive forms hain.

---

### E. Custom CSS Styling: [style.css](file:///f:/xampp/htdocs/todo/public/assets/css/style.css)

*   **Google Fonts Integration (Inter):** Default browser sans-serif font ki jagah Google ka modern font family **Inter** fetch kiya gaya hai.
*   **Body & Background:** Smooth gradient background use kiya gaya hai (`#f6f8fd` to `#f1f6fe`).
*   **Glassmorphism:** `.glass-card` class background me transparency, `backdrop-filter: blur(10px)` blur effect, white-border border aur box-shadow details se aik premium semi-transparent material look deti hai. Jab ispe hover kiya jaye toh card thora sa upar ki taraf slide hota hai (`transform: translateY(-5px)`).
*   **Inputs:** Focus hone par premium glowing border (`box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15)`) create karta hai.
*   **Animations:** `.animate-fade-in` class page transitions ko bohot smooth banati hai jo niche se upar slide hote hue fade-in hoti hain (`fadeIn` keyframe).
